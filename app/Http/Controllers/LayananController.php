<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Layanan;
use App\Models\Dimensi;
use App\Models\Opd;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::where('status', 'aktif')
            ->with(['dimensi', 'opd'])
            ->latest()
            ->get();

        return view('admin.manajemenlayanan', compact('layanans'));
    }

    public function store(Request $request)
    {
        // If client provided only OPD name (opd), try to resolve to opd_id before validation.
        if ($request->filled('opd') && !$request->filled('opd_id')) {
            $foundOpd = Opd::where('nama_opd', $request->input('opd'))->first();
            if ($foundOpd) {
                // merge resolved opd_id into request so validation can require it
                $request->merge(['opd_id' => $foundOpd->id]);
            } else {
                // return validation-like error when OPD name not found
                $errors = ['opd' => ['OPD tidak ditemukan']];
                if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
                    return response()->json(['success' => false, 'errors' => $errors], 422);
                }

                return back()->withErrors($errors)->withInput();
            }
        }

        $validator = \Validator::make($request->all(), [
            'id' => 'nullable|integer|exists:layanans,id',
            'nama' => 'required|string',
            'deskripsi' => 'required|string',
            'dimensi' => 'nullable|string',
            'opd' => 'nullable|string',
            'opd_id' => 'required|exists:opds,id',
            'url' => 'required|string',
            'img' => 'nullable|image|max:5120',
            'img_url' => 'nullable|url',
            'status' => 'required'
        ]);

        if ($validator->fails()) {
            $errors = $validator->errors();
            if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
                return response()->json(['success' => false, 'errors' => $errors], 422);
            }

            return back()->withErrors($errors)->withInput();
        }

        $validated = $validator->validated();

        // Use transaction to ensure relational consistency
        try {
            $layanan = null;
            DB::beginTransaction();

            // Prepare attributes to create/update, only when provided
            $attributes = [];
            if ($request->has('nama')) $attributes['nama'] = $request->input('nama');
            if ($request->has('deskripsi')) $attributes['deskripsi'] = $request->input('deskripsi');
            if ($request->has('url')) $attributes['url'] = $request->input('url');
            if ($request->has('status')) $attributes['status'] = $request->input('status');
            if ($request->has('ikon')) $attributes['ikon'] = $request->input('ikon');

            // Handle dimensi/opd only if provided to avoid overwriting existing relations
            $dimensiModel = null;
            if ($request->filled('dimensi')) {
                // Provide required fields when creating Dimensi (deskripsi is non-nullable)
                $dimensiModel = Dimensi::firstOrCreate([
                    'nama' => $request->input('dimensi')
                ], [
                    'status' => 'aktif',
                    'deskripsi' => $request->input('dimensi_deskripsi', '')
                ]);
                $attributes['dimensi_id'] = $dimensiModel->id;
                $attributes['dimensi'] = $dimensiModel->nama; // keep legacy string
            }

            if ($request->filled('opd_id')) {
                // Only link to existing OPD via opd_id. Do not create OPD from this controller.
                $opdModel = Opd::find($request->input('opd_id'));
                if ($opdModel) {
                    $attributes['opd_id'] = $opdModel->id;
                    // keep legacy string for compatibility with frontend
                    $attributes['opd'] = $opdModel->nama_opd;
                } else {
                    // Shouldn't happen because validation already checks opd_id exists, but guard anyway
                    $errors = ['opd_id' => ['OPD tidak ditemukan']];
                    if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
                        return response()->json(['success' => false, 'errors' => $errors], 422);
                    }

                    return back()->withErrors($errors)->withInput();
                }
            }

            // Handle uploaded image file and store under public disk (only when sent)
            if ($request->hasFile('img')) {
                $path = $request->file('img')->store('layanans', 'public');
                $attributes['img'] = Storage::url($path);
            } else {
                if ($request->filled('img_url')) {
                    $attributes['img'] = $request->input('img_url');
                } elseif ($request->filled('img')) {
                    $attributes['img'] = $request->input('img');
                }
                // If img not provided at all, do not touch existing `img` on update
            }

            // If id provided -> update, otherwise create
            if (!empty($validated['id'])) {
                $layanan = Layanan::find($validated['id']);
                if ($layanan) {
                    // Only update attributes that were actually provided
                    if (!empty($attributes)) {
                        $layanan->update($attributes);
                    }
                    $layanan->refresh();
                } else {
                    // fallback: create if somehow missing (validation should prevent this)
                    $layanan = Layanan::create(array_merge($attributes, ['status' => $validated['status'] ?? 'aktif']));
                }
            } else {
                // create: ensure required fields are present per validation
                $createAttrs = $attributes;
                // ensure required columns exist for creation
                if (!isset($createAttrs['status']) && isset($validated['status'])) $createAttrs['status'] = $validated['status'];
                if (!isset($createAttrs['nama']) && isset($validated['nama'])) $createAttrs['nama'] = $validated['nama'];
                if (!isset($createAttrs['deskripsi']) && isset($validated['deskripsi'])) $createAttrs['deskripsi'] = $validated['deskripsi'];
                if (!isset($createAttrs['url']) && isset($validated['url'])) $createAttrs['url'] = $validated['url'];

                $layanan = Layanan::create($createAttrs);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
                return response()->json(['success' => false, 'message' => 'Gagal menyimpan data', 'error' => $e->getMessage()], 500);
            }

            return back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        // If AJAX/JSON request, return JSON payload for client-side updates
        if ($request->wantsJson() || $request->ajax() || $request->header('Accept') === 'application/json') {
            // Ensure relations are loaded
            $layanan->loadMissing(['dimensi', 'opd']);

            return response()->json(['success' => true, 'data' => [
                'id' => $layanan->id,
                'nama' => $layanan->nama,
                'deskripsi' => $layanan->deskripsi,
                'dimensi' => $layanan->dimensi?->nama ?? $layanan->dimensi,
                'opd' => $layanan->opd?->nama_opd ?? $layanan->opd,
                'ikon' => $layanan->ikon,
                'img' => $layanan->img,
                'url' => $layanan->url,
                'status' => $layanan->status,
                'updated_at' => $layanan->updated_at,
            ]]);
        }

        return back()->with('success', 'Data berhasil disimpan');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $layanan->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Redirect to layanan external URL while tracking views.
     */
    public function redirect($id)
    {
        $layanan = Layanan::findOrFail($id);

        // Anti-spam: only count once per session
        $key = 'layanan_viewed_' . $layanan->id;
        if (!session()->has($key)) {
            $layanan->increment('views');
            session()->put($key, true);
        }

        // Validate URL; if not present or invalid, redirect back to layanan index
        $url = $layanan->url ?? null;
        if (!empty($url) && filter_var($url, FILTER_VALIDATE_URL)) {
            return redirect()->away($url);
        }

        return redirect()->route('layanan');
    }
}