<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Need a user_id
            "user_id" => User::factory(),
            // 3 to 6 word title
            "title" => fake()->sentence(rand(3, 6)),
            // short paragraph
            "description" => fake()->paragraph(),
            // a few paragraphs for instructions
            "instructions" => fake()->paragraphs(3, true),
        ];
    }
}
