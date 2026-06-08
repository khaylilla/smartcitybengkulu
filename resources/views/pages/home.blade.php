@extends('layouts.app')

@section('content')
<div class="relative min-h-screen bg-white dark:bg-[#031029] transition-colors duration-500">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div class="fixed inset-0 -z-20 bg-gradient-to-b from-sky-50 via-indigo-50/60 to-slate-50 dark:from-[#031029] dark:via-[#0A1B3D] dark:to-[#031029] transition-colors duration-500"></div>
    
    <div class="relative z-0">
        
        <section class="relative min-h-screen flex items-center justify-center overflow-hidden pt-32 pb-20">
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/hero-banner.png') }}" alt="Bengkulu" class="w-full h-full object-cover opacity-60 dark:opacity-60 animate-zoom-in">
                <div class="absolute inset-0 bg-gradient-to-b from-sky-100/50 via-transparent to-indigo-50/70 dark:from-[#031029]/30 dark:via-transparent dark:to-[#031029]"></div>
            </div>

            <div class="container mx-auto px-4 z-10 text-center">
                 <div class="inline-flex items-center gap-3 px-6 py-2.5 rounded-full bg-white/80 dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 backdrop-blur-xl mb-10 shadow-lg animate-bounce-slow mt-12" 
                     data-aos="fade-down" data-aos-duration="1000">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                    <span class="text-xs font-black tracking-[0.3em] uppercase text-slate-600 dark:text-slate-300">Smart City Ecosystem</span>
                </div>
                
                <h1 class="text-6xl md:text-8xl lg:text-9xl font-black text-[#0A1B3D] dark:text-white mb-8 tracking-tighter leading-none drop-shadow-2xl"
                    data-aos="zoom-out-up" data-aos-duration="1200">
                    SMART <span class="text-transparent bg-clip-text bg-gradient-to-r from-red-600 to-red-500">CITY</span> <br />
                    <span class="text-[#0A1B3D] dark:text-white">BENGKULU</span>
                </h1>
                
                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto mb-16 font-medium leading-relaxed"
                   data-aos="fade-up" data-aos-delay="300">
                    Membangun masa depan <span class="text-[#0A1B3D] dark:text-white font-bold italic">Bumi Merah Putih</span> melalui inovasi digital yang terintegrasi, inklusif, dan berkelanjutan.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-6 justify-center mb-20" data-aos="fade-up" data-aos-delay="500">
                    <a href="/galeri" class="px-12 py-5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-2xl font-black shadow-2xl shadow-red-600/40 transition-all uppercase tracking-widest text-sm hover:scale-110 hover:-translate-y-1 active:scale-95 border border-red-500">
                        Jelajahi Galeri
                    </a>
                    <a href="/layanan" class="px-12 py-5 bg-white/70 dark:bg-slate-800/40 border-2 border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white rounded-2xl font-black uppercase tracking-widest text-sm hover:bg-white dark:hover:bg-slate-700 transition-all hover:scale-110 hover:-translate-y-1 active:scale-95 shadow-xl">
                        Layanan Publik
                    </a>
                </div>
            </div>
        </section>

        <section class="py-20 relative z-10 bg-gradient-to-br from-red-50 via-white to-red-100 dark:from-[#031029] dark:via-[#031029] dark:to-[#031029] overflow-hidden transition-colors duration-500">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row justify-between items-end mb-20 gap-6">
                    <div class="max-w-2xl" data-aos="slide-right">
                        <span class="text-red-600 dark:text-red-400 font-black tracking-[0.3em] uppercase text-sm mb-4 block">PILLAR OF PROGRESS</span>
                        <h2 class="text-5xl md:text-6xl font-black text-[#0A1B3D] dark:text-white tracking-tighter mb-6">{{ $totalDimensions > 0 ? $totalDimensions : '0' }} Dimensi Utama</h2>
                        <p class="text-slate-600 dark:text-slate-400 text-lg md:text-xl font-medium leading-relaxed">Fondasi pembangunan kota cerdas untuk kesejahteraan warga Kota Bengkulu.</p>
                    </div>
                    <div data-aos="fade-left">
                        <a href="/dimensi" class="group flex items-center gap-3 text-[#0A1B3D] dark:text-white font-black uppercase text-xs tracking-widest border-b-2 border-red-500 pb-2 hover:border-red-600 transition-all">
                            LIHAT SEMUA <i data-lucide="arrow-right" class="text-red-600 dark:text-red-400 group-hover:translate-x-2 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($dimensions as $dim)
                    <div class="relative group h-full" data-aos="zoom-in-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <a href="{{ route('dimensi.detail', $dim['id']) }}" class="block h-full">
                            <div class="relative h-full bg-white/60 dark:bg-slate-800/30 backdrop-blur-md border border-white dark:border-slate-700 p-10 rounded-[40px] overflow-hidden hover:bg-white/80 dark:hover:bg-slate-800 transition-all duration-500 shadow-xl hover:shadow-2xl group-hover:-translate-y-4">
                                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none bg-[conic-gradient(from_0deg,#dc2626,#fca5a5,#dc2626)]"></div>
                                
                                <div class="relative z-10">
                                    <div class="w-20 h-20 rounded-3xl bg-red-50 dark:bg-slate-700 flex items-center justify-center mb-8 shadow-inner group-hover:bg-red-600 group-hover:rotate-12 transition-all duration-500">
                                        <i data-lucide="{{ $dim['icon'] }}" class="text-red-600 dark:text-red-400 group-hover:text-white w-10 h-10"></i>
                                    </div>
                                    <h3 class="text-2xl font-black text-[#0A1B3D] dark:text-white mb-3 uppercase tracking-tight">{{ $dim['title'] }}</h3>
                                    <div class="w-10 h-1 bg-red-500 rounded-full mb-6 group-hover:w-20 transition-all duration-500"></div>
                                    <p class="text-slate-500 dark:text-slate-400 text-xs font-bold tracking-widest uppercase flex items-center gap-2 group-hover:text-red-600 transition-colors">
                                        EKSPLORASI <i data-lucide="chevron-right" class="w-4 h-4 dark:text-slate-300"></i>
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-20 relative bg-white dark:bg-[#031029] overflow-hidden transition-colors duration-500">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row items-end justify-between mb-16 gap-6">
                    <div data-aos="fade-right">
                        <span class="text-indigo-600 dark:text-indigo-400 font-black tracking-[0.3em] uppercase text-sm mb-3 block">LATEST UPDATES</span>
                        <h2 class="text-5xl md:text-6xl font-black text-[#0A1B3D] dark:text-white tracking-tighter uppercase">Warta <span class="italic text-slate-400">Smart City</span></h2>
                    </div>
                    <div data-aos="fade-left">
                        <a href="/berita" class="px-8 py-4 rounded-full border border-slate-200 dark:border-slate-700 text-[#0A1B3D] dark:text-white hover:bg-[#0A1B3D] dark:hover:bg-white dark:hover:text-[#031029] transition-all duration-300 font-bold uppercase tracking-widest text-xs flex items-center gap-3 group shadow-lg">
                            Lihat Semua <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    @foreach($news as $item)
                      <a href="{{ $item['url'] }}" class="relative overflow-hidden group rounded-3xl border border-slate-200 dark:border-slate-700 h-[320px] {{ $item['size'] === 'large' ? 'md:col-span-2 md:row-span-2 md:h-[600px]' : '' }}"
                         data-aos="fade-up">
                        <img src="{{ $item['image'] }}" onerror="this.src='{{ asset('images/placeholder.png') }}'" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-110">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/60 to-transparent opacity-80"></div>
                        <div class="absolute bottom-0 p-6">
                            <h3 class="text-xl font-bold text-white group-hover:text-red-400 transition-colors">{{ $item['title'] }}</h3>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="py-24 relative overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500">
            <div class="container mx-auto px-4 relative z-10">
                <div class="flex flex-col lg:flex-row items-center justify-between gap-16">
                    <div class="lg:w-1/2" data-aos="fade-right">
                        <div class="inline-block px-4 py-1.5 rounded-full bg-red-500/10 border border-red-500/20 text-red-600 dark:text-red-400 text-xs font-black tracking-widest uppercase mb-6">Promosi Layanan</div>
                        @php $promo1 = $popularLayanan->get(0); @endphp
                        @if($promo1)
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white mb-8 leading-[1.1] tracking-tighter">{{ $promo1->nama }}</h2>
                            <p class="text-slate-600 dark:text-slate-400 text-xl mb-12 max-w-xl leading-relaxed font-medium italic">{{ $promo1->deskripsi }}</p>
                            <a href="{{ route('layanan.redirect', $promo1->id) }}" target="_blank" rel="noopener noreferrer" class="inline-flex px-10 py-5 bg-red-600 text-white rounded-2xl font-black items-center gap-4 shadow-2xl shadow-red-600/30 text-lg hover:bg-red-700 hover:scale-105 transition-all">
                                Jelajahi Selengkapnya
                            </a>
                        @else
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white mb-8 leading-[1.1] tracking-tighter">Satu Aplikasi<br>Untuk Semua Layanan</h2>
                            <p class="text-slate-600 dark:text-slate-400 text-xl mb-12 max-w-xl leading-relaxed font-medium italic">"#BikinGampang Seluruh Aktivitas Warga Bengkulu dengan Layanan Terintegrasi dalam genggaman Anda."</p>
                            <span class="inline-flex px-10 py-5 bg-red-600 text-white rounded-2xl font-black items-center gap-4 shadow-2xl shadow-red-600/30 text-lg">
                                Download Sekarang
                            </span>
                        @endif
                    </div>
                    
                    
                    <div class="lg:w-1/2 relative" data-aos="zoom-in-left">
                        <div class="relative z-10 p-4 bg-white/40 dark:bg-slate-800/40 backdrop-blur-3xl rounded-[50px] border border-white/40 dark:border-slate-700 shadow-2xl overflow-hidden">
                            @php $promo1 = $popularLayanan->get(0); @endphp
                            <img src="{{ ($promo1 && $promo1->img_url) ? $promo1->img_url : asset('images/default-layanan.jpg') }}" onerror="this.src='{{ asset('images/default-layanan.jpg') }}'" class="w-full h-auto object-cover rounded-[40px] shadow-lg transform hover:scale-110 transition-transform duration-1000" alt="{{ $promo1->nama ?? 'Promo' }}">
                        </div>
                        <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-red-500/20 blur-[120px] rounded-full"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-24 relative overflow-hidden bg-slate-50 dark:bg-slate-900/50 transition-colors duration-500">
            <div class="container mx-auto px-4 relative z-10">
                <div class="flex flex-col lg:flex-row-reverse items-center justify-between gap-16">
                    <div class="lg:w-1/2" data-aos="fade-left">
                        <div class="inline-block px-4 py-1.5 rounded-full bg-blue-500/10 border border-blue-500/20 text-blue-600 dark:text-blue-400 text-xs font-black tracking-widest uppercase mb-6">Promosi Layanan</div>
                        @php $promo2 = $popularLayanan->get(1); @endphp
                        @if($promo2)
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white mb-8 leading-[1.1] tracking-tighter">{{ $promo2->nama }}</h2>
                            <p class="text-slate-600 dark:text-slate-400 text-xl mb-12 max-w-xl leading-relaxed font-medium italic">{{ $promo2->deskripsi }}</p>
                            <a href="{{ route('layanan.redirect', $promo2->id) }}" class="inline-flex px-10 py-5 bg-[#0A1B3D] dark:bg-white dark:text-[#0A1B3D] text-white rounded-2xl font-black items-center gap-4 shadow-2xl shadow-blue-900/20 text-lg hover:scale-105 transition-all" target="_blank" rel="noopener noreferrer">
                                Jelajahi Selengkapnya
                            </a>
                        @else
                            <h2 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white mb-8 leading-[1.1] tracking-tighter">Pantau Kota<br>Real-Time 24/7</h2>
                            <p class="text-slate-600 dark:text-slate-400 text-xl mb-12 max-w-xl leading-relaxed font-medium italic">"Pantau kondisi lalu lintas, cuaca, dan CCTV kota secara langsung untuk perjalanan yang lebih aman."</p>
                            <span class="inline-flex px-10 py-5 bg-[#0A1B3D] dark:bg-white dark:text-[#0A1B3D] text-white rounded-2xl font-black items-center gap-4 shadow-2xl shadow-blue-900/20 text-lg">
                                Lihat CCTV Kota
                            </span>
                        @endif
                    </div>
                    <div class="lg:w-1/2 relative" data-aos="zoom-in-right">
                        <div class="relative z-10 p-4 bg-white/40 dark:bg-slate-800/40 backdrop-blur-3xl rounded-[50px] border border-white/40 dark:border-slate-700 shadow-2xl overflow-hidden">
                            @php $promo2 = $popularLayanan->get(1); @endphp
                            <img src="{{ ($promo2 && $promo2->img_url) ? $promo2->img_url : asset('images/default-layanan.jpg') }}" onerror="this.src='{{ asset('images/default-layanan.jpg') }}'" class="w-full h-auto object-cover rounded-[40px] shadow-lg transform hover:scale-110 transition-transform duration-1000" alt="{{ $promo2->nama ?? 'Promo' }}">
                        </div>
                        <div class="absolute -z-10 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-blue-500/10 dark:bg-blue-400/10 blur-[120px] rounded-full"></div>
                    </div>
                </div>
            </div>
        </section>

        <section x-data="{ page: 0 }" class="py-32 relative bg-white dark:bg-[#031029] overflow-hidden transition-colors duration-500">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-red-500/5 rounded-full blur-[120px] pointer-events-none"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-500/5 rounded-full blur-[120px] pointer-events-none"></div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="text-center mb-24" data-aos="fade-up">
                    <span class="inline-block px-4 py-1.5 rounded-full bg-red-50 dark:bg-red-900/20 border border-red-100 dark:border-red-900/30 text-red-600 dark:text-red-400 font-black tracking-[0.2em] uppercase text-[10px] mb-6">
                        Institutional Network
                    </span>
                    <h2 class="text-5xl md:text-6xl font-black text-[#0A1B3D] dark:text-white tracking-tighter uppercase mb-6 italic">
                        Sinergi <span class="text-red-600">OPD</span>
                    </h2>
                    <p class="text-slate-500 dark:text-slate-400 max-w-2xl mx-auto font-medium text-lg leading-relaxed">
                        Kolaborasi antar instansi pemerintah untuk mewujudkan pelayanan publik yang transparan dan akuntabel.
                    </p>
                </div>

                <div id="opd-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach($opds as $opd)
                    <a href="{{ $opd['url'] }}" target="_blank" 
                        class="opd-item group relative p-[2px] rounded-[32px] transition-all duration-500 hover:scale-[1.03] hover:-translate-y-2 active:scale-95"
                        data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 4) * 100 }}">
                        
                        <div class="absolute inset-0 rounded-[32px] bg-gradient-to-r from-red-600 via-blue-600 to-red-600 opacity-0 group-hover:opacity-100 animate-gradient-xy transition-opacity duration-500"></div>
                        
                        <div class="relative h-full bg-white dark:bg-slate-900 rounded-[30px] p-8 flex items-center gap-5 
                            shadow-[0_20px_50px_-12px_rgba(0,0,0,0.08)] 
                            dark:shadow-[0_20px_50px_-12px_rgba(0,0,0,0.5)] 
                            group-hover:shadow-[0_30px_60px_-15px_rgba(220,38,38,0.2)] 
                            dark:group-hover:shadow-[0_30px_60px_-15px_rgba(30,58,138,0.4)] 
                            transition-all duration-500 overflow-hidden border border-slate-100 dark:border-slate-800">
                            
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/5 dark:bg-blue-500/5 rounded-full blur-2xl transition-colors duration-700"></div>

                            <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-red-600 dark:text-red-400 group-hover:bg-red-600 group-hover:text-white transition-all duration-500 shadow-inner flex-shrink-0 relative z-10">
                                <i data-lucide="building-2" class="w-8 h-8"></i>
                            </div>
                            
                            <div class="relative z-10">
                                <span class="text-[11px] font-black text-red-600 dark:text-red-400 tracking-widest uppercase mb-1 block opacity-0 group-hover:opacity-100 translate-y-2 group-hover:translate-y-0 transition-all duration-500">Kunjungi</span>
                                <span class="text-xs font-extrabold text-[#0A1B3D] dark:text-slate-100 leading-tight uppercase tracking-tight group-hover:text-red-700 dark:group-hover:text-red-400 transition-colors duration-300">
                                    {{ $opd['name'] }}
                                </span>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>

                <div class="flex items-center justify-between mt-16 px-4">
                    <div class="flex items-center gap-4">
                        <button id="opd-prev" class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-slate-400 hover:text-red-600 transition-all active:scale-90">
                            <i data-lucide="chevron-left" class="w-6 h-6"></i>
                        </button>
                        <button id="opd-next" class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-800 border border-slate-100 dark:border-slate-700 shadow-sm flex items-center justify-center text-slate-400 hover:text-red-600 transition-all active:scale-90">
                            <i data-lucide="chevron-right" class="w-6 h-6"></i>
                        </button>
                    </div>

                    <div id="opd-status" class="hidden sm:flex items-center gap-2 px-8 py-4 rounded-[24px] bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 text-[11px] font-black tracking-widest text-slate-400 dark:text-slate-300 uppercase">
                        Menampilkan <span id="opd-start" class="text-red-600">1</span> - <span id="opd-end" class="text-red-600">12</span> dari <span id="opd-total" class="text-red-600">32</span> OPD
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: false, mirror: true });

    (function(){
        // OPD Pagination Logic (Preserved)
        const perPage = 12;
        const grid = document.getElementById('opd-grid');
        if(!grid) return;
        const items = Array.from(grid.querySelectorAll('.opd-item'));
        const total = items.length;
        const totalPages = Math.max(1, Math.ceil(total / perPage));
        const prevBtn = document.getElementById('opd-prev');
        const nextBtn = document.getElementById('opd-next');
        const startEl = document.getElementById('opd-start');
        const endEl = document.getElementById('opd-end');
        const totalEl = document.getElementById('opd-total');
        let page = 0;

        function render(){
            const start = page * perPage;
            const end = Math.min(total, start + perPage);
            items.forEach((it, idx) => {
                it.style.display = (idx >= start && idx < end) ? '' : 'none';
            });
            startEl.textContent = total === 0 ? 0 : (start + 1);
            endEl.textContent = end;
            totalEl.textContent = total;
            if(prevBtn) prevBtn.classList.toggle('opacity-50', page <= 0);
            if(nextBtn) nextBtn.classList.toggle('opacity-50', page >= totalPages - 1);
            if(window.AOS) window.AOS.refresh();
        }

        if(prevBtn) prevBtn.addEventListener('click', () => { if(page>0){ page--; render(); }});
        if(nextBtn) nextBtn.addEventListener('click', () => { if(page<totalPages-1){ page++; render(); }});
        render();
    })();
</script>
@endsection

@push('styles')
<style>
    @keyframes bounce-slow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
    .animate-bounce-slow { animation: bounce-slow 3s infinite ease-in-out; }
    @keyframes zoom-in-animation { from { transform: scale(1); } to { transform: scale(1.1); } }
    .animate-zoom-in { animation: zoom-in-animation 2s ease-out forwards; }
    html { scroll-behavior: smooth; }
    ::-webkit-scrollbar { width: 8px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #dc2626; border-radius: 10px; }
    /* Dark Mode scrollbar track adjustment */
    .dark ::-webkit-scrollbar-track { background: #031029; }
</style>
@endpush