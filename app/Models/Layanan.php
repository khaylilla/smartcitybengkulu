<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Layanan extends Model
{
    protected $fillable = [
        'nama',
        'deskripsi',
        'dimensi_id',
        'opd_id',
        'dimensi',
        'opd',
        'url',
        'ikon',
        'img',
        'status',
        'views'
    ];

    public function dimensi()
    {
        return $this->belongsTo(Dimensi::class);
    }

    public function opd()
    {
        return $this->belongsTo(Opd::class);
    }

    /**
     * Return a full image URL for this model (local storage asset or external URL)
     */
    public function getImgUrlAttribute()
    {
        if (empty($this->img)) {
            return asset('images/placeholder.png');
        }

        if (Str::startsWith($this->img, ['http://', 'https://'])) {
            return $this->img;
        }

        // If value already begins with /storage, assume it's a storage asset URL
        if (Str::startsWith($this->img, '/storage')) {
            return asset(ltrim($this->img, '/'));
        }

        // If the file exists on the public disk, return storage URL
        try {
            if (Storage::disk('public')->exists($this->img)) {
                return asset('storage/' . ltrim($this->img, '/'));
            }
        } catch (\Throwable $e) {
            // ignore and fallback
        }

        return asset('images/placeholder.png');
    }
}