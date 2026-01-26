<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status', // unread, read, contacted
        'web_category_id',
    ];
     public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}
