<?php

namespace App\Models;

use App\Enums\ExpiryType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'product_id', 'receipt_id', 'leftover_name', 'brand', 'lot_number',
    'quantity', 'unit', 'location', 'expiry_date', 'expiry_type',
])]
class InventoryItem extends Model
{
    // WAAROM: wel created_at, geen updated_at (zie DATABASE.md).
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'expiry_date' => 'date',
            'expiry_type' => ExpiryType::class,
            'created_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** @return BelongsTo<Receipt, $this> */
    public function receipt(): BelongsTo
    {
        return $this->belongsTo(Receipt::class);
    }

    /** @return HasMany<StockChange, $this> */
    public function stockChanges(): HasMany
    {
        return $this->hasMany(StockChange::class);
    }
}
