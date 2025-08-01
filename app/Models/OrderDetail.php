<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id', 'full_name', 'email', 'address1', 'address2', 'zip', 'city', 'state', 'country', 'paypal_email',
         'shipping_label_by_mail', 'usps_label_option', 'fedex_label_option', 'payment_status', 'paid_at','package_dimensions', 'package_weight', 'label_count', 'manual_package','payment_details','adjustments'
    ];

    // Relationship with order
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
