<?php

namespace Database\Factories;

use App\Models\FloodZone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FloodZone>
 */
class FloodZoneFactory extends Factory
{
    protected $model = FloodZone::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'area_code' => 'ZN-'.$this->faker->unique()->numberBetween(10, 99),
            'name' => 'Zona '.$this->faker->unique()->streetName(),
            'risk_level' => $this->faker->randomElement(FloodZone::RISK_LEVELS),
            'status' => $this->faker->randomElement(FloodZone::STATUSES),
            'water_level_cm' => $this->faker->numberBetween(0, 80),
            'latitude' => $this->faker->latitude(-6.980, -6.968),
            'longitude' => $this->faker->longitude(107.625, 107.638),
            'radius_meters' => $this->faker->numberBetween(50, 250),
            'description' => $this->faker->sentence(),
        ];
    }
}
