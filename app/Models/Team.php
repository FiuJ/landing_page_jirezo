<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'photo',
        'bio',
        'social_links', // Kolom JSON
        'is_active',
        'sort_order',
        'web_category_id'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'social_links' => 'array', // <--- PENTING: Agar bisa dibaca Repeater
    ];
     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}