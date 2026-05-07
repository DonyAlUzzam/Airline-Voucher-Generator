<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;

class VoucherApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test voucher check endpoint
     */
    public function test_can_check_existing_voucher(): void
    {
        Voucher::create([
            'crew_name' => 'Sarah',
            'crew_id' => '12345',

            'flight_number' => 'GA102',
            'flight_date' => '2025-07-12',

            'aircraft_type' => 'ATR',

            'seat1' => '1A',
            'seat2' => '2C',
            'seat3' => '3D',
        ]);

        $response = $this->postJson('/api/check', [
            'flightNumber' => 'GA102',
            'date' => '2025-07-12',
        ]);

        $response
            ->assertStatus(200)
            ->assertJson([
                'exists' => true,
            ]);
    }

    /**
     * Test generate voucher endpoint
     */
    public function test_can_generate_voucher(): void
    {
        $response = $this->postJson('/api/generate', [
            'name' => 'Sarah',
            'id' => '98123',

            'flightNumber' => 'ID102',
            'date' => '2025-07-12',

            'aircraft' => 'Airbus 320',
        ]);

        $response
            ->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'crewName',
                    'crewId',
                    'flightNumber',
                    'date',
                    'aircraft',
                    'seats',
                ]
            ]);
    }

    /**
     * Test duplicate prevention
     */
    public function test_cannot_generate_duplicate_voucher(): void
    {
        Voucher::create([
            'crew_name' => 'Sarah',
            'crew_id' => '12345',

            'flight_number' => 'GA102',
            'flight_date' => '2025-07-12',

            'aircraft_type' => 'ATR',

            'seat1' => '1A',
            'seat2' => '2C',
            'seat3' => '3D',
        ]);

        $response = $this->postJson('/api/generate', [
            'name' => 'John',
            'id' => '99999',

            'flightNumber' => 'GA102',
            'date' => '2025-07-12',

            'aircraft' => 'ATR',
        ]);

        $response
            ->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    }
}