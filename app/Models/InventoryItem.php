<?php

namespace App\Models;

use App\Enums\ExpiryType;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'product_id', 'receipt_id', 'leftover_name', 'brand', 'lot_number',
    'quantity', 'unit', 'location', 'is_opened', 'check_on', 'expiry_date', 'expiry_type',
])]
class InventoryItem extends Model
{
    public const UPDATED_AT = null;

    protected static function booted(): void
    {
        static::saving(function (InventoryItem $item) {
            // Zodra we de datum en het type kennen, hoeft niemand het etiket nog na te kijken.
            if ($item->expiry_date && $item->expiry_type) {
                $item->check_on = null;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'is_opened' => 'boolean',
            'check_on' => 'date',
            'expiry_date' => 'date',
            'expiry_type' => ExpiryType::class,
            'created_at' => 'datetime',
        ];
    }

    public function reminderFor(CarbonInterface $today): ?string
    {
        if ($this->quantity <= 0) {
            return null;
        }

        // De datum op het pak heeft geen uur of tijdzone.
        $today = CarbonImmutable::parse($today->toDateString());

        if (! $this->expiry_date || ! $this->expiry_type) {
            return $this->check_on?->isAfter($today) ? null : 'check_label';
        }

        if ($this->expiry_date < $today) {
            return $this->expiry_type === ExpiryType::Tgt ? 'past_use_by' : 'check_quality';
        }

        return $this->expiry_date <= $today->addDays(3) ? 'use_first' : null;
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
