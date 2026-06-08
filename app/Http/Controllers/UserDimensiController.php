<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dimensi;
use App\Models\Opd;
use App\Models\Layanan;

use Illuminate\Support\Facades\Log;

class UserDimensiController extends Controller
{
    /**
     * Display the public dimensi page.
     */
    public function index()
    {
        $dimensi = Dimensi::where('status', 'aktif')->orderBy('urutan')->get();

        return view('pages.dimensi', compact('dimensi'));
    }

    /**
     * Display detail page for a dimensi
     */
    public function show($id)
    {
        $d = Dimensi::find($id);

        if (! $d) {
            abort(404);
        }

        // Fetch related OPD names and layanan (produk) for this dimensi
        $opdList = Opd::where('dimensi_id', $d->id)->pluck('nama_opd')->toArray();

        $produkCollection = Layanan::where('dimensi_id', $d->id)
            ->where(function($q){
                // support both 'aktif' and numeric 1 status conventions
                $q->where('status', 'aktif')->orWhere('status', 1);
            })
            ->with('opd')
            ->latest()
            ->get();

        $produk = $produkCollection->map(function($p){
            return [
                'name' => $p->nama ?? '',
                'desc' => $p->deskripsi ?? '',
                'url' => $p->url ?? '#',
                'img' => $p->img ?: asset('images/default-layanan.jpg'),
            ];
        })->toArray();

        $data = [
            'title' => $d->nama,
            'description' => $d->deskripsi,
            'icon_name' => $d->ikon ?? 'crown',
            // Prefer gambar column from DB; fallback to asset or external placeholder
            'imageUrl' => $d->gambar ?: asset('images/dimensi-' . $d->id . '.jpg') ?: 'https://images.unsplash.com/photo-1508057198894-247b23fe5ade?q=80&w=1920',
            'visi' => $d->deskripsi,
            'opd' => $opdList,
            'produk' => $produk,
        ];

        return view('pages.dimensi-detail', ['dimensi' => $data]);
    }
}
