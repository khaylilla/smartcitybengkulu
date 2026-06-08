<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiUtama extends Model
{
    protected $fillable = [
        'tentang_id',
        'judul',
        'deskripsi'
    ];

    public function tentang()
    {
        return $this->belongsTo(Tentang::class);
    }
}