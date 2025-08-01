<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariantExpiry extends Model
{
    use HasFactory;

    protected $fillable = ['product_variant_id', 'expiry_duration', 'price'];

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
