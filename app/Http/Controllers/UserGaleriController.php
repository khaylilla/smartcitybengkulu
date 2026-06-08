<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Galeri;

class UserGaleriController extends Controller
{
    public function index()
    {
        $items = Galeri::latest()->get()->map(function($it){
            $img = null;
            if (!empty($it->thumbnail_path)) {
                $img = asset('storage/' . $it->thumbnail_path);
            } elseif (!empty($it->thumbnail_url)) {
                $img = $it->thumbnail_url;
            } else {
                $img = asset('images/placeholder.png');
            }

            $date = $it->posting_date ? $it->posting_date->format('d F Y') : ($it->created_at ? $it->created_at->format('d F Y') : null);
            $year = $it->posting_date ? $it->posting_date->format('Y') : ($it->created_at ? $it->created_at->format('Y') : null);

            return [
                'id' => $it->id,
                'type' => $it->tipe ?? 'foto',
                'title' => $it->judul ?? '',
                'category' => $it->kategori ?? ($it->tipe ? ucfirst($it->tipe) : 'Umum'),
                'date' => $date,
                'year' => $year,
                'location' => $it->lokasi ?? '',
                'img' => $img,
                'videoUrl' => $it->video_url ?? null,
                'description' => $it->deskripsi ?? null,
                'link' => $it->link ?? ($it->link_url ?? null),
            ];
        })->toArray();

        return view('pages.galeri', ['galleryItems' => $items]);
    }
}
