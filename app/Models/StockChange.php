<?php

namespace App\Models;

use App\Enums\StockChangeType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Logboek: een rij wordt enkel toegevoegd, nooit aangepast.
 */
#[Fillable(['inventory_item_id', 'type', 'amount', 'recipe_id', 'request_key'])]
class StockChange extends Model
{
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'type' => StockChangeType::class,
            'amount' => 'decimal:3',
            'created_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<InventoryItem, $this> */
    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    /** @return BelongsTo<Recipe, $this> */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }
}
