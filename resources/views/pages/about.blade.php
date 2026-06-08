@extends('layouts.app')

@section('content')
<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <section class="relative min-h-[75vh] flex items-center justify-center overflow-hidden pt-32 pb-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-banner.png') }}" alt="Bengkulu" class="w-full h-full object-cover opacity-85 dark:opacity-30 mix-blend-luminosity scale-110 animate-slow-zoom">
            
            <div class="absolute inset-0 bg-gradient-to-b from-white/20 via-white/40 to-white dark:from-[#031029]/20 dark:via-[#031029]/40 dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div class="inline-flex items-center gap-2 px-5 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/80 border border-red-200 dark:border-red-900/30 mb-10 shadow-sm" data-aos="fade-down">
                <i data-lucide="rocket" class="w-3.5 h-3.5 text-red-600 dark:text-red-400"></i>
                <span class="text-[10px] font-black tracking-[0.4em] uppercase text-red-600 dark:text-red-400">KOTA BENGKULU</span>
            </div>

            <div class="max-w-5xl mx-auto mb-10" data-aos="zoom-out-up">
                <h1 class="text-6xl md:text-8xl lg:text-[115px] font-black leading-[0.82] tracking-tighter uppercase italic text-title-main dark:text-white" style="text-shadow: 0 4px 20px rgba(255,255,255,0.2);">
                    <span class="text-[#111827] dark:text-slate-100">TENTANG</span> 
                    <span class="text-red-600">SMART</span> <br>
                    <span class="text-red-600">CITY</span>
                </h1>
            </div>

            <div class="max-w-3xl mx-auto" data-aos="fade-up" data-aos-delay="300">
                <p class="text-xl md:text-2xl text-slate-900 dark:text-slate-200 font-bold italic leading-relaxed">
                    Inovasi digital untuk pelayanan publik yang lebih transparan <br class="hidden md:block"> 
                    dan efisien di Bumi Rafflesia.
                </p>
            </div>
        </div>
    </section>

    <section id="profile" class="py-24 relative z-10 scroll-mt-24 bg-gradient-to-br from-slate-50 via-blue-50/30 to-white dark:from-navy-darker dark:via-slate-900 dark:to-navy-darker transition-colors duration-500">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row gap-16 items-center">
                    
                    <div class="lg:w-1/2" data-aos="fade-right">
                        <span class="text-red-600 dark:text-red-400 font-black tracking-widest text-xs uppercase block mb-4">PROFILE</span>
                        <h2 class="text-5xl md:text-6xl font-black text-[#0A1B3D] dark:text-white uppercase tracking-tighter italic leading-[0.9] mb-10">
                            APA ITU BENGKULU <br> 
                            <span class="text-[#0A1B3D] dark:text-slate-300">SMART CITY?</span>
                        </h2>

                        <div class="space-y-6 text-lg text-slate-600 dark:text-slate-400 leading-relaxed font-medium max-w-lg">
                            @if(!empty($tentang) && $tentang->deskripsi)
                                @php
                                    $raw = trim($tentang->deskripsi);
                                    $paras = preg_split('/\r\n\r\n|\n\n|\r\r/', $raw);
                                @endphp

                                @foreach($paras as $p)
                                    <p>{!! nl2br(e(trim($p))) !!}</p>
                                @endforeach
                            @else
                                <p>Bengkulu Smart City adalah inisiatif strategis Pemerintah Kota Bengkulu untuk mengintegrasikan teknologi informasi dan komunikasi dalam tata kelola pemerintahan dan pelayanan publik.</p>
                                <p>Tujuannya adalah untuk meningkatkan efisiensi operasional, berbagi informasi dengan publik, dan memberikan kualitas layanan pemerintah yang lebih baik secara inklusif.</p>
                            @endif
                        </div>
                    </div>

                    <div class="lg:w-1/2 relative" data-aos="fade-left">
                        <div class="relative p-6 md:p-10 rounded-[50px] border border-blue-100 dark:border-slate-800 bg-white/80 dark:bg-slate-800/40 backdrop-blur-sm shadow-xl dark:shadow-navy-900/50">
                            <div class="grid grid-cols-2 gap-4 md:gap-6">
                                <div class="aspect-square rounded-[35px] bg-red-600 flex items-center justify-center shadow-2xl shadow-red-600/30 transition-transform hover:scale-105">
                                    <i data-lucide="zap" class="w-12 h-12 text-white"></i>
                                </div>
                                <div class="aspect-square rounded-[35px] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105">
                                    <i data-lucide="users" class="w-12 h-12 text-red-600 dark:text-red-400"></i>
                                </div>
                                <div class="aspect-square rounded-[35px] bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 flex items-center justify-center shadow-sm transition-transform hover:scale-105">
                                    <i data-lucide="building-2" class="w-12 h-12 text-[#0A1B3D] dark:text-white"></i>
                                </div>
                                <div class="aspect-square rounded-[35px] bg-blue-50 dark:bg-slate-700 flex items-center justify-center transition-transform hover:scale-105">
                                    <i data-lucide="shield-check" class="w-12 h-12 text-[#0A1B3D] dark:text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 relative z-10 bg-gradient-to-tr from-red-50/50 via-white to-red-50/30 dark:from-navy-darker dark:via-[#031029] dark:to-navy-darker transition-colors duration-500">
        <div class="container mx-auto px-4">
            <div class="max-w-6xl mx-auto">
                <div class="mb-16 text-center" data-aos="fade-up">
                    <span class="text-red-600 dark:text-red-400 font-black tracking-widest text-xs uppercase block mb-2">PRINSIP KERJA</span>
                    <h2 class="text-5xl font-black text-[#0A1B3D] dark:text-white uppercase tracking-tighter italic">
                        Nilai-Nilai <span class="text-red-600">Utama</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8" data-aos="fade-up">
                    @php
                        if(!empty($tentang) && $tentang->nilaiUtamas->count()){
                            $nilaiList = $tentang->nilaiUtamas;
                        } else {
                            $nilaiList = [
                                ['icon' => 'lightbulb', 'title' => 'Integrasi Layanan', 'desc' => 'Menghubungkan layanan OPD dalam satu platform terpadu.'],
                                ['icon' => 'users', 'title' => 'Kemudahan Akses', 'desc' => 'Mempermudah warga mengakses informasi publik kapanpun.'],
                                ['icon' => 'zap', 'title' => 'Kecepatan & Efisiensi', 'desc' => 'Mengoptimalkan proses birokrasi menjadi lebih ringkas.'],
                                ['icon' => 'shield-check', 'title' => 'Inklusivitas', 'desc' => 'Ramah bagi penyandang disabilitas.'],
                                ['icon' => 'target', 'title' => 'Transparansi', 'desc' => 'Keterbukaan informasi yang akuntabel bagi publik.'],
                                ['icon' => 'rocket', 'title' => 'Inovasi', 'desc' => 'Terus berkembang mengikuti kemajuan teknologi.']
                            ];
                        }
                    @endphp
                    @foreach($nilaiList as $v)
                    @php
                        if(is_object($v)){
                            $icon = 'lightbulb';
                            $title = $v->judul ?? '';
                            $desc = $v->deskripsi ?? '';
                        } else {
                            $icon = $v['icon'] ?? 'lightbulb';
                            $title = $v['title'] ?? '';
                            $desc = $v['desc'] ?? '';
                        }
                    @endphp
                    <div class="p-10 rounded-[40px] bg-white/90 dark:bg-slate-800/40 border border-white dark:border-slate-700 shadow-xl dark:shadow-none hover:-translate-y-2 transition-all duration-500 group">
                        <div class="w-16 h-16 rounded-2xl bg-red-50 dark:bg-red-900/20 flex items-center justify-center text-red-600 dark:text-red-400 mb-8 group-hover:bg-red-600 group-hover:text-white transition-all duration-500 shadow-inner">
                            <i data-lucide="{{ $icon }}" class="w-8 h-8"></i>
                        </div>
                        <h4 class="text-2xl font-black text-[#0A1B3D] dark:text-white uppercase italic mb-4 leading-tight">{{ $title }}</h4>
                        <p class="text-slate-500 dark:text-slate-400 font-medium leading-relaxed">{{ $desc }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="py-24 bg-gradient-to-br from-slate-100 via-white to-blue-50/50 dark:from-navy-darker dark:via-slate-900 dark:to-navy-darker transition-colors duration-500 scroll-mt-24">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-20" data-aos="fade-up">
                    <span class="text-red-600 dark:text-red-400 font-black tracking-widest text-xs uppercase block mb-2">VISI & MISI</span>
                    <h2 class="text-6xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter">Strategi <span class="text-red-600">& Program</span></h2>
                </div>

                <div class="space-y-6" x-data="{ active: null }">
                    <div class="rounded-[45px] border border-white dark:border-slate-800 bg-white/80 dark:bg-slate-800/60 backdrop-blur-md overflow-hidden shadow-2xl dark:shadow-none" data-aos="fade-up">
                        <button @click="active = (active === 1 ? null : 1)" class="w-full p-10 flex items-center justify-between text-left group transition-all hover:bg-slate-50 dark:hover:bg-slate-700/50">
                            <div class="flex items-center gap-8">
                                <div class="w-20 h-20 rounded-3xl bg-[#0A1B3D] dark:bg-navy-custom text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-500">
                                    <i data-lucide="target" class="w-10 h-10"></i>
                                </div>
                                <span class="text-3xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tight">Visi & Misi</span>
                            </div>
                            <div class="w-12 h-12 rounded-full border border-slate-200 dark:border-slate-600 flex items-center justify-center group-hover:border-red-600 transition-colors">
                                <i data-lucide="chevron-down" class="transition-transform duration-500 text-slate-400 group-hover:text-red-600" :class="active === 1 ? 'rotate-180' : ''"></i>
                            </div>
                        </button>
                        <div x-show="active === 1" x-collapse>
                            <div class="p-10 pt-0 border-t border-slate-50 dark:border-slate-700">
                                <div class="mb-10 p-8 rounded-3xl bg-blue-50/50 dark:bg-blue-900/10 border border-blue-100 dark:border-blue-900/30">
                                    <h5 class="text-red-600 dark:text-red-400 font-black uppercase text-xs mb-3 tracking-[0.2em]">VISI UTAMA</h5>
                                    <p class="text-2xl font-bold text-[#0A1B3D] dark:text-slate-100 leading-tight italic">{{ $tentang->visi ?? '"Mewujudkan Kota Bengkulu yang Religius, Bahagia, dan Sejahtera melalui Inovasi Kota Cerdas."' }}</p>
                                </div>
                                <div>
                                    <h5 class="text-[#0A1B3D] dark:text-slate-300 font-black uppercase text-xs mb-6 tracking-[0.2em] border-l-4 border-red-600 pl-4">MISI PEMBANGUNAN</h5>
                                    @php
                                        $misiList = (!empty($tentang) && $tentang->misis->count())
                                            ? $tentang->misis
                                            : [
                                                'Membangun tata kelola pemerintahan yang adaptif, profesional, dan transparan.',
                                                'Meningkatkan kualitas SDM unggul berbasis IPTEK dan IMTAQ.'
                                            ];
                                    @endphp
                                    <ul class="space-y-4">
                                        @foreach($misiList as $k => $m)
                                        <li class="flex items-start gap-4 text-slate-600 dark:text-slate-400 font-semibold group">
                                            <div class="mt-1 w-6 h-6 rounded-full bg-red-600 flex items-center justify-center text-white text-[10px] flex-shrink-0">{{ $k + 1 }}</div>
                                            <span class="group-hover:text-red-600 transition-colors">{{ is_object($m) ? $m->isi : $m }}</span>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[45px] border border-white dark:border-slate-800 bg-white/80 dark:bg-slate-800/60 backdrop-blur-md overflow-hidden shadow-2xl dark:shadow-none" data-aos="fade-up" data-aos-delay="100">
                        <button @click="active = (active === 2 ? null : 2)" class="w-full p-10 flex items-center justify-between text-left group transition-all hover:bg-slate-50 dark:hover:bg-slate-700/50">
                            <div class="flex items-center gap-8">
                                <div class="w-20 h-20 rounded-3xl bg-red-600 text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform duration-500">
                                    <i data-lucide="briefcase" class="w-10 h-10"></i>
                                </div>
                                <span class="text-3xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tight">Program Unggulan</span>
                            </div>
                            <div class="w-12 h-12 rounded-full border border-slate-200 dark:border-slate-600 flex items-center justify-center group-hover:border-red-600 transition-colors">
                                <i data-lucide="chevron-down" class="transition-transform duration-500 text-slate-400 group-hover:text-red-600" :class="active === 2 ? 'rotate-180' : ''"></i>
                            </div>
                        </button>
                        <div x-show="active === 2" x-collapse>
                            <div class="p-10 pt-0 border-t border-slate-50 dark:border-slate-700">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                        @php
                                            if(!empty($tentang) && $tentang->programs->count()){
                                                $programs = $tentang->programs;
                                            } else {
                                                $programs = [
                                                    'BPJS & Bersalin Gratis',
                                                    'Ambulans Kelurahan Gratis',
                                                    'Khitan & Menikah Gratis',
                                                    '1.000 Jalan Perumahan Mulus',
                                                    'Bengkulu Terang Benderang',
                                                    'Internet Gratis Ruang Publik'
                                                ];
                                            }
                                        @endphp
                                        @php
                                            if(is_object($programs)){
                                                $baru = $programs->where('kategori', 'baru');
                                                $lanjutan = $programs->where('kategori', 'lanjutan');
                                            } else {
                                                $chunks = array_chunk($programs, ceil(count($programs) / 2));
                                                $baru = $chunks[0] ?? [];
                                                $lanjutan = $chunks[1] ?? [];
                                            }
                                        @endphp
                                        <div class="p-6 rounded-3xl bg-slate-50 dark:bg-slate-900/50 border border-slate-100 dark:border-slate-800">
                                            <h5 class="text-blue-600 dark:text-blue-400 font-black uppercase text-xs mb-6 tracking-widest">PROGRAM</h5>
                                            <ul class="space-y-3 text-slate-600 dark:text-slate-300 font-bold">
                                                @foreach($baru as $p)
                                                    <li class="flex items-center gap-3"><i data-lucide="check-circle-2" class="w-4 h-4 text-blue-600"></i> {{ is_object($p) ? $p->nama : $p }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        <div class="p-6 rounded-3xl bg-red-50/30 dark:bg-red-900/5 border border-red-50 dark:border-red-900/20">
                                            <h5 class="text-red-600 dark:text-red-400 font-black uppercase text-xs mb-6 tracking-widest">LAINNYA</h5>
                                            <ul class="space-y-3 text-slate-600 dark:text-slate-300 font-bold">
                                                @foreach($lanjutan as $p)
                                                    <li class="flex items-center gap-3"><i data-lucide="star" class="w-4 h-4 text-red-600"></i> {{ is_object($p) ? $p->nama : $p }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 1000, once: true });
        lucide.createIcons();
    });
</script>

<style>
    @keyframes slow-zoom {
        0% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 5s ease-out forwards;
    }
    html {
        scroll-behavior: smooth;
    }
    /* Mencegah x-cloak berkedip sebelum Alpine dimuat */
    [x-cloak] { display: none !important; }
</style>
@endsection