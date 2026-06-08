<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dimensi extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'ikon',
        'gambar',
        'status',
        'urutan',
    ];

    // Relasi ke layanan (kalau nanti ada)
    public function layanan()
    {
        return $this->hasMany(Layanan::class);
    }

    // Plural alias for relationship used in counts
    public function layanans()
    {
        return $this->hasMany(Layanan::class);
    }
}