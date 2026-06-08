@extends('layouts.admin')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<div x-data="logManager()" class="min-h-screen p-4 md:p-8 space-y-6 bg-[#F4F7FE] dark:bg-[#031029] transition-colors duration-500">
    
    <div class="relative overflow-hidden rounded-[40px] shadow-2xl group">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1B3D] via-[#2B3674] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20">
                    <i data-lucide="activity" class="w-10 h-10 text-white"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tighter uppercase italic">
                        USER ACTIVITY <span class="text-red-500">LOGS</span>
                    </h1>
                    <p class="text-white/70 font-medium italic">Pantau interaksi real-time pengguna di portal Smart City.</p>
                </div>
            </div>
            
            <div class="flex gap-3">
                <button @click="refreshLogs()" class="bg-white/10 hover:bg-white/20 backdrop-blur-md text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all flex items-center gap-2 border border-white/10">
                    <i data-lucide="refresh-cw" class="w-4 h-4" :class="loading ? 'animate-spin' : ''"></i> Refresh Data
                </button>
                <button class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-xl flex items-center gap-2">
                    <i data-lucide="download" class="w-4 h-4"></i> Export Report
                </button>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 p-4 rounded-[30px] shadow-sm border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row gap-4">
        <div class="relative flex-1 group">
            <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-red-600 transition-colors"></i>
            <input type="text" x-model="searchQuery" 
                placeholder="Cari IP, User ID, atau Aktivitas..." 
                class="w-full pl-14 pr-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none focus:ring-2 focus:ring-red-600/20 dark:text-white font-medium">
        </div>
        <select class="md:w-48 px-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none font-bold dark:text-white outline-none cursor-pointer">
            <option value="">Semua Aktivitas</option>
            <option value="visit">Visit</option>
            <option value="click">Click</option>
            <option value="chat">Chat</option>
        </select>
    </div>

    <div class="bg-white dark:bg-slate-900 p-8 md:p-10 rounded-[50px] shadow-sm border border-slate-100 dark:border-slate-800" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-50 dark:bg-red-900/20 rounded-2xl text-red-600">
                    <i data-lucide="database" class="w-6 h-6"></i>
                </div>
                <div>
                    <h2 class="text-xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-widest">Activity Feed</h2>
                    <p class="text-slate-400 text-sm font-medium italic">Menampilkan riwayat interaksi terbaru.</p>
                </div>
            </div>
            <div class="text-right">
                <span class="px-4 py-2 bg-slate-100 dark:bg-slate-800 rounded-full text-[10px] font-black text-[#0A1B3D] dark:text-white uppercase tracking-tighter">
                    Live Updates <span class="ml-2 inline-block w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                </span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-separate border-spacing-y-3">
                <thead>
                    <tr class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] italic">
                        <th class="px-6 py-4">User / Guest ID</th>
                        <th class="px-6 py-4">IP Address</th>
                        <th class="px-6 py-4">Lokasi</th>
                        <th class="px-6 py-4">Halaman (URL)</th>
                        <th class="px-6 py-4 text-center">Aktivitas</th>
                        <th class="px-6 py-4">Device</th>
                        <th class="px-6 py-4">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="log in filteredLogs" :key="log.id">
                        <tr class="bg-slate-50 dark:bg-slate-800/50 rounded-3xl transition-all hover:scale-[1.01] group">
                            <td class="px-6 py-5 rounded-l-[25px] border-y border-l border-transparent">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-white dark:bg-slate-700 flex items-center justify-center text-[10px] font-black shadow-sm group-hover:bg-red-600 group-hover:text-white transition-colors">
                                        <span x-text="log.user_id.substring(0,2).toUpperCase()"></span>
                                    </div>
                                    <p class="font-bold text-[#0A1B3D] dark:text-white text-xs italic" x-text="log.user_id"></p>
                                </div>
                            </td>
                            <td class="px-6 py-5 border-y border-transparent">
                                <span class="font-mono text-[11px] text-slate-500 dark:text-slate-400" x-text="log.ip"></span>
                            </td>
                            <td class="px-6 py-5 border-y border-transparent">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-red-500"></i>
                                    <p class="text-xs font-bold text-slate-600 dark:text-slate-300 italic" x-text="log.location"></p>
                                </div>
                            </td>
                            <td class="px-6 py-5 border-y border-transparent">
                                <p class="text-blue-500 dark:text-blue-400 text-[11px] font-medium hover:underline cursor-pointer italic" x-text="log.url"></p>
                            </td>
                            <td class="px-6 py-5 border-y border-transparent text-center">
                                <span :class="{
                                    'bg-blue-100 text-blue-600': log.activity === 'visit',
                                    'bg-orange-100 text-orange-600': log.activity === 'click',
                                    'bg-emerald-100 text-emerald-600': log.activity === 'chat'
                                }" class="px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest" x-text="log.activity"></span>
                            </td>
                            <td class="px-6 py-5 border-y border-transparent">
                                <div class="flex items-center gap-2 text-slate-400 dark:text-slate-500">
                                    <i :data-lucide="log.device === 'Mobile' ? 'smartphone' : 'monitor'" class="w-4 h-4"></i>
                                    <span class="text-[10px] font-bold uppercase" x-text="log.device"></span>
                                </div>
                            </td>
                            <td class="px-6 py-5 rounded-r-[25px] border-y border-r border-transparent text-right">
                                <p class="text-[10px] font-black text-[#0A1B3D] dark:text-white italic" x-text="log.time"></p>
                                <p class="text-[8px] text-slate-400 font-medium uppercase tracking-tighter" x-text="log.date"></p>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>

        <div class="mt-10 flex justify-between items-center">
            <p class="text-[10px] font-black text-slate-400 uppercase italic">Showing 1 to 10 of 1,240 entries</p>
            <div class="flex gap-2">
                <button class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-red-600 hover:text-white transition-all"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
                <button class="w-10 h-10 rounded-xl bg-red-600 text-white font-black text-xs shadow-lg">1</button>
                <button class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center font-black text-xs text-slate-400 hover:bg-slate-100 transition-all">2</button>
                <button class="w-10 h-10 rounded-xl bg-slate-50 dark:bg-slate-800 flex items-center justify-center text-slate-400 hover:bg-red-600 hover:text-white transition-all"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function logManager() {
        return {
            searchQuery: '',
            loading: false,
            logs: [],

            get filteredLogs() {
                return this.logs.filter(l => 
                    l.user_id.toLowerCase().includes(this.searchQuery.toLowerCase()) ||
                    l.ip.includes(this.searchQuery) ||
                    l.activity.toLowerCase().includes(this.searchQuery.toLowerCase())
                );
            },

            async refreshLogs() {
                this.loading = true;
                try {
                    await this.loadLogs();
                } catch (e) {
                    console.error(e);
                } finally {
                    this.loading = false;
                }
            },

            async loadLogs() {
                try {
                    const res = await fetch('/api/user-activity');
                    if (!res.ok) throw new Error('Network response was not ok');
                    const data = await res.json();
                    this.logs = Array.isArray(data) ? data.map(item => ({
                        id: item.id,
                        user_id: item.user_id || (item.user_id === null ? 'GUEST' : 'GUEST'),
                        ip: item.ip_address || '',
                        location: item.location || 'Unknown',
                        url: item.url || '/',
                        activity: item.activity_type || '',
                        device: item.device || '',
                        time: item.created_at ? new Date(item.created_at).toLocaleTimeString('en-GB') : '',
                        date: item.created_at ? new Date(item.created_at).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).toUpperCase() : ''
                    })) : [];
                } catch (e) {
                    console.error('Failed to load logs', e);
                }
            },

            init() {
                AOS.init();
                lucide.createIcons();
                this.loadLogs();
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #DC2626; border-radius: 10px; }
    
    table { border-collapse: separate; border-spacing: 0 10px; }
</style>
@endsection