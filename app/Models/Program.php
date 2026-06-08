<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'tentang_id',
        'nama',
        'kategori'
    ];

    public function tentang()
    {
        return $this->belongsTo(Tentang::class);
    }
}