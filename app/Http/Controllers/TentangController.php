<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\Tentang;
use App\Models\Misi;
use App\Models\NilaiUtama;
use App\Models\Program;

class TentangController extends Controller
{
    // ======================
    // ADMIN (HALAMAN MANAJEMEN)
    // ======================
    public function admin()
    {
        $tentang = Tentang::with([
            'misis',
            'nilaiUtamas',
            'programs'
        ])->first();

        return view('admin.manajemententang', compact('tentang'));
    }
        // ======================
    // ADMIN - SIMPAN DATA
    // ======================
    public function save(Request $request)
    {
        $data = $request->all();

        // Basic validation - ensure arrays if provided
        $validator = Validator::make($data, [
            'deskripsi' => 'nullable|string',
            'visi' => 'nullable|string',
            'misi' => 'nullable|array',
            'misi.*.isi' => 'nullable|string',
            'nilai_utama' => 'nullable|array',
            'nilai_utama.*.judul' => 'nullable|string',
            'programs' => 'nullable|array',
            'programs.*.nama' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid payload',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::transaction(function () use ($data) {
                $tentang = Tentang::first();
                if (!$tentang) {
                    $tentang = Tentang::create([]);
                }

                // Update utama
                $tentang->update([
                    'deskripsi' => $data['deskripsi'] ?? null,
                    'visi' => $data['visi'] ?? null,
                ]);

                // ======================
                // NILAI UTAMA (upsert)
                // If payload key exists, sync by ids (update existing, create new, delete missing)
                // ======================
                if (array_key_exists('nilai_utama', $data)) {
                    $incomingIds = [];
                    foreach ($data['nilai_utama'] as $item) {
                        // normalize
                        $id = null; $judul = null; $deskripsi = null;
                        if (is_array($item)) {
                            $id = $item['id'] ?? null;
                            $judul = $item['judul'] ?? null;
                            $deskripsi = $item['deskripsi'] ?? null;
                        } elseif (is_object($item)) {
                            $id = $item->id ?? null;
                            $judul = $item->judul ?? null;
                            $deskripsi = $item->deskripsi ?? null;
                        }

                        if ($id) {
                            $model = NilaiUtama::where('id', $id)->where('tentang_id', $tentang->id)->first();
                            if ($model) {
                                $model->update(['judul' => $judul, 'deskripsi' => $deskripsi]);
                                $incomingIds[] = $model->id;
                                continue;
                            }
                        }

                        // create new
                        if (!empty($judul)) {
                            $created = $tentang->nilaiUtamas()->create(['judul' => $judul, 'deskripsi' => $deskripsi]);
                            $incomingIds[] = $created->id;
                        }
                    }

                    // delete ones not present in incoming (if any)
                    if (count($incomingIds) > 0) {
                        $tentang->nilaiUtamas()->whereNotIn('id', $incomingIds)->delete();
                    } else {
                        // incoming empty array means remove all
                        $tentang->nilaiUtamas()->delete();
                    }
                }

                // ======================
                // MISI (upsert)
                // ======================
                if (array_key_exists('misi', $data)) {
                    $incomingIds = [];
                    foreach ($data['misi'] as $item) {
                        $id = null; $isi = null;
                        if (is_array($item)) {
                            $id = $item['id'] ?? null;
                            $isi = $item['isi'] ?? null;
                        } elseif (is_object($item)) {
                            $id = $item->id ?? null;
                            $isi = $item->isi ?? null;
                        } else {
                            // string
                            $isi = $item;
                        }

                        if ($id) {
                            $model = Misi::where('id', $id)->where('tentang_id', $tentang->id)->first();
                            if ($model) {
                                $model->update(['isi' => $isi]);
                                $incomingIds[] = $model->id;
                                continue;
                            }
                        }

                        if (!empty($isi)) {
                            $created = $tentang->misis()->create(['isi' => $isi]);
                            $incomingIds[] = $created->id;
                        }
                    }

                    if (count($incomingIds) > 0) {
                        $tentang->misis()->whereNotIn('id', $incomingIds)->delete();
                    } else {
                        $tentang->misis()->delete();
                    }
                }

                // ======================
                // PROGRAMS (upsert)
                // ======================
                if (array_key_exists('programs', $data)) {
                    $incomingIds = [];
                    foreach ($data['programs'] as $item) {
                        $id = null; $nama = null; $kategori = null;
                        if (is_array($item)) {
                            $id = $item['id'] ?? null;
                            $nama = $item['nama'] ?? null;
                            $kategori = $item['kategori'] ?? null;
                        } elseif (is_object($item)) {
                            $id = $item->id ?? null;
                            $nama = $item->nama ?? null;
                            $kategori = $item->kategori ?? null;
                        }

                        if ($id) {
                            $model = Program::where('id', $id)->where('tentang_id', $tentang->id)->first();
                            if ($model) {
                                $model->update(['nama' => $nama, 'kategori' => ($kategori ?? 'baru')]);
                                $incomingIds[] = $model->id;
                                continue;
                            }
                        }

                        if (!empty($nama)) {
                            $created = $tentang->programs()->create(['nama' => $nama, 'kategori' => ($kategori ?? 'baru')]);
                            $incomingIds[] = $created->id;
                        }
                    }

                    if (count($incomingIds) > 0) {
                        $tentang->programs()->whereNotIn('id', $incomingIds)->delete();
                    } else {
                        $tentang->programs()->delete();
                    }
                }
            }); // end transaction

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Failed to save tentang: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }
    }

    // DELETE single relasi
    public function destroyMisi($id)
    {
        $m = Misi::find($id);
        if ($m) {
            $m->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function destroyNilai($id)
    {
        $n = NilaiUtama::find($id);
        if ($n) {
            $n->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }

    public function destroyProgram($id)
    {
        $p = Program::find($id);
        if ($p) {
            $p->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 404);
    }
}