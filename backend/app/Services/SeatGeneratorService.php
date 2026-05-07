<?php

namespace App\Services;

class SeatGeneratorService
{
    protected array $layouts = [
        'ATR' => [
            'rows' => [1, 18],
            'seats' => ['A', 'C', 'D', 'F'],
        ],

        'Airbus 320' => [
            'rows' => [1, 32],
            'seats' => ['A', 'B', 'C', 'D', 'E', 'F'],
        ],

        'Boeing 737 Max' => [
            'rows' => [1, 32],
            'seats' => ['A', 'B', 'C', 'D', 'E', 'F'],
        ],
    ];

    public function generate(string $aircraft): array
    {
        if (!isset($this->layouts[$aircraft])) {
            throw new \Exception('Invalid aircraft type.');
        }

        $layout = $this->layouts[$aircraft];

        $generatedSeats = [];

        while (count($generatedSeats) < 3) {

            $row = rand(
                $layout['rows'][0],
                $layout['rows'][1]
            );

            $seat = $layout['seats'][
                array_rand($layout['seats'])
            ];

            $seatNumber = $row . $seat;

            if (!in_array($seatNumber, $generatedSeats)) {
                $generatedSeats[] = $seatNumber;
            }
        }

        return $generatedSeats;
    }
}