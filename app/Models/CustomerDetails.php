<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerDetails extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'image',
        'whatsapp',
        'preferred_contact_method',
        'payment_method',
        'payment_details',
        'current_address',
        'delivery_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
