<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dimensi;

class DimensiImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dimensi::create([
            'nama' => 'Smart Living (Contoh)',
            'deskripsi' => 'Contoh dimensi dengan gambar untuk testing upload dan preview.',
            'ikon' => 'home',
            'status' => 'aktif',
            'urutan' => 99,
            'gambar' => 'https://images.unsplash.com/photo-1509395176047-4a66953fd231?q=80&w=1080',
        ]);
    }
}
