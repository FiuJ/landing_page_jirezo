<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'avatar',
        'content',
        'rating',
        'is_featured',
        'sort_order',
        'web_category_id',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'rating' => 'integer',
    ];
     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}