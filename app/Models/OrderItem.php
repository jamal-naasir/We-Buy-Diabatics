<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 'product_variant_id', 'quantity', 'price', 'subtotal'
    ];

    // Relationship with variant
    public function product_variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }

    // Relationship with order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
