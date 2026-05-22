<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = ['customer_email', 'status', 'total_amount'];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Hitung total otomatis dari order items */
    public function getTotalAttribute(): float
    {
        return $this->items->sum(fn($item) => $item->unit_price * $item->quantity);
    }
}
