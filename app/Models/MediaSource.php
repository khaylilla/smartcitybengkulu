<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MediaSource extends Model
{
    use HasFactory;

    protected $fillable = ['platform', 'identifier', 'name', 'verified'];

    protected $casts = [
        'verified' => 'boolean',
    ];
}
