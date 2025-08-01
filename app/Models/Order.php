<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'total', 'status', 'payment_method', 'shipping_method', 'shipstation_order_id','guest_hash'
    ];

    // Relationship with order items
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Relationship with order details
    public function details()
    {
        return $this->hasOne(OrderDetail::class);
    }

    // Relationship with user (customer)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
