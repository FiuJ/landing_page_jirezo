<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'question',
        'answer',
        'is_active',
        'sort_order',
        'web_category_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
    //
     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}
