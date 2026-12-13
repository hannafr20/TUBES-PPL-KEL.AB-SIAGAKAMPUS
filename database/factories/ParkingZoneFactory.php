<?php

namespace Database\Factories;

use App\Models\ParkingZone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ParkingZone>
 */
class ParkingZoneFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $capacity = fake()->numberBetween(20, 100);

        return [
            'name' => 'Parkir '.fake()->unique()->word(),
            'description' => fake()->sentence(),
            'capacity' => $capacity,
            'occupied' => fake()->numberBetween(0, $capacity),
            'status_condition' => 'aman',
            'is_open' => true,
        ];
    }
}
