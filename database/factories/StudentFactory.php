<?php

namespace Database\Factories;

use App\Models\Section;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    public function definition(): array
    {
        $sizes = [];
        foreach (config('recordrack.products') as $field => $product) {
            $sizes[$field] = fake()->randomElement($product['sizes']);
        }

        return [...$sizes, 'section_id' => Section::factory(), 'student_number' => fake()->unique()->numerify('00######'), 'first_name' => fake()->firstName(), 'last_name' => fake()->lastName(), 'gender' => fake()->randomElement(config('recordrack.genders'))];
    }
}
