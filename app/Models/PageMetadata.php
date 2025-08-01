<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PageMetadata extends Model
{
    use HasFactory;

    protected $fillable = ['page_name', 'meta_title', 'meta_description', 'meta_tags'];

    protected $casts = [
        'meta_tags' => 'array', // Automatically converts JSON to array
    ];
}
