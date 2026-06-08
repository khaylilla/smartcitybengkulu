@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-24">
    <h1 class="text-3xl font-black mb-6">Hasil Pencarian</h1>

    @if(empty($q))
        <p class="text-slate-600">Masukkan kata kunci untuk mencari layanan atau berita.</p>
    @else
        <p class="text-slate-600">Menampilkan hasil untuk: <strong class="text-slate-900 dark:text-white">{{ $q }}</strong></p>
        <div class="mt-8">
            <div class="p-6 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800">
                <p class="text-slate-500 dark:text-slate-400">(Contoh) Anda dapat menghubungkan fungsi pencarian untuk men-scan model `news`, `layanan`, atau `opds` dan menampilkan hasil di sini.</p>
            </div>
        </div>
    @endif
</div>
@endsection
