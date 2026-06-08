<?php

namespace App\Http\Controllers;

use App\Models\Dimensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DimensiController extends Controller
{
    public function index()
    {
        $dimensi = Dimensi::withCount('layanan')->get();

        return view('admin.manajemendimensi', compact('dimensi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'nullable|exists:dimensis,id',
            'nama' => 'required',
            'deskripsi' => 'required',
            'ikon' => 'nullable',
            'status' => 'required',
            'urutan' => 'nullable|integer',
            'gambar_url' => 'nullable|url',
            'gambar_file' => 'nullable|file|image|max:5120',
        ]);

        $payload = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'ikon' => $validated['ikon'] ?? 'layers',
            'status' => $validated['status'],
            'urutan' => $validated['urutan'] ?? 1,
        ];

        // If file uploaded, store it and use Storage::url for public access
        if ($request->hasFile('gambar_file')) {
            $path = $request->file('gambar_file')->store('dimensi', 'public');
            $payload['gambar'] = Storage::url($path);
        } elseif (!empty($validated['gambar_url'])) {
            $payload['gambar'] = $validated['gambar_url'];
        }

        if (!empty($validated['id'])) {
            $dim = Dimensi::find($validated['id']);
            if ($dim) {
                // Preserve existing gambar if none provided
                if (empty($payload['gambar']) && $dim->gambar) {
                    $payload['gambar'] = $dim->gambar;
                }
                $dim->update($payload);
            }
        } else {
            Dimensi::create($payload);
        }

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }

    public function destroy($requestOrId, $maybeId = null)
    {
        // Support both direct call signatures (destroy($id)) used in scripts
        // and framework route signature (destroy(Request $request, $id)).
        if ($requestOrId instanceof Request) {
            $request = $requestOrId;
            $id = $maybeId;
        } else {
            $request = request();
            $id = $requestOrId;
        }

        $dim = Dimensi::findOrFail($id);
        // When deleting a dimensi, reassign layanan to a fallback dimensi to avoid data loss
        $fallbackName = '(Dimensi Tidak Diketahui)';
        $fallback = Dimensi::firstOrCreate([
            'nama' => $fallbackName
        ], [
            'deskripsi' => 'Fallback dimensi untuk layanan yang belum terklasifikasi',
            'ikon' => 'layers',
            'status' => 'nonaktif',
            'urutan' => 9999,
        ]);

        \App\Models\Layanan::where('dimensi_id', $dim->id)
            ->update([
                'dimensi_id' => $fallback->id,
                'dimensi' => $fallback->nama,
            ]);

        $dim->delete();

        // If request expects JSON (AJAX/fetch), return JSON response
        if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
            return response()->json(['success' => true, 'message' => 'Dimensi dihapus, layanan dialihkan ke ' . $fallbackName]);
        }

        return back()->with('success', 'Data berhasil dihapus');
    }
}