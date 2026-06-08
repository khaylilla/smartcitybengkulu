<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrendingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'platform', 'caption', 'img', 'video', 'url', 'likes', 'comments',
        // additional fields for live storage
        'title', 'source', 'published_at'
    ];

    protected $dates = ['published_at'];
}
