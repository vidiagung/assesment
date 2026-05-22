<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'regular_price', 'flash_sale_price',
        'flash_sale_starts_at', 'flash_sale_ends_at', 'is_active'
    ];

    protected $casts = [
        'flash_sale_starts_at' => 'datetime',
        'flash_sale_ends_at'   => 'datetime',
        'is_active'            => 'boolean',
    ];

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Cek apakah produk sedang dalam periode flash sale */
    public function isOnFlashSale(): bool
    {
        $now = now();
        return $this->flash_sale_price !== null
            && $this->flash_sale_starts_at?->lessThanOrEqualTo($now)
            && $this->flash_sale_ends_at?->greaterThanOrEqualTo($now);
    }

    /** Ambil harga aktif (flash sale atau reguler) */
    public function getActivePrice(): float
    {
        return $this->isOnFlashSale()
            ? (float) $this->flash_sale_price
            : (float) $this->regular_price;
    }
}
