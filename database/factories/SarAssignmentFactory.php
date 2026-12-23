<?php

namespace Database\Factories;

use App\Models\SarAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SarAssignment>
 */
class SarAssignmentFactory extends Factory
{
    protected $model = SarAssignment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'SAR-'.$this->faker->unique()->numberBetween(10, 99),
            'title' => 'Penanggulangan '.$this->faker->unique()->words(3, true),
            'assignee_id' => User::factory(),
            'assigned_by' => null,
            'flood_zone_id' => null,
            'report_id' => null,
            'location_name' => 'Area '.$this->faker->streetName(),
            'priority' => $this->faker->randomElement(SarAssignment::PRIORITIES),
            'status' => $this->faker->randomElement(SarAssignment::STATUSES),
            'instructions' => $this->faker->sentence(),
            'assigned_at' => now(),
            'completed_at' => null,
        ];
    }
}
