<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['product_id', 'brand', 'lot_number', 'title', 'instructions', 'source_url', 'published_on'])]
class FoodRecall extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'published_on' => 'date',
        ];
    }

    /** @return BelongsTo<Product, $this> */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
