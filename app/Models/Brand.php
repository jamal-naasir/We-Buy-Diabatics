<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image', 'meta_description', 'meta_title', 'meta_tags', 'slug'];

    public static function boot()
    {

        parent::boot();
        static::creating(function ($brand) {
            // dd($brand);
            $brand->slug = Str::slug($brand->name);
        });
        static::updating(function ($brand) {
            if ($brand->isDirty('name')) {
                $brand->slug = Str::slug($brand->name);
            }
        });
    }
    // public function getRouteKeyName()
    // {
    //     return 'slug';
    // }

    // Relationship with Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function categories()
    {
        return $this->hasMany(Category::class);
    }
}
