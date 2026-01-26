<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', // <--- TAMBAH INI
        'title',
        'slug',
        'icon',
        'price',
        'short_description',
        'full_description',
        'is_active',
        'sort_order',
        'web_category_id',
        
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2', // Memastikan format angka desimal
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    

    // --- TAMBAHKAN INI ---
    public function variants()
    {
        return $this->hasMany(ServiceVariant::class);
    }

     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}