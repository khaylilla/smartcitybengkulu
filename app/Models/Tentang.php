<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $fillable = [
        'deskripsi',
        'visi'
    ];

    // RELASI
    public function misis()
    {
        return $this->hasMany(Misi::class);
    }

    public function nilaiUtamas()
    {
        return $this->hasMany(NilaiUtama::class);
    }

    public function programs()
    {
        return $this->hasMany(Program::class);
    }
}