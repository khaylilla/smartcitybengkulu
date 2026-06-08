@extends('layouts.app')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div class="relative min-h-screen overflow-hidden bg-white dark:bg-[#031029] transition-colors duration-500" x-data="beritaData()"> 
    
    <section class="relative h-[55vh] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-banner.png') }}" class="w-full h-full object-cover opacity-60 dark:opacity-60 mix-blend-luminosity scale-110 animate-slow-zoom">
            <div class="absolute inset-0 bg-gradient-to-b from-white/30 via-white/50 to-white dark:from-[#031029]/30 dark:via-transparent dark:to-[#031029]"></div>
        </div>

        <div class="container mx-auto px-4 z-10 text-center">
            <div data-aos="fade-down">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-red-600/10 border border-red-200 dark:border-red-900/30 mb-6">
                    <i data-lucide="trending-up" class="w-4 h-4 text-red-600 dark:text-red-400"></i>
                    <span class="text-[10px] font-black tracking-[0.3em] uppercase text-red-600 dark:text-red-400">Update Terkini</span>
                </div>
                <h1 class="text-6xl md:text-[100px] font-black text-[#0A1B3D] dark:text-white mb-6 tracking-tighter uppercase italic leading-[0.85]">
                    WARTA <span class="text-red-600">BENGKULU</span>
                </h1>
                <p class="text-xl text-slate-600 dark:text-slate-400 max-w-2xl mx-auto font-medium italic leading-relaxed">
                    Kabar terkini seputar perkembangan Smart City dan inovasi digital Kota Bengkulu.
                </p>
            </div>
        </div>
    </section>

    {{-- Section Berita Trending - Dynamic from DB --}}
    <section class="py-20 relative bg-gradient-to-b from-white to-slate-50 dark:from-[#031029] dark:to-slate-900 overflow-hidden transition-colors duration-500">
        <div class="container mx-auto px-4 relative z-10">
            <div class="flex items-center justify-between mb-12" data-aos="fade-right">
                <div>
                    <span class="px-4 py-1 bg-red-600 text-white text-[10px] font-black rounded-full uppercase tracking-widest mb-3 inline-block shadow-lg">Viral Now</span>
                    <h2 class="text-4xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter">Berita <span class="text-red-600">Trending</span></h2>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Left: biggest trending (first item) --}}
                @if(!empty($trending[0]))
                @php($big = $trending[0])
                    @if(!empty($big['embed']))
                        <div class="relative aspect-[4/3] rounded-[40px] overflow-hidden shadow-2xl lg:h-full lg:aspect-auto" data-aos="zoom-in" data-aos-delay="100">
                            <iframe src="{{ $big['embed'] }}" class="w-full h-full" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" title="{{ $big['title'] }}"></iframe>
                        </div>
                    @else
                        <a href="{{ url('/berita/redirect/' . ($big['id'] ?? '#')) }}" target="_blank" class="group relative aspect-[4/3] rounded-[40px] overflow-hidden shadow-2xl dark:shadow-none lg:h-full lg:aspect-auto" data-aos="zoom-in" data-aos-delay="100">
                            <img src="{{ $big['img'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-80 transition-opacity group-hover:opacity-90"></div>
                            <div class="absolute top-6 right-6 p-3 bg-black/40 backdrop-blur-md rounded-2xl border border-white/20">
                                <i data-lucide="globe" class="w-6 h-6 text-white"></i>
                            </div>
                            <div class="absolute bottom-8 left-8 right-8 text-white">
                                <span class="text-teal-400 font-black text-[10px] uppercase tracking-widest mb-2 block">Trending</span>
                                <h3 class="text-3xl font-bold leading-tight italic tracking-tight group-hover:text-red-500 transition-colors">{{ $big['title'] }}</h3>
                            </div>
                        </a>
                    @endif
                @else
                    <div class="group relative aspect-[4/3] rounded-[40px] overflow-hidden shadow-2xl bg-slate-100"></div>
                @endif

                {{-- Right: next up to 4 items in 2x2 grid --}}
                <div class="grid grid-cols-2 gap-6">
                    @foreach(array_slice($trending, 1, 4) as $t)
                        <a href="{{ url('/berita/redirect/' . ($t['id'] ?? '#')) }}" target="_blank" class="group relative aspect-square rounded-[30px] overflow-hidden shadow-2xl dark:shadow-none" data-aos="zoom-in">
                            <img src="{{ $t['img'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 brightness-90 group-hover:brightness-100">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                            <div class="absolute top-4 right-4 p-2 bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 rounded-xl">
                                @if(!empty($t['embed']))
                                    <i data-lucide="video" class="w-5 h-5 text-white"></i>
                                @else
                                    <i data-lucide="globe" class="w-5 h-5 text-white"></i>
                                @endif
                            </div>
                            <div class="absolute bottom-5 left-5 right-5 text-white">
                                <h3 class="text-base font-bold leading-snug italic group-hover:text-red-500 transition-colors">{{ $t['title'] }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </section>

    <section class="py-24 relative bg-white dark:bg-[#031029] transition-colors duration-500">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                
                <div class="lg:col-span-2">
                    <div class="mb-12 relative group" data-aos="fade-up">
                        <i data-lucide="search" class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-red-600 transition-colors w-6 h-6"></i>
                        <input type="text" x-model="searchQuery" placeholder="Cari berita atau informasi..." class="w-full pl-16 pr-8 py-6 bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 rounded-[30px] focus:bg-white dark:focus:bg-slate-700 focus:ring-4 focus:ring-red-50 dark:focus:ring-red-900/10 focus:border-red-600 outline-none font-medium text-lg transition-all dark:text-white shadow-sm">
                    </div>

                    <div class="flex flex-wrap gap-3 mb-16" data-aos="fade-up">
                        <template x-for="cat in categories">
                            <button @click="selectedCategory = cat" 
                                    :class="selectedCategory === cat ? 'bg-red-600 text-white shadow-xl shadow-red-200 dark:shadow-none' : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700'"
                                    class="px-8 py-3 rounded-full font-black text-xs uppercase tracking-widest transition-all"
                                    x-text="cat === 'all' ? 'Semua' : cat">
                            </button>
                        </template>
                    </div>

                    <div class="space-y-8">
                        <template x-for="news in filteredNews" :key="news.id">
                            <a :href="'/berita/redirect/' + news.id" target="_blank" class="group flex flex-col md:flex-row gap-8 p-8 bg-white dark:bg-slate-800/40 border border-slate-100 dark:border-slate-700 rounded-[45px] hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                                <div class="w-full md:w-64 h-48 rounded-[32px] overflow-hidden flex-shrink-0">
                                    <template x-if="news.embed">
                                        <div class="w-full h-full">
                                            <iframe :src="news.embed" class="w-full h-full" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" title="Video"></iframe>
                                        </div>
                                    </template>
                                    <template x-if="!news.embed">
                                        <img :src="news.img" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                    </template>
                                </div>
                                <div class="flex-1 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center gap-4 mb-4">
                                            <span class="text-[10px] font-black text-red-600 dark:text-red-400 uppercase tracking-widest px-3 py-1 bg-red-50 dark:bg-red-900/20 rounded-lg" x-text="news.category"></span>
                                            <div class="flex items-center gap-2 text-xs text-slate-400 dark:text-slate-500 font-medium italic">
                                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i> <span x-text="news.date"></span>
                                            </div>
                                        </div>
                                        <h3 class="text-2xl font-black text-[#0A1B3D] dark:text-white group-hover:text-red-600 dark:group-hover:text-red-400 transition-colors mb-4 italic tracking-tight" x-text="news.title"></h3>
                                        <p class="text-slate-500 dark:text-slate-400 font-medium italic line-clamp-2" x-text="news.excerpt"></p>
                                    </div>
                                    <div class="mt-6 pt-6 border-t border-slate-50 dark:border-slate-700 flex items-center justify-between">
                                        <div class="flex items-center gap-2 text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-tight">
                                            <i data-lucide="user" class="w-4 h-4"></i> <span x-text="news.author"></span>
                                        </div>
                                        <i data-lucide="arrow-right" class="w-5 h-5 text-red-600 dark:text-red-400 group-hover:translate-x-2 transition-transform"></i>
                                    </div>
                                </div>
                            </a>
                        </template>
                    </div>
                </div>

                <div class="lg:col-span-1">
                    <div class="sticky top-32 space-y-12">
                        <div class="p-10 bg-[#0A1B3D] dark:bg-slate-900/80 rounded-[45px] text-white shadow-2xl relative overflow-hidden group border border-transparent dark:border-slate-800" data-aos="fade-left">
                            <div class="absolute top-0 right-0 p-8 opacity-10 group-hover:scale-110 transition-transform">
                                <i data-lucide="trending-up" class="w-24 h-24"></i>
                            </div>
                            <h3 class="text-2xl font-black uppercase italic mb-8 relative z-10">Trending <span class="text-red-500">Kini</span></h3>
                            <div class="space-y-8 relative z-10">
                                <template x-for="(news, index) in topViews">
                                    <a :href="'/berita/redirect/' + news.id" target="_blank" class="block group/item">
                                        <div class="flex gap-4">
                                            <span class="text-4xl font-black text-white/10 group-hover/item:text-red-500/50 transition-colors italic" x-text="'0' + (index + 1)"></span>
                                            <div>
                                                <h4 class="text-sm font-bold leading-snug group-hover/item:text-red-400 transition-colors" x-text="news.title"></h4>
                                                <div class="mt-2 flex items-center gap-2 text-[10px] text-slate-400 font-black uppercase tracking-widest">
                                                    <i data-lucide="eye" class="w-3 h-3 text-red-500"></i> <span x-text="news.views + ' Views'"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                        </div>

                        <div class="p-10 border border-slate-100 dark:border-slate-800 rounded-[45px] bg-slate-50 dark:bg-slate-900/50 transition-colors duration-500" data-aos="fade-left" data-aos-delay="200">
                            <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white uppercase italic mb-6">Topik Populer</h3>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="tag in ['#SmartBengkulu', '#InovasiKota', '#UMKMDigital', '#BengkuluBahagia', '#Digitalisasi']">
                                    <span class="px-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-400 hover:border-red-600 dark:hover:border-red-500 hover:text-red-600 transition-all cursor-pointer" x-text="tag"></span>
                                </template>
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
    // Alpine data initializer for berita page — populated from server variables
    function beritaData() {
        const serverItems = @json($beritaItems ?? []);
        const serverTrending = @json($trending ?? []);
        const serverTopViews = @json($topViews ?? []);
        const serverCategories = @json($categories ?? []);
        // Normalize URLs for images and embeds (client-side safety)
        const normalize = (item) => {
            // img: if it's a bare filename, prefix with /storage/
            if (item && item.img) {
                const img = item.img.toString();
                if (!img.match(/^https?:\/\//) && !img.startsWith('/')) {
                    item.img = '/storage/' + img;
                }
            } else if (item) {
                item.img = '/images/placeholder.png';
            }
            // embed: ensure full https URL if present
            if (item && item.embed) {
                if (item.embed.startsWith('//')) item.embed = 'https:' + item.embed;
            }
            return item;
        };

        const items = serverItems.map(normalize);
        const trending = serverTrending.map(normalize);
        const topViews = serverTopViews.map(normalize);

        return {
            searchQuery: '',
            selectedCategory: 'all',
            newsData: items,
            trending: trending,
            topViews: topViews,
            categories: ['all', ...serverCategories],
            get filteredNews() {
                let filtered = this.newsData.filter(n => {
                    const matchesSearch = (n.title||'').toString().toLowerCase().includes((this.searchQuery||'').toLowerCase());
                    const matchesCat = this.selectedCategory === 'all' || n.category === this.selectedCategory;
                    return matchesSearch && matchesCat;
                });
                this.$nextTick(() => { if(window.lucide) lucide.createIcons(); });
                return filtered;
            }
        };
    }

    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({ duration: 1000, once: true });
    });
    document.addEventListener('alpine:initialized', () => { if(window.lucide) lucide.createIcons(); });
</script>

<style>
    @keyframes slow-zoom {
        0% { transform: scale(1.15); }
        100% { transform: scale(1); }
    }
    .animate-slow-zoom {
        animation: slow-zoom 10s ease-out forwards;
    }
    html { scroll-behavior: smooth; }
    [x-cloak] { display: none !important; }
</style>
@endsection