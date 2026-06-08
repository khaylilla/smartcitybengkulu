@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500">
    
    <section class="relative h-[70vh] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img 
                src="{{ $dimensi['imageUrl'] }}" 
                alt="{{ $dimensi['title'] }}" 
                class="w-full h-full object-cover opacity-40 dark:opacity-20 mix-blend-luminosity brightness-110 scale-110 animate-slow-zoom"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-transparent to-white dark:from-[#031029]/80 dark:via-transparent dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div data-aos="fade-up">
                <a href="{{ route('dimensi') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:text-[#0A1B3D] dark:hover:text-white mb-10 transition-all group backdrop-blur-md">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
                    <span class="text-[10px] font-black tracking-[0.2em] uppercase">Kembali ke Dimensi</span>
                </a>
                
                <div class="flex justify-center mb-10" data-aos="zoom-in" data-aos-delay="200">
                    <div class="bg-red-600 p-8 rounded-[32px] shadow-2xl shadow-red-900/40 transform -rotate-3 hover:rotate-0 transition-transform duration-500">
                        <i data-lucide="{{ $dimensi['icon_name'] }}" class="w-12 h-12 text-white"></i>
                    </div>
                </div>

                <h1 class="text-6xl md:text-8xl font-black text-[#0A1B3D] dark:text-white mb-6 tracking-tighter uppercase italic leading-none">
                    {{ $dimensi['title'] }}
                </h1>
                
                @php
                    $visi = trim($dimensi['visi'] ?? '');
                    if ($visi !== '') {
                        $parts = preg_split('/(?<=[.!?])\s+/', $visi, 2);
                        $firstSentence = $parts[0] ?? $visi;
                    } else {
                        $firstSentence = '';
                    }
                @endphp
                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto font-medium leading-relaxed italic">
                    {{ $firstSentence }}
                </p>
            </div>
        </div>
    </section>

    <section class="py-20 relative z-10">
        <div class="container mx-auto px-4">
            <div class="max-w-7xl mx-auto">
                {{-- Grid Utama: Executive Summary & Stakeholder --}}
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-32">
                    
                    {{-- Deskripsi Dimensi (Left Side - 7 Cols) --}}
                    <div class="lg:col-span-7" data-aos="fade-right">
                        <div class="bg-violet-50 dark:bg-slate-800/40 backdrop-blur-3xl p-12 rounded-[40px] border border-violet-200 dark:border-slate-700 h-full relative overflow-hidden group">
                            <div class="absolute top-0 right-0 p-10 opacity-5 dark:opacity-10 group-hover:opacity-10 dark:group-hover:opacity-20 transition-opacity">
                                <i data-lucide="{{ $dimensi['icon_name'] }}" class="w-32 h-32 text-[#0A1B3D] dark:text-white"></i>
                            </div>
                            <span class="text-red-600 dark:text-red-400 font-black tracking-[0.3em] uppercase text-sm mb-6 block italic">Ringkasan Eksekutif</span>
                            <h2 class="text-4xl font-black text-[#0A1B3D] dark:text-white mb-8 uppercase italic tracking-tighter">Deskripsi Dimensi</h2>
                            <p class="text-slate-600 dark:text-slate-300 text-lg leading-relaxed font-medium italic">
                                {{ $dimensi['description'] }}
                            </p>
                        </div>
                    </div>

                    {{-- Stakeholder Terkait (Right Side - 5 Cols) --}}
                    <div class="lg:col-span-5 flex flex-col justify-center" data-aos="fade-left">
                        <div class="space-y-6">
                            <h3 class="text-2xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tight flex items-center gap-3">
                                <i data-lucide="building" class="text-red-600 dark:text-red-400 w-6 h-6"></i> Stakeholder Terkait
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($dimensi['opd'] as $opd)
                                <div class="px-6 py-4 bg-white dark:bg-slate-800 border border-violet-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 font-bold text-sm flex items-center gap-3 hover:bg-violet-100 dark:hover:bg-slate-700 transition-all group rounded-2xl">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform"></i>
                                    <span class="leading-tight">{{ $opd }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Produk Digital Section --}}
                <div class="mt-32">
                    <div class="flex items-center justify-between mb-16" data-aos="fade-up">
                        <h2 class="text-4xl md:text-5xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter flex items-center gap-4">
                            <i data-lucide="rocket" class="w-12 h-12 text-red-600 dark:text-red-400"></i> Produk Digital
                        </h2>
                        <div class="px-6 py-2 rounded-full bg-red-600/10 border border-red-600/20 text-red-600 dark:text-red-400 text-xs font-black uppercase tracking-widest">
                            {{ count($dimensi['produk']) }} ITEMS
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach($dimensi['produk'] as $index => $item)
                        <a href="{{ $item['url'] }}" target="_blank" 
                           data-aos="fade-up" data-aos-delay="{{ $index * 100 }}"
                           class="group bg-orange-50 dark:bg-slate-800/40 p-8 rounded-[32px] border border-orange-200 dark:border-slate-700 hover:bg-white dark:hover:bg-slate-800 hover:border-red-600 dark:hover:border-red-500 transition-all duration-500 relative block shadow-sm hover:shadow-2xl hover:-translate-y-3">
                            
                            <div class="absolute top-6 right-6 text-slate-300 dark:text-slate-600 font-black text-2xl opacity-50 group-hover:opacity-10 transition-opacity">
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>
                            
                            <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tight transition-colors leading-tight mb-4 pr-8">
                                {{ $item['name'] }}
                            </h3>
                            
                            <p class="text-slate-600 dark:text-slate-400 group-hover:text-slate-700 dark:group-hover:text-slate-200 font-medium italic transition-colors text-sm leading-relaxed mb-6">
                                {{ $item['desc'] }}
                            </p>
                            
                            <div class="mt-auto pt-4 border-t border-orange-200 dark:border-slate-700 group-hover:border-red-100 flex items-center justify-between">
                                <span class="text-[10px] text-slate-500 dark:text-slate-400 group-hover:text-red-600 dark:group-hover:text-red-400 font-mono truncate max-w-[150px]">
                                    {{ str_replace(['https://', 'http://'], '', $item['url']) }}
                                </span>
                                <i data-lucide="external-link" class="w-4 h-4 text-slate-400 dark:text-slate-500 group-hover:text-red-600 dark:group-hover:text-red-400 group-hover:translate-x-1 group-hover:-translate-y-1 transition-all"></i>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-32 bg-gradient-to-t from-red-50 to-transparent dark:from-slate-900 dark:to-transparent text-center overflow-hidden transition-colors duration-500">
        <div class="container mx-auto px-4" data-aos="zoom-in">
            <h2 class="text-4xl md:text-6xl font-black text-[#0A1B3D] dark:text-white mb-8 tracking-tighter uppercase italic">
                Mari Bersama <span class="text-red-600">Berinovasi</span>
            </h2>
            <a href="/layanan" class="px-12 py-5 bg-red-600 text-white rounded-2xl font-black uppercase tracking-widest text-sm inline-flex items-center gap-4 hover:scale-105 transition-all shadow-2xl shadow-red-900/40">
                Eksplor Layanan Publik <i data-lucide="rocket" class="w-5 h-5"></i>
            </a>
        </div>
    </section>
</div>

@push('styles')
<style>
    @keyframes slow-zoom {
        0% { transform: scale(1.15); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 15s ease-out forwards;
    }
    html { scroll-behavior: smooth; }
    [x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 1000, once: true });
        lucide.createIcons();
    });
</script>
@endpush
@endsection