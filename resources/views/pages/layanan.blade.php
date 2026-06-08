@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500" x-data="layananData()">
    
    <section class="relative h-[60vh] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1573164713988-8665fc963095?q=80&w=1920" class="w-full h-full object-cover opacity-60 dark:opacity-60 mix-blend-luminosity scale-110 animate-slow-zoom">
            <div class="absolute inset-0 bg-gradient-to-b from-white/20 via-white/40 to-white dark:from-[#031029]/20 dark:via-transparent dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div data-aos="fade-down">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-600/10 border border-red-200 dark:border-red-900/30 mb-6">
                    <i data-lucide="sparkles" class="w-4 h-4 text-red-600 dark:text-red-400"></i>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-red-600 dark:text-red-400">Service Ecosystem</span>
                </div>
                <h1 class="text-6xl md:text-[100px] font-black text-[#0A1B3D] dark:text-white mb-6 tracking-tighter uppercase italic leading-[0.85]">
                    LAYANAN <span class="text-red-600">PUBLIK</span>
                </h1>
                <p class="text-xl md:text-2xl text-slate-600 dark:text-slate-400 max-w-3xl mx-auto font-medium italic leading-relaxed">
                    Akses cepat dan mudah ke seluruh portofolio layanan digital Pemerintah Kota Bengkulu.
                </p>
            </div>
        </div>
    </section>

    <section class="py-12 bg-slate-50 dark:bg-slate-900 border-y border-slate-200 dark:border-slate-800 sticky top-16 z-40 backdrop-blur-xl bg-white/80 dark:bg-[#031029]/80 transition-colors duration-500">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row gap-6 items-center">
                <div class="relative w-full lg:w-1/3 group">
                    <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-red-600 transition-colors w-5 h-5"></i>
                    <input 
                        type="text" 
                        placeholder="Cari layanan digital..." 
                        x-model="searchQuery"
                        class="w-full pl-16 pr-6 py-5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl focus:border-red-600 focus:outline-none text-[#0A1B3D] dark:text-white font-bold shadow-sm transition-all"
                    >
                </div>

                <div class="flex flex-col sm:flex-row gap-4 w-full lg:flex-1">
                    <select x-model="selectedDimensi" class="flex-1 px-6 py-5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl focus:border-red-600 focus:outline-none text-[#0A1B3D] dark:text-white font-bold cursor-pointer appearance-none shadow-sm transition-all">
                        <option value="">Semua Dimensi</option>
                        <template x-for="dimensi in [...new Set(layananList.map(l => l.dimensi))].sort()">
                            <option :value="dimensi" x-text="dimensi"></option>
                        </template>
                    </select>

                    <select x-model="selectedOPD" class="flex-1 px-6 py-5 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-3xl focus:border-red-600 focus:outline-none text-[#0A1B3D] dark:text-white font-bold cursor-pointer appearance-none shadow-sm transition-all">
                        <option value="">Semua OPD</option>
                        <template x-for="opd in [...new Set(layananList.map(l => l.opd))].sort()">
                            <option :value="opd" x-text="opd"></option>
                        </template>
                    </select>

                    <button 
                        x-show="searchQuery || selectedDimensi || selectedOPD"
                        @click="searchQuery = ''; selectedDimensi = ''; selectedOPD = '';"
                        class="px-8 py-5 bg-red-600 text-white rounded-3xl font-black text-sm hover:scale-105 transition-all shadow-xl shadow-red-900/20 uppercase tracking-widest"
                    >
                        Reset
                    </button>
                </div>
            </div>
            
            <div class="mt-8 flex justify-center">
                <div class="inline-flex items-center gap-3 px-6 py-3 rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm transition-all">
                    <i data-lucide="layers" class="w-5 h-5 text-red-600 dark:text-red-400"></i>
                    <span class="text-[#0A1B3D] dark:text-slate-200 font-black text-sm uppercase tracking-tight">
                        Menampilkan <span class="text-red-600 dark:text-red-400" x-text="filteredLayanan.length"></span> dari <span class="text-red-600 dark:text-red-400" x-text="layananList.length"></span> Layanan
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 bg-gradient-to-b from-white to-slate-50 dark:from-[#031029] dark:to-slate-900 transition-colors duration-500">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="item in filteredLayanan" :key="item.id">
                    <a :href="item.url" target="_blank" 
                       class="group bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700 rounded-[45px] overflow-hidden hover:shadow-[0_30px_60px_-15px_rgba(220,38,38,0.15)] dark:hover:shadow-[0_30px_60px_-15px_rgba(0,0,0,0.5)] transition-all duration-700 flex flex-col h-full transform hover:-translate-y-4">
                        
                        <div class="relative h-64 overflow-hidden">
                            <img :src="item.img" :alt="item.title" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 brightness-90 group-hover:brightness-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent group-hover:opacity-40 transition-opacity"></div>
                            
                            <div class="absolute top-6 left-6">
                                <div class="p-5 bg-white/90 dark:bg-slate-900/90 backdrop-blur-md rounded-2xl text-red-600 dark:text-red-400 shadow-xl group-hover:bg-red-600 group-hover:text-white transition-colors duration-500">
                                    <i :data-lucide="item.icon" class="w-8 h-8"></i>
                                </div>
                            </div>
                        </div>

                        <div class="p-10 flex flex-col flex-1">
                            <div class="mb-8">
                                <span class="text-[10px] font-black text-red-600 dark:text-red-400 uppercase tracking-[0.2em] mb-3 block" x-text="item.dimensi"></span>
                                <h3 class="text-3xl font-black text-[#0A1B3D] dark:text-white mb-4 uppercase italic tracking-tighter transition-colors" x-text="item.title"></h3>
                                <p class="text-slate-600 dark:text-slate-400 font-medium italic leading-relaxed line-clamp-2" x-text="item.desc"></p>
                            </div>

                            <div class="mt-auto">
                                <div class="flex items-center gap-3 py-4 border-y border-slate-100 dark:border-slate-700 mb-8">
                                    <i data-lucide="building-2" class="w-4 h-4 text-slate-400 dark:text-slate-500"></i>
                                    <span class="text-[11px] font-black text-slate-500 dark:text-slate-400 uppercase tracking-tight" x-text="item.opd"></span>
                                </div>
                                
                                <div class="w-full py-4 bg-red-600 text-white rounded-2xl font-black text-sm uppercase tracking-widest flex items-center justify-center gap-3 shadow-xl shadow-red-900/10 group-hover:bg-[#0A1B3D] dark:group-hover:bg-white dark:group-hover:text-[#0A1B3D] transition-all">
                                    Akses Layanan <i data-lucide="arrow-right" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </template>
            </div>

            <div x-show="filteredLayanan.length === 0" class="text-center py-40" x-cloak>
                <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-8 border border-slate-200 dark:border-slate-700">
                    <i data-lucide="search" class="w-10 h-10 text-slate-400 dark:text-slate-500"></i>
                </div>
                <h3 class="text-4xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter mb-4">Layanan Tidak Ditemukan</h3>
                <p class="text-slate-500 dark:text-slate-400 font-medium max-w-md mx-auto italic text-lg">Maaf, kami tidak menemukan layanan yang sesuai dengan kata kunci atau filter yang Anda cari.</p>
            </div>
        </div>
    </section>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    @keyframes slow-zoom {
        0% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 8s ease-out forwards;
    }
    html { scroll-behavior: smooth; }
    .dark select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 1rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    function layananData() {
        const layananList = @json($layananList);

        return {
            searchQuery: '',
            selectedDimensi: '',
            selectedOPD: '',
            layananList: layananList || [],
            get filteredLayanan() {
                let filtered = this.layananList.filter(l => {
                    const q = (this.searchQuery || '').toString().toLowerCase();
                    const title = (l.title || '').toString().toLowerCase();
                    const desc = (l.desc || '').toString().toLowerCase();
                    const matchesSearch = q === '' || title.includes(q) || desc.includes(q);
                    const matchesDimensi = this.selectedDimensi === '' || (l.dimensi || '') === this.selectedDimensi;
                    const matchesOPD = this.selectedOPD === '' || (l.opd || '') === this.selectedOPD;
                    return matchesSearch && matchesDimensi && matchesOPD;
                });
                this.$nextTick(() => { if(window.lucide) lucide.createIcons(); });
                return filtered;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if(typeof AOS !== 'undefined') AOS.init({ duration: 1000, once: true });
        if(typeof lucide !== 'undefined') lucide.createIcons();
    });
</script>
@endpush
@endsection