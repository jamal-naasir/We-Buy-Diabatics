<?php
namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductVariant extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'image', 'type', 'quantity', 'meta_description', 'meta_title', 'meta_tags', 'slug'];

    public static function boot()
    {
        parent::boot();
        static::creating(function ($product_variant) {
            $product_variant->slug = Str::slug($product_variant->type);
        });
        static::updating(function ($product_variant) {
            $product_variant->slug = Str::slug($product_variant->type);
        });
    }
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    public function expiries()
    {
        return $this->hasMany(ProductVariantExpiry::class);
    }
}
