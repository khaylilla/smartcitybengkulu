@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500" 
     x-data="galeriData()">
    
    <section class="relative h-[55vh] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-banner.png') }}" class="w-full h-full object-cover opacity-60 dark:opacity-60 mix-blend-luminosity scale-110 animate-slow-zoom">
            <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/50 to-white dark:from-[#031029]/30 dark:via-transparent dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div data-aos="fade-down">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-600/10 border border-red-200 dark:border-red-900/30 mb-6">
                    <i data-lucide="camera" class="w-4 h-4 text-red-600 dark:text-red-400"></i>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-red-600 dark:text-red-400">Visual Documentation</span>
                </div>
                <h1 class="text-6xl md:text-[100px] font-black text-[#0A1B3D] dark:text-white mb-6 tracking-tighter uppercase italic leading-[0.85]">
                    GALERI <span class="text-red-600">VISUAL</span>
                </h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto font-medium italic leading-relaxed">
                    Dokumentasi perkembangan transformasi digital Kota Bengkulu.
                </p>
            </div>
        </div>
    </section>

    <section class="relative -mt-20 pb-32 z-20">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto bg-white/80 dark:bg-slate-900/80 backdrop-blur-2xl p-4 md:p-8 rounded-[40px] shadow-2xl border border-slate-200 dark:border-slate-800 mb-16" data-aos="fade-up">
                <div class="flex flex-col md:flex-row items-center gap-6">
                    
                    <div class="flex p-1.5 bg-slate-100 dark:bg-slate-800 rounded-3xl w-full md:w-auto">
                        <button @click="activeTab = 'foto'" 
                                :class="activeTab === 'foto' ? 'bg-red-600 text-white shadow-md' : 'text-slate-500'"
                                class="flex-1 md:flex-none flex items-center justify-center gap-2 px-8 py-3 rounded-[20px] font-black text-xs uppercase tracking-widest transition-all">
                            <i data-lucide="image" class="w-4 h-4"></i> Foto
                        </button>
                        <button @click="activeTab = 'video'" 
                                :class="activeTab === 'video' ? 'bg-red-600 text-white shadow-md' : 'text-slate-500'"
                                class="flex-1 md:flex-none flex items-center justify-center gap-2 px-8 py-3 rounded-[20px] font-black text-xs uppercase tracking-widest transition-all">
                            <i data-lucide="video" class="w-4 h-4"></i> Video
                        </button>
                    </div>

                    <div class="relative flex-1 group w-full">
                        <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-red-600 transition-colors w-5 h-5"></i>
                        <input type="text" x-model="searchQuery" placeholder="Cari momen..." 
                               class="w-full pl-14 pr-6 py-4 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-[24px] focus:outline-none focus:border-red-600 text-sm font-bold shadow-inner dark:text-white dark:placeholder-slate-500">
                    </div>

                    <div class="relative w-full md:w-48">
                        <select x-model="selectedYear" 
                                class="w-full appearance-none pl-6 pr-12 py-4 bg-slate-100 dark:bg-slate-800 border-none rounded-[24px] text-xs font-black uppercase tracking-widest cursor-pointer outline-none dark:text-slate-300">
                            <option value="all">Semua Tahun</option>
                            <template x-for="year in availableYears">
                                <option :value="year" x-text="'Tahun ' + year"></option>
                            </template>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-5 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none w-4 h-4"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <template x-for="item in filteredItems" :key="item.id">
                    <div @click="selectedItem = item" 
                         class="group relative aspect-[4/3] rounded-[45px] overflow-hidden cursor-pointer shadow-xl hover:shadow-2xl transition-all duration-700 transform hover:-translate-y-4 bg-slate-100 dark:bg-slate-800 border border-transparent dark:border-slate-800">
                        
                        <img :src="item.type === 'video' ? getYoutubeThumbnail(item.link || item.videoUrl || item.external_id) : item.img" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000 brightness-90 group-hover:brightness-100">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>
                        
                        <div x-show="item.type === 'video'" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <i data-lucide="play" class="w-12 h-12 text-white opacity-95 drop-shadow-lg"></i>
                        </div>

                        <div class="absolute top-8 left-8">
                            <span class="px-3 py-1 bg-red-600 text-white rounded-lg text-xs font-black uppercase tracking-[0.2em]">
                                <span x-text="(item.type || 'foto').charAt(0).toUpperCase() + (item.type || 'foto').slice(1)"></span>
                            </span>
                        </div>

                        <div class="absolute bottom-8 left-8 right-8 text-white">
                            <h3 class="text-xl font-black uppercase italic leading-tight mb-2 tracking-tighter" x-text="item.title"></h3>
                            <div class="flex items-center gap-4 text-slate-300 text-[10px] font-bold uppercase tracking-widest">
                                <span class="flex items-center gap-1.5"><i data-lucide="calendar" class="w-3 h-3 text-red-500"></i> <span x-text="item.date"></span></span>
                                <span class="flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3 h-3 text-red-500"></i> <span x-text="item.location"></span></span>
                            </div>
                        </div>
                        
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <div class="w-14 h-14 rounded-full bg-white/10 backdrop-blur-lg border border-white/20 flex items-center justify-center text-white">
                                <i data-lucide="maximize-2" class="w-6 h-6"></i>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="filteredItems.length === 0" class="text-center py-40" x-cloak>
                <div class="w-24 h-24 bg-slate-100 dark:bg-slate-800 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i data-lucide="camera-off" class="w-10 h-10 text-slate-400 dark:text-slate-500"></i>
                </div>
                <h3 class="text-3xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter">Tidak Ada Dokumentasi</h3>
                <p class="text-slate-500 dark:text-slate-400 font-medium italic">Gunakan kata kunci lain atau ubah filter tahun.</p>
            </div>
        </div>
    </section>

    <div x-show="selectedItem" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] bg-black/95 backdrop-blur-2xl flex items-center justify-center p-4 md:p-10" 
         x-cloak>
        
        <button @click="selectedItem = null" class="absolute top-8 right-8 w-14 h-14 bg-white/10 hover:bg-red-600 rounded-full flex items-center justify-center text-white transition-all z-50 border border-white/20">
            <i data-lucide="x" class="w-8 h-8"></i>
        </button>

        <div class="w-full max-w-6xl" @click.away="selectedItem = null">
            <div class="rounded-[40px] overflow-hidden bg-black shadow-2xl border border-white/10">
                
                <template x-if="selectedItem?.type === 'foto'">
                    <template x-if="selectedItem?.link">
                        <a :href="selectedItem?.link" target="_blank" rel="noopener noreferrer">
                            <img :src="selectedItem?.img" class="w-full h-auto max-h-[75vh] object-contain mx-auto">
                        </a>
                    </template>
                    <template x-if="!selectedItem?.link">
                        <img :src="selectedItem?.img" class="w-full h-auto max-h-[75vh] object-contain mx-auto">
                    </template>
                </template>
                <template x-if="selectedItem?.type === 'video'">
                    <div class="aspect-video w-full">
                        <iframe :src="getYoutubeEmbed(selectedItem?.link || selectedItem?.videoUrl || selectedItem?.external_id)" class="w-full h-full border-none" allowfullscreen></iframe>
                    </div>
                </template>

                <div class="bg-white dark:bg-slate-900 p-8 md:p-12 transition-colors duration-500">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <span class="text-red-600 dark:text-red-400 font-black tracking-widest uppercase text-xs mb-3 block" x-text="selectedItem?.category + ' • ' + selectedItem?.type"></span>
                            <h2 class="text-3xl md:text-4xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter" x-text="selectedItem?.title"></h2>
                        </div>
                        <div class="flex flex-col gap-2 border-l-4 border-slate-100 dark:border-slate-800 pl-6">
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-300 font-bold uppercase text-xs tracking-wider">
                                <i data-lucide="calendar" class="w-4 h-4 text-red-600"></i> <span x-text="selectedItem?.date"></span>
                            </div>
                            <div class="flex items-center gap-3 text-slate-600 dark:text-slate-300 font-bold uppercase text-xs tracking-wider">
                                <i data-lucide="map-pin" class="w-4 h-4 text-red-600"></i> <span x-text="selectedItem?.location"></span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6">
                        <a x-show="selectedItem?.link" :href="selectedItem?.link" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-3 rounded-xl font-black text-sm">
                            <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Konten Asli
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    @keyframes slow-zoom {
        0% { transform: scale(1.15); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 15s ease-out forwards;
    }
    html { scroll-behavior: smooth; }
    
    /* Dark Mode Styling for select dropdown arrow */
    .dark select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 1rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    /* Media helper utilities for Alpine usage */
    function getYoutubeId(u) {
        if (!u) return null;
        try {
            const s = String(u).trim();
            // direct id
            if (/^[0-9A-Za-z_-]{11}$/.test(s)) return s;
            // youtu.be short link
            let m = s.match(/youtu\.be\/([0-9A-Za-z_-]{11})/);
            if (m) return m[1];
            // watch?v=ID or &v=ID
            m = s.match(/[?&]v=([0-9A-Za-z_-]{11})/);
            if (m) return m[1];
            // embed/ID
            m = s.match(/embed\/([0-9A-Za-z_-]{11})/);
            if (m) return m[1];
            // last path segment maybe id
            m = s.match(/\/([0-9A-Za-z_-]{11})(?:$|\?)/);
            if (m) return m[1];
        } catch (e) {
            return null;
        }
        return null;
    }

    function getYoutubeEmbed(u) {
        const id = getYoutubeId(u);
        return id ? 'https://www.youtube.com/embed/' + id + '?rel=0' : u || '';
    }

    function getYoutubeThumbnail(u) {
        const id = getYoutubeId(u);
        if (id) return 'https://img.youtube.com/vi/' + id + '/hqdefault.jpg';
        // if provided a URL that looks like an image, return it
        try {
            const s = String(u || '');
            if (/\.(jpg|jpeg|png|gif|webp|bmp|svg)(?:\?.*)?$/i.test(s)) return s;
        } catch (e) {}
        return '/images/placeholder.png';
    }

    function getMediaName(item) {
        if (!item) return '';
        if (item.source) return item.source;
        const url = item.link || item.source_identifier || item.external_id || item.videoUrl || item.thumbnail_url || '';
        try {
            const u = new URL(url, location.href);
            let host = u.hostname || '';
            // strip www
            host = host.replace(/^www\./i, '');
            return host.charAt(0).toUpperCase() + host.slice(1);
        } catch (e) {
            return url ? url : '';
        }
    }

    function openLink(url) {
        if (!url) return;
        try {
            window.open(url, '_blank', 'noopener,noreferrer');
        } catch (e) {
            // fallback
            const a = document.createElement('a');
            a.href = url;
            a.target = '_blank';
            a.rel = 'noopener noreferrer';
            document.body.appendChild(a);
            a.click();
            a.remove();
        }
    }

    function galeriData() {
        const galleryItems = @json($galleryItems ?? []);

        return {
            activeTab: 'foto',
            selectedYear: 'all',
            searchQuery: '',
            selectedItem: null,
            galleryItems: galleryItems,
            get filteredItems() {
                const q = (this.searchQuery || '').toString().toLowerCase();
                return this.galleryItems.filter(i => {
                    const matchesTab = i.type === this.activeTab;
                    const matchesYear = this.selectedYear === 'all' || i.year === this.selectedYear;
                    const title = (i.title || '').toString().toLowerCase();
                    const location = (i.location || '').toString().toLowerCase();
                    const matchesSearch = q === '' || title.includes(q) || location.includes(q);
                    return matchesTab && matchesYear && matchesSearch;
                });
            },
            get availableYears() {
                return [...new Set(this.galleryItems.map(i => i.year))].sort().reverse();
            }
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 1000, once: true });
        lucide.createIcons();
        window.addEventListener('alpine:initialized', () => {
            lucide.createIcons();
        });
    });
</script>
@endpush
@endsection