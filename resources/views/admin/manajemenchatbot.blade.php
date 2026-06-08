@extends('layouts.admin')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div x-data="chatbotManager()" class="min-h-screen p-4 md:p-8 space-y-6 bg-[#F4F7FE] dark:bg-[#031029] transition-colors duration-500">
    
    <div class="relative overflow-hidden rounded-[40px] shadow-2xl group">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1B3D] via-[#1E3A8A] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20">
                    <i data-lucide="bot" class="w-10 h-10 text-white"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tighter uppercase italic">
                        AI CHATBOT <span class="text-red-500">CENTER</span>
                    </h1>
                    <p class="text-white/70 font-medium italic">Panel kendali kecerdasan buatan Smart City Bengkulu.</p>
                </div>
            </div>
            
            <div class="bg-black/20 backdrop-blur-md p-2 rounded-[25px] border border-white/10 flex gap-2">
                <button @click="activeTab = 'knowledge'" 
                    :class="activeTab === 'knowledge' ? 'bg-white text-[#0A1B3D]' : 'text-white hover:bg-white/10'"
                    class="shadow-lg px-8 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2">
                    <i data-lucide="brain-circuit" class="w-4 h-4"></i> FAQ Management
                </button>
                <button @click="activeTab = 'statistics'" 
                    :class="activeTab === 'statistics' ? 'bg-white text-[#0A1B3D]' : 'text-white hover:bg-white/10'"
                    class="shadow-lg px-8 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Statistik Bot
                </button>
            </div>
        </div>
    </div>

    <div class="relative">
        
        <template x-if="activeTab === 'knowledge'">
            <div class="space-y-8" x-transition:enter="transition ease-out duration-300 translate-y-4">
                <div class="bg-white dark:bg-slate-900 p-8 md:p-10 rounded-[50px] shadow-sm border border-slate-100 dark:border-slate-800">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
                        <div class="flex items-center gap-4">
                            <div class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-2xl text-blue-600">
                                <i data-lucide="help-circle" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-3">
                                    <h2 class="text-xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-widest">FAQ Management</h2>
                                    <span class="px-4 py-1 bg-red-600 text-white text-[10px] font-black rounded-full uppercase tracking-tighter shadow-lg" x-text="'Total: ' + faqCount"></span>
                                </div>
                                <p class="text-slate-400 text-sm font-medium italic">Kelola pertanyaan umum dan jawaban bot.</p>
                            </div>
                        </div>
                        <button @click="openKnowledgeModal()" class="bg-[#0A1B3D] text-white px-8 py-4 rounded-[20px] font-black text-[10px] uppercase hover:bg-red-600 transition-all flex items-center gap-2 shadow-xl">
                            <i data-lucide="plus" class="w-4 h-4"></i> Tambah FAQ Baru
                        </button>
                    </div>

                    

                    <!-- Search (minimal) -->
                    <div class="mb-4">
                        <input
                            type="text"
                            x-model="searchQuery"
                            placeholder="Cari pertanyaan..."
                            class="w-full mb-4 px-4 py-2 border rounded-lg">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-separate border-spacing-y-3">
                            <thead>
                                <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">
                                    <th class="px-6 py-4">Pertanyaan</th>
                                    <th class="px-6 py-4">Jawaban Bot</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="faq in paginatedFaqs()" :key="faq.id">
                                    <tr class="bg-slate-50 dark:bg-slate-800/50 rounded-3xl transition-all hover:scale-[1.01]">
                                        <td class="px-6 py-5 rounded-l-[25px] border-y border-l border-transparent w-1/3">
                                            <p class="font-bold text-[#0A1B3D] dark:text-white text-sm italic" x-text="faq.title"></p>
                                        </td>
                                        <td class="px-6 py-5 border-y border-transparent">
                                            <p class="text-slate-500 dark:text-slate-400 text-xs italic line-clamp-2 leading-relaxed" x-text="faq.content"></p>
                                        </td>
                                        <td class="px-6 py-5 rounded-r-[25px] border-y border-r border-transparent text-center">
                                            <div class="flex justify-center gap-2">
                                                <button @click="editKnowledge(faq)" class="p-3 bg-white dark:bg-slate-700 text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm group">
                                                    <i data-lucide="edit-2" class="w-4 h-4"></i>
                                                </button>
                                                <button @click="deleteKnowledge(faq.id)" class="p-3 bg-white dark:bg-slate-700 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all shadow-sm group">
                                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination (minimal) -->
                    <div class="flex justify-between items-center mt-4">
                        <button
                            @click="currentPage--"
                            :disabled="currentPage === 1">
                            ⬅️
                        </button>

                        <span>
                            <span x-text="currentPage"></span> /
                            <span x-text="totalPages()"></span>
                        </span>

                        <button
                            @click="currentPage++"
                            :disabled="currentPage >= totalPages()">
                            ➡️
                        </button>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="activeTab === 'statistics'">
            <div class="space-y-8" x-transition:enter="transition cubic-bezier(0.4, 0, 0.2, 1) duration-700 opacity-0 translate-y-12" x-transition:enter-end="opacity-100 translate-y-0">
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 bg-white dark:bg-slate-900 p-8 rounded-[50px] border border-slate-100 dark:border-slate-800 shadow-xl relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-10 opacity-[0.03] dark:opacity-[0.05]">
                            <i data-lucide="trending-up" class="w-40 h-40"></i>
                        </div>
                        
                        <div class="flex justify-between items-end mb-10">
                            <div class="flex items-center gap-5">
                                <div class="w-14 h-14 bg-gradient-to-br from-red-500 to-red-700 rounded-2xl flex items-center justify-center shadow-lg shadow-red-500/30">
                                    <i data-lucide="message-circle" class="w-7 h-7 text-white"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black italic uppercase tracking-tighter text-[#0A1B3D] dark:text-white">Most Wanted Info</h3>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-[0.2em]">Pertanyaan paling populer minggu ini</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-4">
                            <template x-for="(q, index) in statistics.top_questions" :key="index">
                                <div class="group flex items-center gap-6 p-5 bg-slate-50 dark:bg-slate-800/40 rounded-[30px] transition-all hover:bg-white dark:hover:bg-slate-800 border border-transparent hover:border-red-500/20 hover:shadow-xl hover:shadow-red-500/5">
                                    <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center bg-white dark:bg-slate-700 shadow-inner rounded-2xl">
                                        <span class="text-lg font-black italic text-red-500" x-text="'#' + (index + 1)"></span>
                                    </div>
                                    <div class="flex-grow">
                                        <p class="text-sm font-bold text-[#0A1B3D] dark:text-white mb-2 italic" x-text="q.message"></p>
                                        <div class="w-full bg-slate-200 dark:bg-slate-700 h-1.5 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r from-red-500 to-red-300 rounded-full transition-all duration-1000 delay-300" 
                                                 :style="`width: ${Math.min((q.total / (statistics.top_questions[0]?.total || 1)) * 100, 100)}%`"></div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="block text-2xl font-black text-red-600 italic" x-text="q.total"></span>
                                        <span class="text-[9px] font-black uppercase text-slate-400">Hits</span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-gradient-to-br from-[#0A1B3D] to-[#1e3a8a] p-8 rounded-[50px] shadow-2xl relative overflow-hidden group">
                            <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/5 rounded-full blur-3xl group-hover:bg-white/10 transition-all duration-700"></div>
                            
                            <div class="flex items-center gap-4 mb-8">
                                <div class="p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20">
                                    <i data-lucide="users" class="w-6 h-6 text-white"></i>
                                </div>
                                <h3 class="font-black italic text-white uppercase tracking-widest text-sm">Active Citizens</h3>
                            </div>

                            <div class="space-y-4">
                                <template x-for="(u, idx) in statistics.top_users.slice(0, 3)" :key="idx">
                                    <div class="flex items-center gap-4 p-3 rounded-3xl bg-white/5 hover:bg-white/10 transition-colors border border-white/5">
                                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center font-black text-white italic" x-text="(u.name ? u.name[0] : 'A')"></div>
                                        <div class="flex-grow">
                                            <p class="text-[10px] font-black text-white uppercase" x-text="u.name || ('User-' + (u.user_id || 'anon'))"></p>
                                            <p class="text-[9px] text-white/50 font-bold" x-text="u.total + ' Interaksi'"></p>
                                        </div>
                                        <i data-lucide="zap" class="w-4 h-4 text-amber-400 fill-amber-400"></i>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-slate-900 p-8 rounded-[50px] border border-slate-100 dark:border-slate-800 shadow-xl overflow-hidden">
                            <div class="flex items-center justify-between mb-8">
                                <div class="flex items-center gap-4">
                                    <div class="p-3 bg-amber-50 dark:bg-amber-900/20 text-amber-600 rounded-2xl">
                                        <i data-lucide="alert-octagon" class="w-6 h-6"></i>
                                    </div>
                                    <h3 class="font-black italic text-[#0A1B3D] dark:text-white uppercase text-sm">Need Help</h3>
                                </div>
                                <span class="text-[10px] font-black text-amber-600 bg-amber-50 px-3 py-1 rounded-full animate-pulse" x-text="(statistics.unknown_questions || []).length"></span>
                            </div>

                            <div class="space-y-3">
                                <template x-if="(statistics.unknown_questions || []).length === 0">
                                    <div class="text-center py-6">
                                        <i data-lucide="smile" class="w-10 h-10 text-slate-200 mx-auto mb-2"></i>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase">Semua beres!</p>
                                    </div>
                                </template>
                                <template x-for="(q, i) in (statistics.unknown_questions || []).slice(0, 3)" :key="i">
                                    <div class="p-4 rounded-2xl bg-slate-50 dark:bg-slate-800/50 border-l-4 border-amber-500 transition-all hover:translate-x-1">
                                        <p class="text-[11px] font-bold text-slate-600 dark:text-slate-300 line-clamp-1 italic" x-text="'&quot;' + q.message + '&quot;'"></p>
                                        <p class="text-[9px] mt-1 font-black text-amber-600 uppercase" x-text="q.total + ' kali diabaikan'"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Intelligence Distribution section removed per request -->
            </div>
        </template>
    </div>

    <div x-show="knowledgeModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto" x-cloak>
        <div @click="knowledgeModal = false" class="fixed inset-0 bg-[#0A1B3D]/80 backdrop-blur-xl transition-opacity"></div>
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-xl rounded-[50px] shadow-2xl overflow-hidden border border-white/20 dark:border-slate-800 animate-modal-enter my-auto">
            <div class="p-10 bg-gradient-to-r from-[#0A1B3D] to-[#2B3674] text-white flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-black uppercase italic tracking-tighter" x-text="editingId ? 'Edit FAQ' : 'Input FAQ Baru'"></h3>
                    <p class="text-white/60 text-[10px] font-medium uppercase tracking-widest">Update Data Knowledge Base</p>
                </div>
                <button @click="knowledgeModal = false" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-red-600 transition-colors">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form class="p-10 space-y-6">
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Pertanyaan (User Query)</label>
                        <input type="text" placeholder="Contoh: Dimana lokasi kantor walikota?" x-model="newKnowledge.question" class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Jawaban (Bot Response)</label>
                        <textarea rows="6" placeholder="Tulis jawaban lengkap di sini..." x-model="newKnowledge.answer" class="w-full px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white"></textarea>
                    </div>
                </div>
                <button type="button" @click="saveKnowledge()" class="w-full bg-[#0A1B3D] text-white py-6 rounded-[25px] font-black uppercase text-xs tracking-[0.2em] shadow-2xl hover:bg-red-600 transition-all" x-text="editingId ? 'Update Data FAQ' : 'Simpan Data FAQ'">
                </button>
            </form>
        </div>
    </div>

    <div class="fixed bottom-10 right-10 z-[120]">
        <template x-for="t in toasts" :key="t.id">
            <div class="px-8 py-5 rounded-[25px] bg-[#0A1B3D] shadow-2xl text-white font-black flex items-center gap-4 animate-slide-in mb-3">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500"></i><span x-text="t.message"></span>
            </div>
        </template>
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function chatbotManager() {
        return {
            activeTab: 'knowledge',
            knowledgeModal: false,
            toasts: [],
            knowledgeList: [],
            searchQuery: '',
            currentPage: 1,
            perPage: 10,
            faqCount: 0,
            newKnowledge: { question: '', answer: '' },
            editingId: null,

            init() {
                AOS.init();
                lucide.createIcons();
                this.loadKnowledge();
                
                this.$watch('activeTab', (v) => {
                    this.$nextTick(() => lucide.createIcons());
                    if (v === 'statistics') this.loadStatistics();
                });
                this.$watch('searchQuery', () => { this.currentPage = 1; });
            },

            openKnowledgeModal() {
                this.editingId = null;
                this.newKnowledge = { question: '', answer: '' };
                this.knowledgeModal = true;
                this.$nextTick(() => lucide.createIcons());
            },

            editKnowledge(item) {
                this.editingId = item.id;
                this.newKnowledge = { question: item.title, answer: item.content };
                this.knowledgeModal = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async saveKnowledge() {
                const payload = {
                    question: this.newKnowledge.question,
                    answer: this.newKnowledge.answer,
                    keywords: this.newKnowledge.question,
                    is_active: true
                };

                try {
                    const method = this.editingId ? 'PUT' : 'POST';
                    const url = this.editingId ? `/api/chatbot-knowledge/${this.editingId}` : '/api/chatbot-knowledge';
                    
                    await fetch(url, {
                        method: method,
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload)
                    });
                    
                    this.addToast(this.editingId ? 'FAQ diperbarui' : 'FAQ ditambahkan');
                    this.knowledgeModal = false;
                    this.loadKnowledge();
                } catch (e) {
                    this.addToast('Kesalahan sistem');
                }
            },

            statistics: {
                top_questions: [],
                unknown_questions: [],
                top_users: [],
                source_stats: {},
            },

            async loadStatistics() {
                try {
                    const res = await fetch('/api/chatbot-statistics');
                    if (!res.ok) return;
                    const data = await res.json();
                    this.statistics = {
                        top_questions: Array.isArray(data.top_questions) ? data.top_questions : [],
                        unknown_questions: Array.isArray(data.unknown_questions) ? data.unknown_questions : [],
                        top_users: Array.isArray(data.top_users) ? data.top_users : [],
                        source_stats: data.source_stats || {},
                    };
                    this.$nextTick(() => lucide.createIcons());
                } catch (e) {
                    console.error('Failed to load statistics', e);
                }
            },

            sourcePercent(key) {
                const map = this.statistics.source_stats || {};
                const keys = Object.keys(map);
                if (keys.length === 0) return key === 'database' ? 82 : 18;
                const sum = keys.reduce((s, k) => s + (map[k] || 0), 0) || 1;
                return Math.round(((map[key] || 0) / sum) * 100);
            },

            async deleteKnowledge(id) {
                if (!confirm('Hapus data ini dari otak AI?')) return;
                try {
                    await fetch(`/api/chatbot-knowledge/${id}`, { method: 'DELETE' });
                    this.loadKnowledge();
                    this.addToast('FAQ dihapus');
                } catch (e) {
                    this.addToast('Gagal menghapus');
                }
            },

            addToast(message) {
                const id = Date.now();
                this.toasts.push({ id, message });
                setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3000);
            },

            async loadKnowledge() {
                try {
                    const res = await fetch('/api/chatbot-knowledge');
                    const data = await res.json();
                    this.knowledgeList = Array.isArray(data) ? data.map(item => ({
                        id: item.id,
                        title: item.question,
                        content: item.answer
                    })) : [];
                    this.faqCount = this.knowledgeList.length;
                    this.$nextTick(() => lucide.createIcons());
                } catch (e) {
                    console.error(e);
                }
            }
            ,

            filteredFaqs() {
                if (!this.searchQuery) return this.knowledgeList;
                return this.knowledgeList.filter(f =>
                    (f.title || '').toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            },

            paginatedFaqs() {
                const start = (this.currentPage - 1) * this.perPage;
                return this.filteredFaqs().slice(start, start + this.perPage);
            },

            totalPages() {
                return Math.max(1, Math.ceil(this.filteredFaqs().length / this.perPage));
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    @keyframes modal-enter { from { opacity: 0; transform: scale(0.9) translateY(30px); } to { opacity: 1; transform: scale(1) translateY(0); } }
    .animate-modal-enter { animation: modal-enter 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
    @keyframes slide-in { from { opacity: 0; transform: translateX(50px); } to { opacity: 1; transform: translateX(0); } }
    .animate-slide-in { animation: slide-in 0.4s ease forwards; }

    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #DC2626; border-radius: 10px; }
    
    table { border-collapse: separate; border-spacing: 0 10px; }
</style>
@endsection