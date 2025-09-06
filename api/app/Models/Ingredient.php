<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ingredient extends Model
{
    // Recipes that use this ingredient
    use HasFactory;

    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(
            Recipe::class,
            "recipe_ingredient",
        )->withPivot("amount");
    }
}
