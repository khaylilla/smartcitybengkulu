<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dimensi;
use App\Models\Berita;
use App\Models\Opd;
use App\Models\Layanan;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function index()
    {
        // Load active dimensions from DB and map to view shape
        $palette = [
            'from-blue-500/10', 'from-rose-500/10', 'from-indigo-500/10',
            'from-purple-500/10', 'from-amber-500/10', 'from-emerald-500/10'
        ];

        $dimensions = Dimensi::when(
            
            true,
            fn($q) => $q->orderBy('urutan', 'asc')
        )
        ->get()
        ->map(function($d, $i) use ($palette) {
            return [
                'id' => $d->id,
                'title' => $d->nama,
                'icon' => $d->ikon ?? 'building-2',
                'color' => $palette[$i % count($palette)],
                'slug' => Str::slug($d->nama),
            ];
        })->toArray();

        // Total dimensions count for the heading
        $totalDimensions = count($dimensions);

        // Trending news: only show latest 5 items with category "TRENDING NEWS"
        $newsItems = Berita::where('category', 'TRENDING NEWS')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $news = $newsItems->map(function($b, $i) {
            return [
                'title' => $b->title ?? '',
                'date' => ($b->date instanceof \Illuminate\Support\Carbon ? $b->date->format('M j, Y') : ($b->created_at->format('M j, Y') ?? '')),
                'tag' => $b->category ?? ($b->tags ?? ''),
                'size' => $i === 0 ? 'large' : 'small',
                'image' => $b->img_url ?? asset('images/placeholder.png'),
                'url' => route('berita.redirect', $b->id),
            ];
        })->toArray();

        // OPD list from DB
        $opds = Opd::orderBy('nama_opd')->get()->map(function($o) {
            return [
                'name' => $o->nama_opd,
                'url' => $o->website,
            ];
        })->toArray();

        // Popular layanan: top 2 by views, only aktif
        $popularLayanan = Layanan::with(['dimensi', 'opd'])
            ->where('status', 'aktif')
            ->orderBy('views', 'desc')
            ->limit(2)
            ->get();

        return view('pages.home', [
            'dimensions' => $dimensions,
            'news' => $news,
            'opds' => $opds,
            'totalDimensions' => $totalDimensions,
            'popularLayanan' => $popularLayanan,
        ]);
    }
}