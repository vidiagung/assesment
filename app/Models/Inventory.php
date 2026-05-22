<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = ['product_id', 'quantity'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /** Stok yang tersedia untuk dipesan */
    public function getAvailableQuantityAttribute(): int
    {
        return max(0, $this->quantity);
    }
}
