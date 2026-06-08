<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Misi extends Model
{
    protected $fillable = [
        'tentang_id',
        'isi'
    ];

    public function tentang()
    {
        return $this->belongsTo(Tentang::class);
    }
}