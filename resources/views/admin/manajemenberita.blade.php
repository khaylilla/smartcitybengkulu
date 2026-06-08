@extends('layouts.admin')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div x-data="beritaManager()" x-init="init()" class="min-h-screen p-4 md:p-8 space-y-6 bg-[#F4F7FE] dark:bg-[#031029] transition-colors duration-500">
    
    <div class="relative overflow-hidden rounded-[40px] shadow-2xl group">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1B3D] via-[#2B3674] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20">
                    <i data-lucide="edit-3" class="w-10 h-10 text-white"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tighter uppercase italic">
                        MANAJEMEN <span class="text-red-500">BERITA</span>
                    </h1>
                    <p class="text-white/70 font-medium italic">Tulis dan publikasikan berita internal kota.</p>
                </div>
            </div>
            
                <div class="bg-black/20 backdrop-blur-md p-2 rounded-[25px] border border-white/10 flex gap-2">
                    <a href="{{ route('admin.berita') }}" class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2 bg-white text-[#0A1B3D] shadow-lg">
                        <i data-lucide="file-text" class="w-4 h-4"></i> Kelola Berita
                    </a>
                    <a href="{{ route('admin.berita.monitoring-sosmed') }}" class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2 text-white hover:bg-white/10">
                        <i data-lucide="globe" class="w-4 h-4"></i> Monitoring Sosmed
                    </a>
                </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6" data-aos="fade-up">
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-6 rounded-3xl text-white shadow-lg relative overflow-hidden group">
            <div class="relative z-10"><p class="text-sm font-medium opacity-80">Total Berita</p><h3 class="text-4xl font-black mt-1" x-text="stats.total">0</h3></div>
            <i data-lucide="newspaper" class="absolute right-4 top-1/2 -translate-y-1/2 w-16 h-16 opacity-20 group-hover:scale-110 transition-transform"></i>
        </div>
        <div class="bg-gradient-to-br from-teal-500 to-emerald-600 p-6 rounded-3xl text-white shadow-lg relative overflow-hidden group">
            <div class="relative z-10"><p class="text-sm font-medium opacity-80">Published</p><h3 class="text-4xl font-black mt-1" x-text="stats.published">0</h3></div>
            <i data-lucide="check-circle" class="absolute right-4 top-1/2 -translate-y-1/2 w-16 h-16 opacity-20 group-hover:scale-110 transition-transform"></i>
        </div>
        <div class="bg-gradient-to-br from-blue-600 to-indigo-800 p-6 rounded-3xl text-white shadow-lg relative overflow-hidden group">
            <div class="relative z-10"><p class="text-sm font-medium opacity-80">Total Views</p><h3 class="text-4xl font-black mt-1">{{ number_format($totalViews ?? 0) }}</h3></div>
            <i data-lucide="eye" class="absolute right-4 top-1/2 -translate-y-1/2 w-16 h-16 opacity-20 group-hover:scale-110 transition-transform"></i>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 p-4 rounded-[30px] shadow-sm border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row gap-4">
        <div class="relative flex-1 group">
            <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-red-600 transition-colors"></i>
            <input type="text" x-model="searchQuery" 
                placeholder="Cari judul berita..." 
                class="w-full pl-14 pr-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none focus:ring-2 focus:ring-red-600/20 dark:text-white font-medium">
        </div>
    </div>

    <div class="relative min-h-[500px]">
        <div class="space-y-6" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4">
            <div class="flex justify-between items-center px-4">
                <h2 class="text-2xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter">Hasil Redaksi <span class="text-red-600" x-show="searchQuery" x-text="` '${searchQuery}'`"></span></h2>
                <button @click="openCreateModal()" class="bg-[#0A1B3D] text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase hover:bg-red-600 transition-all flex items-center gap-2 shadow-xl">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tulis Baru
                </button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="news in filteredBerita" :key="news.id">
                    <div class="bg-white dark:bg-slate-800/40 p-6 rounded-[40px] border border-slate-100 dark:border-slate-800 group hover:shadow-2xl transition-all duration-500">
                            <div class="relative h-48 rounded-[30px] overflow-hidden mb-6 shadow-lg">
                                <img :src="(news.img && news.img.toString().startsWith('http')) ? news.img : (news.img ? '/storage/'+news.img : '/images/placeholder.png')" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='/images/placeholder.png'" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div class="absolute top-4 left-4">
                                        <span class="px-3 py-1 bg-red-600 text-white text-[9px] font-black rounded-lg uppercase tracking-widest" x-text="news.category"></span>
                                        <template x-if="(news.tags || '').toString().toUpperCase().includes('TRENDING')">
                                            <span class="ml-2 px-2 py-1 bg-yellow-400 text-[#0A1B3D] text-[9px] font-black rounded-lg uppercase tracking-widest">TRENDING</span>
                                        </template>
                            </div>
                        </div>
                        <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white italic leading-tight mb-4 group-hover:text-red-600 transition-colors line-clamp-2" x-text="news.title"></h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm italic line-clamp-2 mb-6" x-text="news.excerpt"></p>
                        
                        <template x-if="news.url">
                            <a :href="news.url" target="_blank" class="text-[10px] text-blue-500 font-bold hover:underline mb-4 block italic">Lihat Sumber Berita →</a>
                        </template>

                        <div class="flex gap-2 border-t border-slate-50 dark:border-slate-700 pt-6">
                            <button @click="editBerita(news)" class="flex-1 py-3 bg-[#0A1B3D] text-white rounded-xl font-black text-[10px] uppercase hover:bg-[#08162e] transition-all">Edit</button>
                            <button @click="confirmDelete(news)" class="px-4 py-3 bg-slate-100 dark:bg-slate-700 rounded-xl hover:bg-red-600 hover:text-white transition-all"><i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i></button>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="filteredBerita.length === 0" class="py-20 text-center">
                <i data-lucide="search-x" class="w-16 h-16 text-slate-300 mx-auto mb-4"></i>
                <p class="text-slate-500 font-bold italic">Tidak ada berita yang cocok dengan pencarian kamu.</p>
            </div>
        </div>
    </div>

    <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto" x-cloak>
        <div @click="modalOpen = false" class="fixed inset-0 bg-[#0A1B3D]/80 backdrop-blur-xl transition-opacity"></div>
        
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-2xl rounded-[50px] shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-800 animate-modal-enter my-auto">
            <div class="sticky top-0 z-10 p-10 bg-gradient-to-r from-[#0A1B3D] to-[#2B3674] text-white flex justify-between items-center">
                <div>
                    <h3 class="text-3xl font-black uppercase italic tracking-tighter" x-text="editMode ? 'Editor Redaksi' : 'Rilis Konten'"></h3>
                    <p class="text-white/60 font-medium">Finalisasi publikasi warta bengkulu</p>
                </div>
                <button @click="modalOpen = false" class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center hover:bg-red-600 transition-colors">
                    <i data-lucide="x" class="w-6 h-6"></i>
                </button>
            </div>

            <form @submit.prevent="submitForm()" class="p-10 space-y-6">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Headline</label>
                    <input type="text" x-model="formData.title" placeholder="Masukan judul berita..." class="w-full px-8 py-5 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold text-lg dark:text-white">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Kategori (Input Sendiri)</label>
                        <input type="text" x-model="formData.category" placeholder="Contoh: SOSIAL" class="w-full px-8 py-5 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Media (Pilih File)</label>
                        <input type="file" @change="handleFileUpload($event)" class="w-full px-8 py-4 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white text-xs">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">URL Sumber Berita</label>
                    <input type="url" x-model="formData.url" placeholder="https://..." class="w-full px-8 py-5 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Penulis / Sumber</label>
                        <input type="text" x-model="formData.author" placeholder="Contoh: BengkuluNews" class="w-full px-8 py-5 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Tanggal Publikasi</label>
                        <input type="date" x-model="formData.date" class="w-full px-8 py-5 rounded-[25px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Ringkasan Narasi (Excerpt)</label>
                    <textarea x-model="formData.excerpt" rows="4" placeholder="Tulis ringkasan berita di sini..." class="w-full px-8 py-6 rounded-[30px] bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white"></textarea>
                </div>

                <button type="submit" class="w-full bg-[#0A1B3D] text-white py-6 rounded-[25px] font-black uppercase text-xs tracking-[0.2em] shadow-2xl hover:bg-red-600 transition-all">Publish Warta Sekarang</button>
            </form>
        </div>
    </div>

    <div class="fixed bottom-10 right-10 z-[120] flex flex-col gap-3">
        <template x-for="t in toasts" :key="t.id">
            <div :class="`px-8 py-5 rounded-[25px] shadow-2xl text-white font-black flex items-center gap-4 animate-slide-in ${t.type === 'success' ? 'bg-[#0A1B3D]' : 'bg-red-600'}`">
                <i data-lucide="check-circle" class="w-5 h-5 text-red-500"></i><span x-text="t.message"></span>
            </div>
        </template>
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function beritaManager() {
        const getCsrf = () => document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        return {
            searchQuery: '',
            modalOpen: false,
            editMode: false,
            fileObj: null,
            formData: { id: '', title: '', category: '', excerpt: '', img: '', author: '', date: '', url: '', status: 'published' },
            toasts: [],
            stats: { total: 0, published: 0, views: '0' },

            beritaList: [],

            get filteredBerita() {
                const q = (this.searchQuery || '').toLowerCase();
                return (this.beritaList || []).filter(n => (n.title || '').toLowerCase().includes(q));
            },

            get sortedBerita() {
                const copy = Array.from(this.beritaList || []);
                const q = (this.searchQuery || '').toLowerCase();
                return copy.filter(n => (n.title || '').toLowerCase().includes(q));
            },

            updateStats() {
                this.stats.total = (this.beritaList || []).length;
                this.stats.published = (this.beritaList || []).filter(b => b.status === 'published').length;
                this.stats.draft = this.stats.total - this.stats.published;
            },

            handleFileUpload(event) {
                const file = event.target.files[0];
                if (file) {
                    this.fileObj = file;
                    this.formData.img = URL.createObjectURL(file);
                }
            },

            async loadBerita() {
                try {
                    const res = await fetch('/admin/berita/list');
                    if (res.ok) {
                        this.beritaList = await res.json();
                        this.updateStats();
                    }
                } catch (e) { console.error(e); }
            },

            async submitForm() {
                const fd = new FormData();
                fd.append('title', this.formData.title || '');
                fd.append('category', this.formData.category || '');
                fd.append('excerpt', this.formData.excerpt || '');
                fd.append('author', this.formData.author || '');
                fd.append('date', this.formData.date || '');
                fd.append('url', this.formData.url || '');
                fd.append('status', this.formData.status || 'published');
                if (this.fileObj) fd.append('img', this.fileObj);
                else if (this.formData.img) fd.append('img', this.formData.img);

                try {
                    let res;
                    if (this.editMode && this.formData.id) {
                        res = await fetch(`/admin/berita/${this.formData.id}/update`, { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf() }, body: fd });
                    } else {
                        res = await fetch('/admin/berita/store', { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf() }, body: fd });
                    }

                    if (res.ok) {
                        const payload = await res.json();
                        const berita = payload.data || payload;
                        if (this.editMode) {
                            const idx = this.beritaList.findIndex(b => b.id == berita.id);
                            if (idx !== -1) this.beritaList.splice(idx, 1, berita);
                        } else {
                            this.beritaList.unshift(berita);
                        }
                        this.updateStats();
                        this.modalOpen = false;
                        this.fileObj = null;
                        this.addToast('Berita Berhasil Disimpan');
                        this.$nextTick(() => lucide.createIcons());
                    } else {
                        const err = await res.json().catch(() => ({}));
                        console.error('Save failed', err);
                        alert('Gagal menyimpan berita');
                    }
                } catch (e) { console.error(e); alert('Terjadi kesalahan jaringan'); }
            },

            addToast(message) {
                const id = Date.now();
                this.toasts.push({ id, message, type: 'success' });
                setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3000);
            },

            openCreateModal() {
                this.editMode = false;
                this.fileObj = null;
                this.formData = { id: '', title: '', category: '', excerpt: '', img: '', author: '', date: '', url: '', status: 'published' };
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            editBerita(news) {
                this.editMode = true;
                this.fileObj = null;
                this.formData = { ...news };
                if (news.date) this.formData.date = new Date(news.date).toISOString().split('T')[0];
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async confirmDelete(news) {
                if (!confirm('Hapus redaksi?')) return;
                try {
                    const res = await fetch(`/admin/berita/${news.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Accept': 'application/json' } });
                    if (res.ok) {
                        this.beritaList = this.beritaList.filter(n => n.id !== news.id);
                        this.updateStats();
                        this.addToast('Berita dihapus');
                    } else {
                        alert('Gagal menghapus berita');
                    }
                } catch (e) { console.error(e); alert('Terjadi kesalahan jaringan'); }
            },

            init() {
                AOS.init({ duration: 800 });
                lucide.createIcons();
                this.loadBerita();
                this.$nextTick(() => lucide.createIcons());
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    @keyframes modal-enter { from { opacity: 0; transform: scale(0.9) translateY(30px); } to { opacity: 1; transform: scale(1) translateY(0); } }
    .animate-modal-enter { animation: modal-enter 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
    
    /* Scrollbar Style for Modal */
    .overflow-y-auto::-webkit-scrollbar { width: 6px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: transparent; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #DC2626; border-radius: 10px; }
</style>
@endsection
