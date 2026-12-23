<?php

namespace Database\Factories;

use App\Models\EvacuationRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvacuationRoute>
 */
class EvacuationRouteFactory extends Factory
{
    protected $model = EvacuationRoute::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Rute '.$this->faker->unique()->streetName(),
            'origin_name' => 'Gedung '.$this->faker->lexify('??'),
            'origin_lat' => $this->faker->latitude(-6.978, -6.970),
            'origin_lng' => $this->faker->longitude(107.628, 107.636),
            'destination_name' => 'Titik Kumpul '.$this->faker->word(),
            'destination_lat' => $this->faker->latitude(-6.975, -6.968),
            'destination_lng' => $this->faker->longitude(107.628, 107.636),
            'distance_meters' => $this->faker->numberBetween(150, 1200),
            'estimated_minutes' => $this->faker->numberBetween(2, 18),
            'status' => $this->faker->randomElement(EvacuationRoute::STATUSES),
            'notes' => $this->faker->sentence(),
        ];
    }
}
