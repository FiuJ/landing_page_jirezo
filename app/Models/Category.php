<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'image',       // <--- Tambahan Baru
        'show_image',

        'web_category_id'

    ];
    protected $casts = [
        'is_active' => 'boolean',
        'show_image' => 'boolean', // <--- Casting Boolean
    ];
    public function services()
    {
        return $this->hasMany(Service::class);
    }

     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}
