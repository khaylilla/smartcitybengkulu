<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Opd;
use App\Models\Dimensi;

class BadanController extends Controller
{
    /**
     * Store a newly created OPD in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'namaOPD' => 'required|string|max:255',
            'namaDimensi' => 'required|string|max:255',
            'linkWebsite' => 'nullable|url|max:255',
            'status' => 'required|in:aktif,tidak aktif'
        ]);

        // Find or create dimensi by name
        $dimensi = Dimensi::firstOrCreate([
            'nama' => $validated['namaDimensi']
        ], [
            'deskripsi' => $validated['namaDimensi'],
            'ikon' => null,
            'status' => 'Aktif',
            'urutan' => 0
        ]);

        // If id provided, update existing record instead of creating new
        if ($request->filled('id')) {
            $opd = Opd::find($request->input('id'));
            if (! $opd) {
                return response()->json(['message' => 'OPD tidak ditemukan'], 404);
            }

            $opd->update([
                'nama_opd' => $validated['namaOPD'],
                'dimensi_id' => $dimensi->id,
                'website' => $validated['linkWebsite'] ?? null,
                'status' => $validated['status'] ?? 'aktif',
            ]);

            return response()->json([ 'message' => 'OPD berhasil diperbarui', 'data' => $opd ], 200);
        }

        $opd = Opd::create([
            'nama_opd' => $validated['namaOPD'],
            'dimensi_id' => $dimensi->id,
            'website' => $validated['linkWebsite'] ?? null,
            'status' => $validated['status'] ?? 'aktif',
        ]);

        return response()->json([ 'message' => 'OPD berhasil disimpan', 'data' => $opd ], 201);
    }

    /**
     * Display a listing of the OPD management page with data.
     */
    public function index()
    {
        $opds = Opd::with('dimensi')->get()->map(function($o) {
            return [
                'id' => $o->id,
                'namaOPD' => $o->nama_opd,
                'namaDimensi' => $o->dimensi?->nama ?? '',
                'linkWebsite' => $o->website,
                'jumlahLayanan' => $o->layanan()->count() ?? 0,
                'status' => $o->status ?? 'aktif'
            ];
        });

        return view('admin.manajemenopd', ['opds' => $opds]);
    }

    /**
     * Remove the specified OPD from storage.
     */
    public function destroy($id)
    {
        $opd = Opd::find($id);
        if (! $opd) {
            return response()->json(['message' => 'OPD tidak ditemukan'], 404);
        }

        // Reassign related layanan to a fallback OPD to preserve relations
        $fallbackName = '(OPD Tidak Diketahui)';

        // Ensure there is a fallback dimensi for the fallback OPD (dimensi_id is required)
        $fallbackDimensi = Dimensi::firstOrCreate([
            'nama' => '(Dimensi Tidak Diketahui)'
        ], [
            'deskripsi' => 'Fallback dimensi untuk OPD tanpa kategori',
            'ikon' => 'layers',
            'status' => 'nonaktif',
            'urutan' => 9999,
        ]);

        $fallback = Opd::firstOrCreate([
            'nama_opd' => $fallbackName
        ], [
            'website' => null,
            'dimensi_id' => $fallbackDimensi->id
        ]);

        // Update layanan that belong to this OPD
        \App\Models\Layanan::where('opd_id', $opd->id)
            ->update([
                'opd_id' => $fallback->id,
                'opd' => $fallback->nama_opd
            ]);

        $opd->delete();

        return response()->json(['message' => 'OPD berhasil dihapus, layanan terkait dialihkan ke ' . $fallbackName], 200);
    }
}
