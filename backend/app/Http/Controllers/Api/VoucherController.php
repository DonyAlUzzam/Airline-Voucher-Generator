<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use App\Services\SeatGeneratorService;
use App\Http\Controllers\Controller;
use App\Http\Resources\VoucherResource;
use App\Http\Requests\CheckVoucherRequest;
use App\Http\Requests\GenerateVoucherRequest;

class VoucherController extends Controller
{
    protected SeatGeneratorService $seatGeneratorService;

    public function __construct(
        SeatGeneratorService $seatGeneratorService
    ) {
        $this->seatGeneratorService = $seatGeneratorService;
    }

    /**
     * Check existing voucher
     */
    public function check(
        CheckVoucherRequest $request
    ): JsonResponse {

        $exists = Voucher::where(
            'flight_number',
            $request->flightNumber
        )
        ->where(
            'flight_date',
            $request->date
        )
        ->exists();

        return response()->json([
            'exists' => $exists,
        ]);
    }

    /**
     * Generate voucher seats
     */
    public function generate(
        GenerateVoucherRequest $request
    ) {

        try {

            $exists = Voucher::where(
                'flight_number',
                $request->flightNumber
            )
            ->where(
                'flight_date',
                $request->date
            )
            ->exists();

            if ($exists) {

                return response()->json([
                    'success' => false,
                    'message' => 'Vouchers already generated for this flight and date.',
                ], 422);
            }

            $seats = $this->seatGeneratorService
                ->generate($request->aircraft);

            $voucher = Voucher::create([
                'crew_name' => $request->name,
                'crew_id' => $request->id,

                'flight_number' => $request->flightNumber,
                'flight_date' => $request->date,

                'aircraft_type' => $request->aircraft,

                'seat1' => $seats[0],
                'seat2' => $seats[1],
                'seat3' => $seats[2],
            ]);

            return new VoucherResource($voucher);

        } catch (Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}