@extends('layouts.app')

@php use Illuminate\Support\Str; @endphp

@section('content')
<div class="container mx-auto px-4 md:px-6 py-12">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-extrabold mb-2">Hasil Pencarian</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">Menampilkan hasil untuk: <span class="font-semibold">{{ $query }}</span></p>

        @if($layanans->isEmpty() && $beritas->isEmpty())
            <div class="bg-white dark:bg-slate-900 rounded-xl shadow p-8 text-center">
                <h2 class="text-lg font-bold">Tidak ada hasil ditemukan</h2>
                <p class="mt-2 text-sm text-slate-500">Coba kata kunci lain atau gunakan istilah yang lebih umum.</p>
            </div>
        @else
            @if(!$layanans->isEmpty())
                <section class="mb-8">
                    <h3 class="text-xl font-bold mb-4">Layanan ({{ $layanans->total() }})</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($layanans as $layanan)
                            <div class="bg-white dark:bg-slate-900 rounded-xl shadow p-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-16 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        @if(!empty($layanan->img_url))
                                            <img src="{{ $layanan->img_url }}" onerror="this.src='{{ asset('images/placeholder.png') }}'" alt="{{ $layanan->nama }}" class="w-full h-full object-cover">
                                        @else
                                            <img src="{{ asset('images/placeholder.png') }}" alt="placeholder" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-lg">{{ $layanan->nama }}</h4>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ Str::limit($layanan->deskripsi ?? '', 120) }}</p>
                                        <div class="mt-3">
                                            <a href="{{ route('layanan.redirect', $layanan->id) }}" class="inline-block text-sm font-semibold text-red-600 hover:underline">Buka layanan →</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">{{ $layanans->links() }}</div>
                </section>
            @endif

            @if(!$beritas->isEmpty())
                <section>
                    <h3 class="text-xl font-bold mb-4">Berita ({{ $beritas->total() }})</h3>
                    <div class="space-y-4">
                        @foreach($beritas as $b)
                            <div class="bg-white dark:bg-slate-900 rounded-xl shadow p-4">
                                <div class="flex items-start gap-4">
                                    <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-slate-100 dark:bg-slate-800">
                                        @if(!empty($b->img_url))
                                            <img src="{{ $b->img_url }}" onerror="this.src='{{ asset('images/placeholder.png') }}'" alt="{{ $b->title ?? $b->judul }}" class="w-full h-full object-cover">
                                        @elseif(!empty($b->img))
                                            @if(Str::startsWith($b->img, ['http://','https://']))
                                                <img src="{{ $b->img }}" onerror="this.src='{{ asset('images/placeholder.png') }}'" alt="{{ $b->title ?? $b->judul }}" class="w-full h-full object-cover">
                                            @else
                                                <img src="{{ asset('storage/' . $b->img) }}" onerror="this.src='{{ asset('images/placeholder.png') }}'" alt="{{ $b->title ?? $b->judul }}" class="w-full h-full object-cover">
                                            @endif
                                        @else
                                            <img src="{{ asset('images/placeholder.png') }}" alt="placeholder" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-bold text-lg">{{ $b->title ?? $b->judul }}</h4>
                                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ Str::limit($b->excerpt ?? $b->content ?? $b->konten ?? '', 160) }}</p>
                                        <div class="mt-3">
                                            @if(!empty($b->url))
                                                <a href="{{ route('berita.redirect', $b->id) }}" class="text-sm font-semibold text-red-600 hover:underline">Baca →</a>
                                            @else
                                                <a href="{{ route('berita') }}" class="text-sm font-semibold text-red-600 hover:underline">Buka daftar berita →</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">{{ $beritas->links() }}</div>
                </section>
            @endif
        @endif
    </div>
</div>
@endsection
