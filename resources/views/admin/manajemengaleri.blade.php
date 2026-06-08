@extends('layouts.admin')

@section('content')
<div x-data="galeriManager()" class="p-4 md:p-8 space-y-8" x-init="init()">
    
    <div class="relative overflow-hidden rounded-[40px] p-10 shadow-2xl group">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1B3D] via-[#2B3674] to-[#4318FF] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-6">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20">
                    <i :data-lucide="activeTab === 'kelola' ? 'image' : 'globe'" class="w-10 h-10 text-white"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tighter uppercase italic">
                        <span x-text="activeTab === 'kelola' ? 'MANAJEMEN' : 'MONITORING'"></span> 
                        <span class="text-blue-400" x-text="activeTab === 'kelola' ? 'GALERI' : 'SOSMED'"></span>
                    </h1>
                    <p class="text-white/70 font-medium italic" x-text="activeTab === 'kelola' ? 'Atur dokumentasi visual resmi Smart City.' : 'Pantau konten visual terbaru dari RSS & YouTube.'"></p>
                </div>
            </div>
            
            <div class="bg-black/20 backdrop-blur-md p-2 rounded-[25px] border border-white/10 flex gap-2">
                <button @click="activeTab = 'kelola'" 
                    :class="activeTab === 'kelola' ? 'bg-white text-[#0A1B3D] shadow-lg' : 'text-white hover:bg-white/10'"
                    class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i> Kelola Galeri
                </button>
                <button @click="activeTab = 'sosmed'" 
                    :class="activeTab === 'sosmed' ? 'bg-blue-600 text-white shadow-lg' : 'text-white hover:bg-white/10'"
                    class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2">
                    <i data-lucide="share-2" class="w-4 h-4"></i> Monitoring Sosmed
                </button>
            </div>
        </div>
    </div>

    <template x-if="activeTab === 'kelola'">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 animate-in fade-in duration-500">
            <template x-for="stat in stats">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-[30px] shadow-xl flex items-center justify-between border border-slate-100 dark:border-white/5 group hover:border-blue-500 transition-all">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1" x-text="stat.label"></p>
                        <h3 class="text-3xl font-black text-[#0A1B3D] dark:text-white" x-text="stat.value"></h3>
                    </div>
                    <div :class="`p-4 rounded-2xl ${stat.bg} ${stat.color} shadow-lg group-hover:scale-110 transition-transform`"><i :data-lucide="stat.icon" class="w-8 h-8"></i></div>
                </div>
            </template>
        </div>
    </template>

    <div class="min-h-[500px]">
        
        <template x-if="activeTab === 'kelola'">
            <div class="space-y-6 animate-in slide-in-from-bottom-4 duration-500">
                <div class="flex flex-col md:flex-row gap-4 items-center bg-white dark:bg-slate-900 p-4 rounded-[30px] shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="relative flex-1 group w-full">
                        <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-blue-600 transition-colors"></i>
                        <input type="text" x-model="searchQuery" placeholder="Cari di galeri redaksi..." class="w-full pl-14 pr-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none dark:text-white font-medium">
                    </div>
                        <div class="flex items-center gap-3">
                            <select x-model="filterType" class="px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none text-sm">
                                <option value="all">Semua Tipe</option>
                                <option value="foto">Foto</option>
                                <option value="video">Video</option>
                            </select>
                            <select x-model="sortOrder" class="px-4 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none text-sm">
                                <option value="newest">Terbaru</option>
                                <option value="oldest">Terlama</option>
                            </select>
                        </div>
                        <button @click="openModal('create')" class="w-full md:w-auto bg-[#0A1B3D] text-white px-8 py-4 rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-blue-600 transition-all flex items-center justify-center gap-2">
                        <i data-lucide="plus" class="w-5 h-5"></i> Tulis Baru
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <template x-for="media in filteredMedia" :key="media.id">
                        <div class="bg-white dark:bg-slate-800 rounded-[40px] overflow-hidden border border-slate-100 dark:border-white/5 shadow-xl hover:shadow-2xl transition-all duration-500 group">
                            <div class="relative aspect-video overflow-hidden">
                                <img :src="media.thumbnail || '/images/no-image.png'" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute top-5 left-5">
                                    <span :class="media.tipe === 'foto' ? 'bg-blue-500' : 'bg-red-600'" class="px-4 py-1.5 text-white text-[9px] font-black rounded-xl uppercase tracking-widest shadow-lg" x-text="media.tipe"></span>
                                </div>
                            </div>
                            <div class="p-8">
                                <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white italic leading-tight mb-2" x-text="media.judul"></h3>
                                <p class="text-slate-500 text-sm mb-6 line-clamp-2" x-text="media.deskripsi"></p>
                                <template x-if="media.link">
                                    <div class="mb-4">
                                        <a :href="media.link" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-black text-blue-600 hover:underline">
                                            <i data-lucide="external-link" class="w-4 h-4"></i>
                                            <span x-text="media.link"></span>
                                        </a>
                                    </div>
                                </template>
                                <div class="flex gap-2 border-t border-slate-50 dark:border-white/5 pt-6">
                                    <button @click="openModal('edit', media)" class="flex-1 py-3 bg-slate-100 dark:bg-slate-700 text-[#0A1B3D] dark:text-white rounded-xl font-black text-[10px] uppercase transition-all hover:bg-blue-600 hover:text-white">Edit</button>
                                    <button @click="deleteMedia(media.id)" class="px-4 py-3 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <template x-if="activeTab === 'sosmed'">
            <div class="space-y-8 animate-in slide-in-from-bottom-4 duration-500">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 animate-in fade-in duration-300">
                    <template x-for="stat in stats">
                        <div class="bg-white dark:bg-slate-800 p-4 rounded-[20px] shadow-sm flex items-center justify-between border border-slate-100 dark:border-white/5">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1" x-text="stat.label"></p>
                                <h4 class="text-2xl font-black text-[#0A1B3D] dark:text-white" x-text="stat.value"></h4>
                            </div>
                            <div :class="`p-3 rounded-lg ${stat.bg} ${stat.color} shadow-md`"><i :data-lucide="stat.icon" class="w-6 h-6"></i></div>
                        </div>
                    </template>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center gap-6 px-4">
                    <div class="bg-slate-200/50 dark:bg-white/5 p-1.5 rounded-[25px] flex items-center backdrop-blur-md border border-slate-200 dark:border-white/10">
                        <button @click="sosmedView = 'jelajah'" 
                            :class="sosmedView === 'jelajah' ? 'bg-white dark:bg-blue-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-blue-600'"
                            class="px-6 py-2.5 rounded-[20px] text-[10px] font-black uppercase tracking-widest transition-all duration-300 flex items-center gap-2">
                            <i data-lucide="compass" class="w-3.5 h-3.5"></i> Jelajahi Galeri
                        </button>
                        <button @click="sosmedView = 'sumber'" 
                            :class="sosmedView === 'sumber' ? 'bg-white dark:bg-blue-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-blue-600'"
                            class="px-6 py-2.5 rounded-[20px] text-[10px] font-black uppercase tracking-widest transition-all duration-300 flex items-center gap-2">
                            <i data-lucide="database" class="w-3.5 h-3.5"></i> Sumber Media
                        </button>
                    </div>

                    <div class="flex items-center gap-4">
                        <template x-if="sosmedView === 'jelajah'">
                            <div class="relative flex-1 group w-full flex items-center gap-4">
                                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400"></i>
                                <input type="text" x-model="searchSosmed" placeholder="Cari di galeri redaksi..." class="w-full pl-14 pr-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none dark:text-white font-medium" />
                                <select x-model="filterSosmedTipe" class="px-4 py-2 rounded-2xl bg-white dark:bg-slate-800 border-none font-black text-[10px] uppercase tracking-widest shadow-sm">
                                    <option value="all">Semua Tipe</option>
                                    <option value="foto">Foto (RSS)</option>
                                    <option value="video">Video (YouTube)</option>
                                </select>
                                <select x-model="sosmedSort" class="px-4 py-2 rounded-2xl bg-white dark:bg-slate-800 border-none font-black text-[10px] uppercase tracking-widest shadow-sm">
                                    <option value="source_asc">Urutkan: Nama Media A→Z</option>
                                    <option value="source_desc">Urutkan: Nama Media Z→A</option>
                                    <option value="published_desc">Urutkan: Terbaru</option>
                                    <option value="published_asc">Urutkan: Terlama</option>
                                </select>
                                <button @click="refreshSosmed()" class="p-2.5 bg-white dark:bg-slate-800 rounded-xl hover:rotate-180 transition-all duration-500 shadow-sm text-blue-600">
                                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </template>
                        <template x-if="sosmedView === 'sumber'">
                            <button @click="openAddMediaSource()" class="bg-[#0A1B3D] text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase hover:bg-blue-600 transition-all flex items-center gap-2 shadow-lg">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i> Tambah Sumber
                            </button>
                        </template>
                    </div>
                </div>

                <template x-if="sosmedView === 'jelajah'">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <template x-for="item in filteredSosmed" :key="item.id">
                            <div class="bg-white dark:bg-slate-800 p-4 rounded-[35px] border border-slate-100 dark:border-slate-800 group hover:shadow-2xl transition-all">
                                    <div class="relative aspect-square rounded-[25px] overflow-hidden mb-4">
                                        <img :src="item.thumbnail || '/images/no-image.png'" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                        <div class="absolute top-3 left-3">
                                            <span :class="item.tipe === 'foto' ? 'bg-blue-500' : 'bg-red-600'" class="px-3 py-1 bg-blue-600 text-white text-[8px] font-black rounded-lg uppercase tracking-widest" x-text="item.tipe === 'foto' ? 'FOTO' : 'VIDEO'"></span>
                                        </div>
                                        <template x-if="item.is_new">
                                            <div class="absolute top-3 right-3">
                                                <span class="px-3 py-1 text-[9px] font-black bg-red-600 text-white rounded-xl">BARU</span>
                                            </div>
                                        </template>
                                    <template x-if="item.is_added">
                                        <div class="absolute top-3 right-3">
                                            <span class="px-3 py-1 text-[9px] font-black bg-green-600 text-white rounded-xl">DITAMBAHKAN</span>
                                        </div>
                                    </template>
                                </div>
                                <h4 class="text-sm font-black text-[#0A1B3D] dark:text-white line-clamp-2 mb-2 italic" x-text="item.judul"></h4>
                                <div class="mb-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-white"> <i data-lucide="hash" class="w-3 h-3 mr-2"></i> <span x-text="item.source"></span> </span>
                                </div>
                                <div class="flex gap-2">
                                    <button @click="openPreview(item)" class="flex-1 py-2.5 bg-slate-100 dark:bg-slate-700 rounded-xl font-black text-[9px] uppercase hover:bg-blue-600 hover:text-white transition-all">Lihat</button>
                                    <button @click="pullToRedaksi(item)" class="px-4 py-2.5 bg-[#0A1B3D] text-white rounded-xl font-black text-[9px] uppercase hover:bg-blue-600 transition-all">Tarik ke Galeri</button>
                                </div>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="sosmedView === 'sumber'">
                    <div class="bg-white dark:bg-slate-900 rounded-[40px] border border-slate-100 dark:border-white/5 overflow-hidden shadow-2xl">
                        <table class="w-full table-auto">
                            <thead>
                                <tr class="bg-slate-50 dark:bg-white/5 text-left">
                                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase">Nama Sumber</th>
                                    <th class="px-6 py-6 text-[10px] font-black text-slate-400 uppercase text-center">Tipe</th>
                                    <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase text-center w-28">Identifier</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                                <template x-for="source in mediaSources" :key="source.id">
                                    <tr class="hover:bg-slate-50/50 dark:hover:bg-white/5 transition-colors">
                                        <td class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-black text-[#0A1B3D]"> <span x-text="(source.name || ' ')[0].toUpperCase()"></span> </div>
                                                <div>
                                                    <div class="font-black text-[#0A1B3D] dark:text-white italic" x-text="source.name"></div>
                                                    <div class="text-[10px] text-slate-400 flex items-center gap-2">
                                                        <span class="font-mono truncate" style="max-width:380px;" x-text="source.url"></span>
                                                    </div>
                                                    <div class="text-xs mt-1">
                                                        <template x-if="source.verified">
                                                            <span class="inline-flex items-center text-[11px] text-blue-600 font-semibold"><i data-lucide="check-circle" class="w-4 h-4 mr-1"></i> VERIFIED</span>
                                                        </template>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-6 text-center align-middle">
                                            <span x-text="source.type" :class="source.type === 'YouTube' ? 'text-red-600 bg-red-50' : 'text-indigo-600 bg-indigo-50'" class="px-3 py-1 rounded-full text-[9px] font-black uppercase"></span>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="text-[13px] font-mono text-slate-500 truncate" style="max-width:420px;" x-text="source.url"></div>
                                        </td>
                                        <td class="px-8 py-6">
                                            <div class="flex justify-center gap-3">
                                                <button @click="openEditMediaSource(source)" class="p-2 bg-emerald-50 text-emerald-600 rounded-lg hover:bg-emerald-600 hover:text-white transition-colors"><i data-lucide="edit-2" class="w-4 h-4"></i></button>
                                                <button @click="deleteMediaSource(source)" class="p-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-colors"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </template>
            </div>
        </template>

    </div>

    @include('admin.galeri-modals')

    <!-- Toast -->
    <div x-show="toast.visible" x-transition class="fixed bottom-6 right-6 z-50">
        <div class="bg-black/80 text-white px-4 py-2 rounded-lg shadow-lg"> 
            <span x-text="toast.message"></span>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function galeriManager() {
    return {
        activeTab: 'kelola',
        sosmedView: 'jelajah',
        searchQuery: '',
        searchSosmed: '',
        filterSosmedTipe: 'all',
        sosmedSort: 'source_asc',
        // kelola filters
        filterType: 'all',
        sortOrder: 'newest',
        modalOpen: false,
        editMode: false,
        sourceModalOpen: false,
        
        stats: [
            { label: 'Total Dokumentasi', value: '0', icon: 'image', bg: 'bg-blue-50', color: 'text-blue-600' },
            { label: 'Foto (RSS)', value: '0', icon: 'rss', bg: 'bg-indigo-50', color: 'text-indigo-600' },
            { label: 'Video (YT)', value: '0', icon: 'video', bg: 'bg-red-50', color: 'text-red-600' },
            { label: 'Total Views', value: '0', icon: 'eye', bg: 'bg-emerald-50', color: 'text-emerald-600' },
        ],

        mediaList: [],

        // will be populated from DB (recent items)
        sosmedData: [],

        // populated from backend media sources endpoint
        mediaSources: [],
        sourceForm: { id: null, platform: 'RSS', identifier: '', name: '', verified: false },
        // edit state for media source modal
        isEdit: false,
        editId: null,
        // simple toast
        toast: { visible: false, message: '' },
        // live feed
        liveGaleriList: [],
        loadingLive: false,
        previewItem: null,
        previewModalOpen: false,
        // seen ids persisted in localStorage to mark 'BARU' items
        seenIds: [],

        formData: { id: null, judul: '', tipe: 'foto', thumbnail: '', thumbnailType: 'url', thumbnailFile: null, deskripsi: '', posting_date: new Date().toISOString().split('T')[0], link: '', videoUrl: '' },

        get filteredMedia() {
            const q = (this.searchQuery || '').toLowerCase();
            let list = this.mediaList.filter(m => m.judul.toLowerCase().includes(q));
            if (this.filterType && this.filterType !== 'all') {
                list = list.filter(m => m.tipe === this.filterType);
            }
            // sort by posting_date if available, otherwise by id
            list.sort((a,b) => {
                const da = a.posting_date ? new Date(a.posting_date) : null;
                const db = b.posting_date ? new Date(b.posting_date) : null;
                if (da && db) {
                    return this.sortOrder === 'newest' ? db - da : da - db;
                }
                return this.sortOrder === 'newest' ? (b.id - a.id) : (a.id - b.id);
            });
            return list;
        },

        get filteredSosmed() {
            const q = (this.searchSosmed || '').toLowerCase();
            let list = this.sosmedData.filter(m => {
                const matchType = this.filterSosmedTipe === 'all' || m.tipe === this.filterSosmedTipe;
                const matchQuery = !q || (m.judul || '').toLowerCase().includes(q);
                return matchType && matchQuery;
            });

            // sort by selected option
            if (this.sosmedSort === 'source_asc') {
                list.sort((a,b) => ('' + (a.source||'')).localeCompare('' + (b.source||'')));
            } else if (this.sosmedSort === 'source_desc') {
                list.sort((a,b) => ('' + (b.source||'')).localeCompare('' + (a.source||'')));
            } else if (this.sosmedSort === 'published_desc') {
                list.sort((a,b) => new Date(b.published_at || 0) - new Date(a.published_at || 0));
            } else if (this.sosmedSort === 'published_asc') {
                list.sort((a,b) => new Date(a.published_at || 0) - new Date(b.published_at || 0));
            }

            return list;
        },

        init() {
            this.$nextTick(() => { lucide.createIcons(); });
            this.$watch('activeTab', () => { this.$nextTick(() => lucide.createIcons()); });
            this.$watch('sosmedView', () => { this.$nextTick(() => lucide.createIcons()); });
            // load seen ids from localStorage before fetching lists
            this.loadSeenIds();
            // load initial galeri list from backend
            this.loadGaleri();
            // load live feed for sosmed jelajah
            this.loadLiveGaleri();
        },

        loadSeenIds() {
            try {
                const raw = localStorage.getItem('seen_media_ids');
                this.seenIds = raw ? JSON.parse(raw) : [];
            } catch (e) {
                this.seenIds = [];
            }
        },

        saveSeenIds() {
            try {
                localStorage.setItem('seen_media_ids', JSON.stringify(this.seenIds || []));
            } catch (e) {
                // ignore
            }
        },

        markSeen(id) {
            if (!id) return;
            try {
                if (!this.seenIds) this.seenIds = [];
                if (!this.seenIds.includes(id)) {
                    this.seenIds.push(id);
                    this.saveSeenIds();
                    // update in-memory lists so UI updates immediately
                    this.sosmedData = this.sosmedData.map(s => s.id === id ? ({ ...s, is_new: false }) : s);
                    this.liveGaleriList = this.liveGaleriList.map(l => l.id === id ? ({ ...l, is_new: false }) : l);
                    this.mediaList = this.mediaList.map(m => m.id === id ? ({ ...m, is_new: false }) : m);
                }
            } catch (e) { }
        },

        async loadGaleri() {
            try {
                const res = await fetch('/admin/galeri/list', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const payload = await res.json();
                    console.log('admin: loadGaleri payload', payload);
                    const data = payload.data || [];
                    // normalize items and compute frontend thumbnail path
                    this.mediaList = data.map(it => ({
                        ...it,
                        thumbnail: it.thumbnail || it.thumbnail_url || it.img || (it.thumbnail_path ? ('/storage/' + it.thumbnail_path) : null)
                    }));

                    // compute stats from returned gallery data
                    const total = this.mediaList.length;
                    const fotoCount = this.mediaList.filter(i => i.tipe === 'foto').length;
                    const videoCount = this.mediaList.filter(i => i.tipe === 'video').length;
                    const totalViews = this.mediaList.reduce((s, i) => s + (i.views ? parseInt(i.views || 0) : 0), 0);

                    // update stats display (format numbers)
                    this.stats[0].value = total.toLocaleString();
                    this.stats[1].value = fotoCount.toLocaleString();
                    this.stats[2].value = videoCount.toLocaleString();
                    this.stats[3].value = totalViews ? totalViews.toLocaleString() : '0';

                    // populate sosmedData with most recent items for monitoring view
                    this.sosmedData = this.mediaList.slice(0,6).map(it => ({
                        id: it.id,
                        judul: it.judul,
                        tipe: it.tipe,
                        thumbnail: it.thumbnail || null,
                        img: it.thumbnail || null,
                        source: it.source || null,
                        published_at: it.posting_date || null,
                        is_added: !!it.is_added,
                        is_new: !(this.seenIds || []).includes(it.id),
                        external_id: it.external_id || null
                    }));

                    this.$nextTick(() => lucide.createIcons());

                    // also fetch registered media sources
                    this.loadMediaSources();
                }
            } catch (e) { console.error('loadGaleri failed', e); }
        },

        async loadMediaSources() {
            try {
                const res = await fetch('/admin/berita/mediasources', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const payload = await res.json();
                    // expect payload.data or array
                    const srcs = payload.data || payload || [];
                    this.mediaSources = srcs.map(s => ({ id: s.id, name: s.name || s.identifier, type: s.platform || s.type || 'RSS', url: s.identifier || s.url || '' , verified: s.verified ? true : false }));
                    this.$nextTick(() => lucide.createIcons());
                }
            } catch (e) { console.error('loadMediaSources failed', e); }
        },

        async loadLiveGaleri() {
            this.loadingLive = true;
            try {
                const res = await fetch('/admin/galeri/live', { headers: { 'Accept': 'application/json' } });
                if (res.ok) {
                    const data = await res.json();
                    this.liveGaleriList = data || [];
                    // map to display list used by jelajah, use favicon fallback when thumbnail missing or not an image
                    this.sosmedData = this.liveGaleriList.map(it => {
                        let thumb = it.thumbnail || '';
                        const isImage = (u) => {
                            try {
                                if (!u) return false;
                                const p = new URL(u, location.href).pathname;
                                return /\.(jpg|jpeg|png|gif|webp|bmp|svg)$/i.test(p) || /img\.youtube\.com/.test(u);
                            } catch(e) { return false; }
                        };
                        if (!thumb || !isImage(thumb)) {
                            // try using source_identifier to build favicon fallback
                            try {
                                const domain = it.source_identifier ? (new URL(it.source_identifier)).hostname : (it.source || '');
                                thumb = domain ? ('https://www.google.com/s2/favicons?domain=' + domain) : '/images/placeholder.png';
                            } catch(e) { thumb = '/images/placeholder.png'; }
                        }
                        const finalThumb = it.thumbnail || it.thumbnail_url || it.img || thumb;
                        return {
                            id: it.id,
                            judul: it.title,
                            tipe: it.type === 'video' ? 'video' : 'foto',
                            img: finalThumb,
                            thumbnail: finalThumb,
                            source: it.source,
                            published_at: it.published_at,
                            is_added: !!it.is_added,
                            is_new: !(this.seenIds || []).includes(it.id),
                            external_id: it.external_id
                        };
                    });
                    this.$nextTick(() => lucide.createIcons());
                } else {
                    console.error('loadLiveGaleri failed', res.status);
                }
            } catch (e) { console.error('loadLiveGaleri error', e); }
            this.loadingLive = false;
        },

        openPreview(item) {
            this.previewItem = item;
            this.previewModalOpen = true;
            // mark item as seen (remove NEW tag)
            try { this.markSeen(item.id); } catch(e) {}
            this.$nextTick(() => lucide.createIcons());
        },

        async importToGaleri(item) {
            try {
                const fd = new FormData();
                fd.append('judul', item.title || item.judul || '');
                fd.append('deskripsi', item.description || '');
                fd.append('posting_date', item.published_at || '');
                fd.append('thumbnail_type', 'url');
                fd.append('thumbnail_url', item.thumbnail || item.img || '');
                fd.append('tipe', item.type === 'video' ? 'video' : 'foto');
                fd.append('source', item.source || '');
                fd.append('external_id', item.external_id || '');
                // include original link if available
                fd.append('link', item.link || item.link_url || item.source_identifier || item.external_id || '');
                fd.append('videoUrl', item.videoUrl || item.video_url || '');

                console.log('importToGaleri sending link/videoUrl', item.link || item.link_url || item.source_identifier || item.external_id || '', item.videoUrl || item.video_url || '');
                const res = await fetch('/admin/galeri/store', {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                    body: fd
                });
                if (res.ok) {
                    const payload = await res.json();
                    const newItem = payload.data || payload;
                    console.log('importToGaleri response', newItem);
                    // normalize thumbnail
                    newItem.thumbnail = newItem.thumbnail || (newItem.thumbnail_path ? ('/storage/'+newItem.thumbnail_path) : (newItem.thumbnail_url || '/images/placeholder.png'));
                    this.mediaList.unshift(newItem);
                    // mark as added in live list and sosmedData
                    this.liveGaleriList = this.liveGaleriList.map(l => l.external_id === item.external_id ? ({ ...l, is_added: true }) : l);
                    this.sosmedData = this.sosmedData.map(s => s.external_id === item.external_id ? ({ ...s, is_added: true }) : s);
                    this.showToast('Berhasil ditambahkan ke galeri');
                    this.previewModalOpen = false;
                } else {
                    const err = await res.json().catch(() => ({}));
                    alert(err.message || 'Gagal menarik ke galeri');
                }
            } catch (e) { console.error('importToGaleri error', e); alert('Kesalahan jaringan saat import'); }
        },

        openAddMediaSource() {
            this.isEdit = false;
            this.editId = null;
            this.sourceForm = { id: null, platform: 'RSS', identifier: '', name: '', verified: false };
            this.sourceModalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        openEditMediaSource(src) {
            this.isEdit = true;
            this.editId = src.id;
            this.sourceForm = { id: src.id, platform: src.type || 'RSS', identifier: src.url || '', name: src.name || '', verified: src.verified || false };
            this.sourceModalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        showToast(msg = '') {
            this.toast.message = msg;
            this.toast.visible = true;
            setTimeout(() => { this.toast.visible = false; }, 3000);
        },

        // media source CRUD
        openSourceModal(edit = false, src = null) {
            if (edit && src) {
                this.sourceForm = { id: src.id, platform: src.type || 'RSS', identifier: src.url || '', name: src.name || '', verified: src.verified || false };
            } else {
                this.sourceForm = { id: null, platform: 'RSS', identifier: '', name: '', verified: false };
            }
            this.sourceModalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        async saveMediaSource() {
            try {
                const fd = new FormData();
                fd.append('platform', this.sourceForm.platform || 'RSS');
                fd.append('identifier', this.sourceForm.identifier || '');
                fd.append('name', this.sourceForm.name || '');
                fd.append('verified', this.sourceForm.verified ? 1 : 0);

                const url = this.sourceForm.id ? `/admin/berita/mediasources/${this.sourceForm.id}` : '/admin/berita/mediasources';
                const method = 'POST';
                const res = await fetch(url, {
                    method,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                    body: fd
                });
                if (res.ok) {
                    this.sourceModalOpen = false;
                    await this.loadMediaSources();
                    // show toast depending on mode
                    if (this.isEdit) {
                        this.showToast('Data berhasil diperbarui');
                    } else {
                        this.showToast('Data berhasil ditambahkan');
                    }
                    // reset edit state
                    this.isEdit = false;
                    this.editId = null;
                } else {
                    const err = await res.json().catch(() => ({}));
                    alert(err.message || 'Gagal menyimpan sumber media');
                }
            } catch (e) {
                console.error(e);
                alert('Kesalahan jaringan saat menyimpan sumber');
            }
        },

        async deleteMediaSource(src) {
            if (!confirm('Hapus sumber media ini?')) return;
            try {
                const res = await fetch(`/admin/berita/mediasources/${src.id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                });
                if (res.ok) {
                    this.mediaSources = this.mediaSources.filter(s => s.id !== src.id);
                    this.showToast('Data berhasil dihapus');
                } else {
                    alert('Gagal menghapus sumber');
                }
            } catch (e) { console.error(e); alert('Kesalahan jaringan saat menghapus sumber'); }
        },

        openModal(mode, data = null) {
            this.editMode = mode === 'edit';
            this.formData = data ? ({ ...data, thumbnailType: data.thumbnailFile ? 'file' : 'url', thumbnailFile: null, posting_date: data.posting_date || new Date().toISOString().split('T')[0], link: (data.link ?? data.link_url ?? ''), videoUrl: (data.videoUrl ?? data.video_url ?? '') }) : { id: null, judul: '', tipe: 'foto', thumbnail: '', thumbnailType: 'url', thumbnailFile: null, deskripsi: '', posting_date: new Date().toISOString().split('T')[0], link: '', videoUrl: '' };
            this.modalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        async saveMedia() {
            try {
                const fd = new FormData();
                fd.append('judul', this.formData.judul || '');
                fd.append('tipe', this.formData.tipe || 'foto');
                fd.append('deskripsi', this.formData.deskripsi || '');
                fd.append('posting_date', this.formData.posting_date || '');
                fd.append('thumbnail_type', this.formData.thumbnailType || 'url');
                if (this.formData.thumbnailType === 'url') {
                    fd.append('thumbnail_url', this.formData.thumbnail || '');
                } else if (this.formData.thumbnailFile) {
                    fd.append('thumbnail_file', this.formData.thumbnailFile);
                }
                // include optional external link
                fd.append('link', this.formData.link || '');
                fd.append('videoUrl', this.formData.videoUrl || '');

                const url = this.editMode && this.formData.id ? `/admin/galeri/${this.formData.id}/update` : '/admin/galeri/store';
                const method = 'POST';
                console.log('saveMedia sending link', this.formData.link);
                const res = await fetch(url, {
                    method,
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
                    body: fd
                });
                if (res.ok) {
                    const payload = await res.json();
                    console.log('saveMedia response', payload);
                    const item = payload.data || payload;
                    // normalize thumbnail for frontend display
                    let thumb = '/images/placeholder.png';
                    if (item.thumbnail_path) {
                        thumb = '/storage/' + item.thumbnail_path;
                    } else if (item.thumbnail_url) {
                        thumb = item.thumbnail_url;
                    } else if (this.formData.thumbnail && this.formData.thumbnailType === 'file') {
                        // use preview URL (objectURL) while server path may not be ready
                        thumb = this.formData.thumbnail;
                    }
                    item.thumbnail = thumb;
                    if (this.editMode) {
                        const idx = this.mediaList.findIndex(m => m.id == item.id);
                        if (idx !== -1) this.mediaList.splice(idx, 1, item);
                    } else {
                        this.mediaList.unshift(item);
                    }
                    this.modalOpen = false;
                } else {
                    const err = await res.json().catch(() => ({}));
                    alert(err.message || 'Gagal menyimpan media');
                }
            } catch (e) {
                console.error(e);
                alert('Kesalahan jaringan saat menyimpan');
            }
        },

        handleFileUpload(event) {
            const f = event.target.files && event.target.files[0];
            if (!f) return;
            this.formData.thumbnailFile = f;
            this.formData.thumbnailType = 'file';
            // preview
            try { this.formData.thumbnail = URL.createObjectURL(f); } catch(e) { this.formData.thumbnail = ''; }
        },

        openSourceModal() {
            this.sourceModalOpen = true;
            this.$nextTick(() => lucide.createIcons());
        },

        pullToRedaksi(item) {
            this.activeTab = 'kelola';
            this.openModal('create', {
                judul: item.judul,
                tipe: item.tipe,
                thumbnail: item.thumbnail || item.img || '',
                deskripsi: `Konten ditarik dari ${item.tipe === 'foto' ? 'RSS' : 'YouTube'}.`,
                link: item.link || item.link_url || item.source_identifier || item.external_id || '',
                videoUrl: item.videoUrl || item.video_url || ''
            });
        },

        async deleteMedia(id) {
            if(!confirm('Hapus dari galeri redaksi?')) return;
            try {
                const res = await fetch(`/admin/galeri/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'Accept': 'application/json' }
                });
                if (res.ok) {
                    this.mediaList = this.mediaList.filter(m => m.id !== id);
                } else {
                    alert('Gagal menghapus item');
                }
            } catch (e) { console.error(e); alert('Kesalahan jaringan saat menghapus'); }
        }
    }
}
</script>
@endpush