@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500">
    
    <section class="relative h-[70vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 z-0">
            <img 
                src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?q=80&w=1920" 
                alt="City Command Center" 
                class="w-full h-full object-cover opacity-40 dark:opacity-20 mix-blend-luminosity brightness-110 scale-110 animate-slow-zoom"
            >
            <div class="absolute inset-0 bg-gradient-to-b from-white/80 via-transparent to-white dark:from-[#031029]/80 dark:via-transparent dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div data-aos="fade-up">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-600/10 border border-red-600/20 mb-6">
                    <i data-lucide="sparkles" class="w-4 h-4 text-red-600 dark:text-red-400"></i>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-red-600 dark:text-red-400">6 Pillars of Excellence</span>
                </div>
                <h1 class="text-6xl md:text-8xl font-black text-[#0A1B3D] dark:text-white mb-6 tracking-tighter uppercase italic leading-none">
                    DIMENSI <span class="text-red-600">SMART CITY</span>
                </h1>
                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto font-medium leading-relaxed italic">
                    Fondasi utama transformasi digital Kota Bengkulu yang terintegrasi untuk kesejahteraan warga.
                </p>
            </div>
        </div>
    </section>

    <section class="py-32 relative z-10">
        <div class="container mx-auto px-4">
            <div class="max-w-xl mb-20" data-aos="fade-right">
                <span class="text-red-600 dark:text-red-400 font-black tracking-[0.3em] uppercase text-sm mb-4 block">EXPLORE FRAMEWORK</span>
                <h2 class="text-5xl md:text-6xl font-black text-[#0A1B3D] dark:text-white tracking-tighter uppercase italic">
                    Jelajahi Setiap Pilar
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($dimensi as $index => $item)
                <div 
                    data-aos="fade-up" 
                    data-aos-delay="{{ $index * 100 }}"
                    onclick="window.location.href='{{ route('dimensi.detail', $item->id) }}'"
                    class="group relative bg-red-50 dark:bg-slate-800/40 border border-red-100 dark:border-slate-700 p-12 rounded-[45px] overflow-hidden cursor-pointer transition-all duration-700 hover:-translate-y-4 hover:shadow-[0_30px_60px_-15px_rgba(220,38,38,0.2)] dark:hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)]"
                >
                    <div class="absolute inset-0 bg-gradient-to-br from-red-600 via-red-500 to-orange-400 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                    <div class="relative z-10">
                        <div class="w-24 h-24 rounded-[30px] bg-slate-50 dark:bg-slate-700 flex items-center justify-center mb-10 shadow-inner group-hover:bg-white/20 group-hover:scale-110 group-hover:rotate-[10deg] transition-all duration-500 ease-out">
                            <i data-lucide="{{ $item->ikon }}" class="w-12 h-12 text-red-600 dark:text-red-400 group-hover:text-white transition-colors duration-500"></i>
                        </div>
                        
                        <h3 class="text-3xl font-black text-[#0A1B3D] dark:text-white mb-4 uppercase tracking-tighter italic group-hover:text-white group-hover:tracking-normal transition-all duration-500">
                            {{ $item->nama }}
                        </h3>
                        
                        @php
                            $rawDesc = trim(strip_tags($item->deskripsi ?? ''));
                            $firstSentence = $rawDesc;
                            if ($rawDesc !== '') {
                                $parts = preg_split('/(?<=[.?!])\s+/', $rawDesc);
                                if (!empty($parts) && isset($parts[0])) {
                                    $firstSentence = $parts[0];
                                }
                            }
                        @endphp
                        <p class="text-slate-600 dark:text-slate-300 text-lg leading-relaxed mb-10 group-hover:text-white/90 transition-colors duration-500">
                            {{ $firstSentence }}
                        </p>
                        
                        <div class="inline-flex items-center gap-3 text-red-600 dark:text-red-400 font-black uppercase text-xs tracking-widest group-hover:text-white transition-all duration-500">
                            <span class="relative">
                                LIHAT DETAIL
                                <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-white transition-all duration-500 group-hover:w-full"></span>
                            </span>
                            <div class="p-2 rounded-full border border-red-100 dark:border-red-900/30 group-hover:border-white/30 group-hover:translate-x-2 transition-all duration-500">
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-6 -right-4 text-slate-100 dark:text-slate-700 font-black text-9xl group-hover:text-white/10 transition-all duration-700 pointer-events-none uppercase italic group-hover:-translate-y-4 group-hover:-translate-x-2">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>

                    <div class="absolute inset-0 w-full h-full bg-gradient-to-tr from-white/0 via-white/10 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-in-out pointer-events-none"></div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-32 bg-[#F8FAFC] dark:bg-slate-900/50 relative overflow-hidden transition-colors duration-500">
        <div class="absolute top-1/2 left-0 w-96 h-96 bg-red-600/10 rounded-full blur-[150px] -translate-y-1/2 -translate-x-1/2"></div>
        
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center" data-aos="zoom-in">
                <h2 class="text-5xl md:text-7xl font-black text-[#0A1B3D] dark:text-white mb-8 tracking-tighter uppercase italic leading-none">
                    Satu Visi, Enam Dimensi
                </h2>
                <p class="text-slate-600 dark:text-slate-400 text-xl leading-relaxed italic mb-16">
                    Keenam dimensi ini saling terkait dan terintegrasi untuk menciptakan ekosistem kota yang cerdas bagi seluruh warga Bengkulu.
                </p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @php
                    $stats = [
                        ['label' => 'Institusi', 'val' => '30+'],
                        ['label' => 'Inovasi', 'val' => '50+'],
                        ['label' => 'Layanan', 'val' => '100+'],
                        ['label' => 'Warga', 'val' => '300K+']
                    ];
                    @endphp
                    @foreach($stats as $s)
                    <div class="p-8 rounded-3xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm transition-all duration-500">
                        <div class="text-4xl font-black text-red-600 dark:text-red-500 mb-2">{{ $s['val'] }}</div>
                        <div class="text-[10px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest">{{ $s['label'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    @keyframes slow-zoom {
        0% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 10s ease-out forwards;
    }
    /* Menghilangkan kedipan x-cloak */
    [x-cloak] { display: none !important; }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
        lucide.createIcons();
    });
</script>
@endpush
@endsection