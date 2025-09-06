<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create pool of categories and ingredients to choose from
        $categories = Category::factory()->count(10)->create();
        $ingredients = Ingredient::factory()->count(30)->create();
        // making 10 users with 5 recipes each
        User::factory()
            ->count(10)
            ->has(
                Recipe::factory()
                    ->count(5)
                    //
                    ->state(function (array $attributes, User $user) {
                        return ["user_id" => $user->id];
                    }),
            )
            ->create();

        // Attach the relationships
        foreach (Recipe::all() as $recipe) {
            // attach a few random ingredients
            $recipe
                ->ingredients()
                ->attach($ingredients->random(rand(3, 7))->pluck("id"), [
                    "amount" => fake()->numerify("# cup(s)"),
                ]);
            // attach a few random categories
            $recipe
                ->categories()
                ->attach($categories->random(rand(1, 3))->pluck("id"));
        }
    }
}
