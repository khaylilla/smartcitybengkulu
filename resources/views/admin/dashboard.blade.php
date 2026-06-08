@extends('layouts.admin')

@section('content')
<div class="min-h-screen bg-[#F8FAFC] dark:bg-[#0F172A] p-4 md:p-8 transition-colors duration-300">
    <div class="max-w-[1600px] mx-auto">
        
        {{-- Header Section --}}
        <div class="mb-10 animate-fade-in-up">
            <h2 class="text-3xl font-extrabold text-slate-800 dark:text-white tracking-tight">
                Smart <span class="text-indigo-600 dark:text-indigo-400">Dashboard</span>
            </h2>
            <p class="text-slate-500 dark:text-slate-400 mt-1 flex items-center gap-2">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                </span>
                Monitoring Smart City Bengkulu • {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>

        {{-- Date Range Filter --}}
        <div class="mb-6 animate-fade-in-up">
            <div x-data="{
                startDate: '{{ request('start_date', \Carbon\Carbon::today()->toDateString()) }}',
                endDate: '{{ request('end_date', \Carbon\Carbon::today()->toDateString()) }}',
                preset: '{{ request('start_date') && request('end_date') ? 'custom' : 'today' }}',
                setPreset(p) {
                    this.preset = p;
                    const today = new Date();
                    if (p === 'today') {
                        this.startDate = this.endDate = today.toISOString().slice(0,10);
                    } else if (p === '7d') {
                        const d = new Date();
                        this.endDate = today.toISOString().slice(0,10);
                        d.setDate(d.getDate() - 6);
                        this.startDate = d.toISOString().slice(0,10);
                    } else if (p === '30d') {
                        const d = new Date();
                        this.endDate = today.toISOString().slice(0,10);
                        d.setDate(d.getDate() - 29);
                        this.startDate = d.toISOString().slice(0,10);
                    } else if (p === 'month') {
                        const d = new Date();
                        this.endDate = today.toISOString().slice(0,10);
                        d.setDate(1);
                        this.startDate = d.toISOString().slice(0,10);
                    } else if (p === 'year') {
                        const d = new Date();
                        this.endDate = today.toISOString().slice(0,10);
                        d.setMonth(0,1);
                        this.startDate = d.toISOString().slice(0,10);
                    }
                },
                applyFilter() {
                    const params = new URLSearchParams(window.location.search);
                    params.set('start_date', this.startDate);
                    params.set('end_date', this.endDate);
                    window.location.search = params.toString();
                },
                resetFilter() {
                    const params = new URLSearchParams(window.location.search);
                    params.delete('start_date');
                    params.delete('end_date');
                    window.location.search = params.toString();
                }
            }">
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-2">
                        <button type="button" @click="setPreset('today')" :class="preset==='today'? 'bg-indigo-600 text-white':'bg-white dark:bg-slate-800 text-slate-600'" class="px-3 py-2 rounded-xl border">Hari</button>
                        <button type="button" @click="setPreset('7d')" :class="preset==='7d'? 'bg-indigo-600 text-white':'bg-white dark:bg-slate-800 text-slate-600'" class="px-3 py-2 rounded-xl border">7 Hari</button>
                        <button type="button" @click="setPreset('30d')" :class="preset==='30d'? 'bg-indigo-600 text-white':'bg-white dark:bg-slate-800 text-slate-600'" class="px-3 py-2 rounded-xl border">30 Hari</button>
                        <button type="button" @click="setPreset('month')" :class="preset==='month'? 'bg-indigo-600 text-white':'bg-white dark:bg-slate-800 text-slate-600'" class="px-3 py-2 rounded-xl border">Bulan</button>
                        <button type="button" @click="setPreset('year')" :class="preset==='year'? 'bg-indigo-600 text-white':'bg-white dark:bg-slate-800 text-slate-600'" class="px-3 py-2 rounded-xl border">Tahun</button>
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="date" x-model="startDate" class="px-3 py-2 rounded-xl border bg-white text-sm">
                        <span class="text-sm text-slate-400">s/d</span>
                        <input type="date" x-model="endDate" class="px-3 py-2 rounded-xl border bg-white text-sm">
                        <button type="button" @click="applyFilter()" class="px-4 py-2 bg-indigo-600 text-white rounded-xl">Terapkan</button>
                        <button type="button" @click="resetFilter()" class="px-3 py-2 bg-white dark:bg-slate-800 rounded-xl border">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 0: Activity Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all animate-fade-in opacity-0" style="animation-delay: 50ms">
                <div class="flex items-center gap-4">
                    <div class="p-4 rounded-2xl bg-indigo-50 dark:bg-indigo-900/20 text-indigo-600">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">User Aktif Hari Ini</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white italic">{{ number_format($activeUsersToday ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all animate-fade-in opacity-0" style="animation-delay: 150ms">
                <div class="flex items-center gap-4">
                    <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-900/20 text-emerald-600">
                        <i data-lucide="globe" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Visitor</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white italic">{{ number_format($totalVisitors ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all animate-fade-in opacity-0" style="animation-delay: 250ms">
                <div class="flex items-center gap-4">
                    <div class="p-4 rounded-2xl bg-blue-50 dark:bg-blue-900/20 text-blue-600">
                        <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Page Views</p>
                        <h3 class="text-2xl font-black text-slate-800 dark:text-white italic">{{ number_format($totalPageViews ?? 0) }}</h3>
                    </div>
                </div>
            </div>
            <div class="bg-white dark:bg-slate-800 p-6 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-lg transition-all animate-fade-in opacity-0" style="animation-delay: 350ms">
                <div class="flex items-center gap-4">
                    <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-900/20 text-rose-600">
                        <i data-lucide="flame" class="w-6 h-6"></i>
                    </div>
                    <div class="truncate">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Halaman Terpopuler</p>
                        <h3 class="text-sm font-black text-slate-800 dark:text-white italic truncate">{{ $topPage ?? '-' }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Row 1: Stats Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6 mb-8">
            @php
                $advancedStats = [
                    ['label' => 'Total Dimensi', 'value' => number_format($dimensiCount), 'icon' => 'layers', 'color' => 'indigo', 'trend' => 'Static'],
                    ['label' => 'Total Layanan', 'value' => number_format($layananCount), 'icon' => 'cpu', 'color' => 'blue', 'trend' => ''],
                    ['label' => 'Total Berita', 'value' => number_format($beritaCount), 'icon' => 'file-text', 'color' => 'emerald', 'trend' => ''],
                    ['label' => 'Total Galeri', 'value' => number_format($galeriCount), 'icon' => 'image', 'color' => 'purple', 'trend' => ''],
                    ['label' => 'Views Berita', 'value' => number_format($totalViewsBerita), 'icon' => 'eye', 'color' => 'amber', 'trend' => ''],
                    ['label' => 'Views Layanan', 'value' => number_format($totalViewsLayanan), 'icon' => 'mouse-pointer', 'color' => 'rose', 'trend' => ''],
                ];
            @endphp

            @foreach($advancedStats as $index => $s)
            <div class="group relative bg-white dark:bg-slate-800 p-5 rounded-[2rem] border border-slate-200 dark:border-slate-700 shadow-sm hover:shadow-xl hover:border-{{ $s['color'] }}-500/50 transition-all duration-500 animate-fade-in opacity-0" style="animation-delay: {{ ($index * 100) + 400 }}ms">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-3 rounded-2xl bg-{{ $s['color'] }}-50 dark:bg-{{ $s['color'] }}-900/20 text-{{ $s['color'] }}-600 dark:text-{{ $s['color'] }}-400 group-hover:scale-110 transition-transform duration-500">
                        <i data-lucide="{{ $s['icon'] }}" class="w-5 h-5"></i>
                    </div>
                    <span class="text-[9px] font-bold px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-600 dark:text-slate-300 uppercase tracking-wider">
                        {{ $s['trend'] }}
                    </span>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-800 dark:text-white tracking-tight">{{ $s['value'] }}</h3>
                    <p class="text-xs font-medium text-slate-500 dark:text-slate-400 truncate">{{ $s['label'] }}</p>
                </div>
                <div class="absolute bottom-0 left-0 w-full h-1 bg-{{ $s['color'] }}-500 rounded-b-full scale-x-0 group-hover:scale-x-100 transition-transform duration-500"></div>
            </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Main Charts Area (8 Columns) --}}
            <div class="lg:col-span-8 space-y-8">
                
                {{-- Views Analysis (Line Chart) --}}
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 dark:text-white">Analisis Traffic Views</h3>
                            <p class="text-sm text-slate-500">Perbandingan views berita dan layanan</p>
                        </div>
                        <div class="flex gap-4">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-indigo-500"></span>
                                <span class="text-xs font-bold text-slate-500">Berita</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 rounded-full bg-rose-500"></span>
                                <span class="text-xs font-bold text-slate-500">Layanan</span>
                            </div>
                        </div>
                    </div>
                    <div id="viewsAnalysisChart" class="min-h-[350px]"></div>
                </div>

                {{-- Row: Hourly & Daily Activity Charts --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Aktivitas per Jam</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase italic">Peak Time Analysis</p>
                        </div>
                        <div id="hourlyActivityChart"></div>
                    </div>
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <div class="mb-6">
                            <h3 class="text-lg font-bold text-slate-800 dark:text-white">Aktivitas per Hari</h3>
                            <p class="text-[10px] text-slate-400 font-bold uppercase italic">Last 7 Days Trend</p>
                        </div>
                        <div id="dailyActivityChart"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    {{-- Layanan Per Dimensi (Bar) --}}
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                        <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-6">Layanan per Dimensi</h3>
                        <div id="dimensiBarChart"></div>
                    </div>

                    {{-- Activity Log --}}
                    <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden relative group/log">
                        <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl group-hover/log:bg-indigo-500/10 transition-all duration-700"></div>
                        
                        <div class="flex items-center justify-between mb-8 relative z-10">
                            <div>
                                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Log Aktivitas</h3>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-0.5">Sesi Login Terakhir</p>
                            </div>
                            <div class="p-2 bg-slate-50 dark:bg-slate-700/50 rounded-xl text-indigo-500">
                                <i data-lucide="history" class="w-5 h-5"></i>
                            </div>
                        </div>

                        <div class="relative z-10 space-y-8">
                            @if($recentLog)
                                <div class="absolute left-[19px] top-2 bottom-2 w-0.5 bg-slate-100 dark:bg-slate-700"></div>

                                <div class="relative flex gap-6 group/item transition-all duration-300">
                                    <div class="relative z-10 w-10 h-10 shrink-0 rounded-2xl bg-white dark:bg-slate-800 border-2 border-emerald-500 flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover/item:scale-110 transition-transform">
                                        <i data-lucide="shield-check" class="w-5 h-5 text-emerald-500"></i>
                                    </div>

                                    <div class="flex-1 bg-slate-50/50 dark:bg-slate-700/30 rounded-3xl p-5 border border-transparent group-hover/item:border-emerald-500/20 group-hover/item:bg-white dark:group-hover/item:bg-slate-700/50 transition-all duration-300">
                                        <div class="flex justify-between items-start mb-2">
                                            <span class="bg-emerald-500/10 text-emerald-600 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border border-emerald-500/20">Login Success</span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">{{ $recentLog->created_at ? $recentLog->created_at->diffForHumans() : '-' }}</span>
                                        </div>
                                        
                                        <div class="flex flex-col gap-1">
                                            <h4 class="text-sm font-black text-slate-700 dark:text-slate-200 tracking-tight">
                                                Akses via {{ $recentLog->ip_address ?? '-' }}
                                            </h4>
                                            
                                            <div class="flex flex-wrap items-center gap-3 mt-2">
                                                <div class="flex items-center gap-1.5 py-1 px-2.5 bg-indigo-50 dark:bg-indigo-500/10 rounded-lg">
                                                    @php $isWin = Str::contains(strtolower($recentLog->os ?? ''),'win'); @endphp
                                                    <i data-lucide="{{ $isWin ? 'monitor' : 'smartphone' }}" class="w-3 h-3 text-indigo-600 dark:text-indigo-400"></i>
                                                    <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400">{{ $recentLog->os ?? 'Unknown' }}</span>
                                                </div>
                                                <div class="flex items-center gap-1.5 py-1 px-2.5 bg-amber-50 dark:bg-amber-500/10 rounded-lg">
                                                    <i data-lucide="chrome" class="w-3 h-3 text-amber-600 dark:text-amber-400"></i>
                                                    <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400">{{ $recentLog->browser ?? 'Browser' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center py-10">
                                    <i data-lucide="database-zap" class="w-8 h-8 text-slate-300 mb-4"></i>
                                    <p class="text-sm font-bold text-slate-400 italic">Belum ada log terekam</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Side Panel (4 Columns) --}}
            <div class="lg:col-span-4 space-y-8">
                <div class="bg-indigo-600 dark:bg-indigo-500 rounded-[2.5rem] p-8 text-white shadow-xl shadow-indigo-500/20 relative overflow-hidden group">
                    <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:bg-white/20 transition-all duration-700"></div>
                    <h3 class="text-xl font-bold mb-6 flex items-center gap-2 relative z-10">
                        <i data-lucide="award" class="w-6 h-6"></i> Layanan Populer
                    </h3>
                    <div class="space-y-4 relative z-10">
                        @foreach($popularLayanan as $pl)
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 hover:bg-white/20 transition-all">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                                    <i data-lucide="layers" class="w-5 h-5"></i>
                                </div>
                                <span class="text-sm font-bold truncate max-w-[120px]">{{ $pl->nama }}</span>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-black">{{ number_format($pl->views ?? 0) }}</p>
                                <p class="text-[10px] font-bold uppercase opacity-60">Hits</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] p-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                    <h3 class="text-xl font-bold text-slate-800 dark:text-white mb-6">Berita Trending</h3>
                    <div class="space-y-5">
                        @foreach($trendingBerita as $idx => $item)
                        <div class="flex gap-4 group cursor-pointer">
                            <span class="text-2xl font-black text-slate-200 dark:text-slate-700 group-hover:text-indigo-500 transition-colors">0{{ $idx+1 }}</span>
                            <div class="border-b border-slate-100 dark:border-slate-700 pb-3 flex-1">
                                <h4 class="text-sm font-bold text-slate-700 dark:text-slate-200 group-hover:text-indigo-600 transition-colors line-clamp-1">{{ $item->title }}</h4>
                                <div class="flex items-center gap-3 mt-1 text-[11px] text-slate-400">
                                    <span class="flex items-center gap-1"><i data-lucide="eye" class="w-3 h-3"></i> {{ number_format($item->views ?? 0) }}</span>
                                    <span class="flex items-center gap-1"><i data-lucide="calendar" class="w-3 h-3"></i> {{ $item->created_at ? $item->created_at->diffForHumans() : '' }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Traffic Views Analysis
        const viewsBerita = @json($viewsBeritaChart->pluck('total'));
        const viewsLayanan = @json($viewsLayananChart->pluck('total'));
        const categories = @json($viewsBeritaChart->pluck('date'));

        const viewsOptions = {
            series: [
                { name: 'Views Berita', data: viewsBerita },
                { name: 'Views Layanan', data: viewsLayanan }
            ],
            chart: { height: 350, type: 'area', toolbar: { show: false }, zoom: { enabled: false }, fontFamily: 'Inter, sans-serif' },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 4 },
            colors: ['#6366f1', '#f43f5e'],
            fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0, stops: [0, 90, 100] } },
            xaxis: { categories: categories, axisBorder: { show: false } },
            grid: { borderColor: '#e2e8f0', strokeDashArray: 4 },
            legend: { show: false }
        };
        new ApexCharts(document.querySelector("#viewsAnalysisChart"), viewsOptions).render();

        // Hourly Activity
        const hourlyOptions = {
            series: [{ name: 'Aktivitas', data: @json($hourlyActivity) }],
            chart: { height: 250, type: 'line', toolbar: { show: false }, zoom: { enabled: false } },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#6366f1'],
            xaxis: { categories: ['00','01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20','21','22','23'] },
            markers: { size: 0 }
        };
        new ApexCharts(document.querySelector("#hourlyActivityChart"), hourlyOptions).render();

        // Daily Activity
        const dailyOptions = {
            series: [{ name: 'Aktivitas', data: @json($dailyActivity) }],
            chart: { height: 250, type: 'bar', toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 5, columnWidth: '50%' } },
            colors: ['#10b981'],
            xaxis: { categories: @json($dailyLabels) }
        };
        new ApexCharts(document.querySelector("#dailyActivityChart"), dailyOptions).render();

        // Layanan Per Dimensi
        const dimensiOptions = {
            series: [{ data: @json($layananPerDimensi->pluck('layanans_count')) }],
            chart: { type: 'bar', height: 250, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 10, columnWidth: '40%', distributed: true } },
            colors: ['#6366f1', '#3b82f6', '#10b981', '#f59e0b', '#f43f5e', '#8b5cf6'],
            dataLabels: { enabled: false },
            legend: { show: false },
            xaxis: { categories: @json($layananPerDimensi->pluck('nama')), axisBorder: { show: false } }
        };
        new ApexCharts(document.querySelector("#dimensiBarChart"), dimensiOptions).render();

        lucide.createIcons();
    });
</script>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    .animate-fade-in { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>
@endpush
@endsection