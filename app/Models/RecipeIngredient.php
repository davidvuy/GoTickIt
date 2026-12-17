<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Koppeltabel recept ↔ product, met samengestelde sleutel (recipe_id, product_id).
 * Gebruik meestal $recipe->products() met ->pivot->quantity / ->pivot->unit.
 */
#[Fillable(['recipe_id', 'product_id', 'quantity', 'unit'])]
class RecipeIngredient extends Pivot
{
    protected $table = 'recipe_ingredients';

    // WAAROM: er is geen id-kolom, de sleutel is (recipe_id, product_id).
    public $incrementing = false;

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
        ];
    }

    /** @return BelongsTo<Recipe, $this> */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
