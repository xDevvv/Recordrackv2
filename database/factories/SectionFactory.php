<?php

namespace Database\Factories;

use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Section> */
class SectionFactory extends Factory
{
    public function definition(): array
    {
        return ['grade' => (string) fake()->numberBetween(1, 6), 'name' => fake()->unique()->word()];
    }
}
