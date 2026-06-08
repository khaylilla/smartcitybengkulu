<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Berita;
use Illuminate\Support\Facades\Schema;

class SearchController extends Controller
{
    /**
     * Display search results for layanan and berita.
     */
    public function index(Request $request)
    {
        $query = (string) $request->get('q', '');
        $trimmed = trim($query);

        if ($trimmed === '') {
            $layanans = collect();
            $beritas = collect();
            return view('search.index', compact('query', 'layanans', 'beritas'));
        }

        $like = '%' . $trimmed . '%';

        $layanans = Layanan::where('status', 'aktif')
            ->where(function($q) use ($like) {
                $q->where('nama', 'LIKE', $like)
                  ->orWhere('deskripsi', 'LIKE', $like);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'layanan_page')
            ->appends(['q' => $query]);

        // Build berita search only for columns that exist to avoid SQL errors
        $possibleBeritaCols = ['title','judul','excerpt','content','konten'];
        $availableCols = array_filter($possibleBeritaCols, fn($col) => Schema::hasColumn((new Berita)->getTable(), $col));

        $beritasQuery = Berita::query();
        if (!empty($availableCols)) {
            $beritasQuery->where(function($q) use ($availableCols, $like) {
                foreach ($availableCols as $i => $col) {
                    if ($i === 0) {
                        $q->where($col, 'LIKE', $like);
                    } else {
                        $q->orWhere($col, 'LIKE', $like);
                    }
                }
            });
        } else {
            // No searchable columns found — return empty result set
            $beritasQuery->whereRaw('0 = 1');
        }

        $beritas = $beritasQuery->orderBy('created_at', 'desc')
            ->paginate(10, ['*'], 'berita_page')
            ->appends(['q' => $query]);

        return view('search.index', compact('query', 'layanans', 'beritas'));
    }
}

