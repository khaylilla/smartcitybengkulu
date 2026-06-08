<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    protected $fillable = [
        'nama_opd',
        'dimensi_id',
        'website',
        'status'
    ];

    public function dimensi()
    {
        return $this->belongsTo(Dimensi::class);
    }

    public function layanan()
    {
        return $this->hasMany(Layanan::class);
    }
}
