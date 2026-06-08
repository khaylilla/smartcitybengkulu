<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Http\Request;

class UserLayananController extends Controller
{
    /**
     * Display a listing of layanan for frontend.
     */
    public function index(Request $request)
    {
        // Eager load dimensi and opd to avoid N+1 queries
        $layanan = Layanan::with(['dimensi', 'opd'])->where('status', 1)->get();

        $list = $layanan->map(function ($l) {
            // Prefer related model's name when available, fallback to attribute value
            $dimensiName = '';
            if ($l->dimensi && is_object($l->dimensi)) {
                $dimensiName = $l->dimensi->nama ?? '';
            } else {
                $dimensiName = $l->getAttribute('dimensi') ?? '';
            }

            $opdName = '';
            if ($l->opd && is_object($l->opd)) {
                $opdName = $l->opd->nama_opd ?? ($l->opd->nama ?? '');
            } else {
                $opdName = $l->getAttribute('opd') ?? '';
            }

            return [
                'id' => $l->id,
                'title' => $l->nama ?? '',
                'desc' => $l->deskripsi ?? '',
                'dimensi' => $dimensiName,
                'opd' => $opdName,
                // Use internal redirect route so we can count views server-side
                'url' => route('layanan.redirect', $l->id),
                'icon' => $l->ikon ?? 'layers',
                'img' => $l->img ?: asset('images/default-layanan.jpg'),
            ];
        });

        return view('pages.layanan', ['layananList' => $list]);
    }
}
