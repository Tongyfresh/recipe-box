<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Recipe extends Model
{
    use HasFactory;
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // The ingredients that belong to the recipe

    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(
            Ingredient::class,
            "recipe_ingredient",
        )->withPivot("amount");
    }

    // Categories that belogn to this recipe

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, "category_recipe");
    }
}
