@extends('layouts.admin')

@section('content')
<div x-data="activityLogManager()" x-init="init($root)" class="space-y-8" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-8">
    
    <div class="flex flex-col md:flex-row justify-between items-center gap-6 px-4">
        <div>
            <h2 class="text-3xl font-black text-[#0A1B3D] uppercase italic tracking-tighter">
                SECURITY <span class="text-red-600">MONITORING</span>
            </h2>
            <p class="text-slate-500 text-sm font-medium italic">Log akses dan aktivitas perangkat admin secara real-time.</p>
        </div>
        <div class="bg-emerald-500/10 text-emerald-600 px-4 py-2 rounded-2xl flex items-center gap-2 border border-emerald-500/20">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
            </span>
            <span class="text-[10px] font-black uppercase tracking-widest">System Secure</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 px-4">
        <div class="bg-[#2B3674] p-8 rounded-[40px] text-white shadow-2xl relative overflow-hidden group">
            <p class="text-xs font-bold opacity-60 uppercase tracking-widest mb-1">Last Login</p>
            <h3 class="text-xl font-black italic">{{ $lastLoginTime ?? '-' }}</h3>
            <i data-lucide="shield-check" class="absolute right-[-10px] bottom-[-10px] w-24 h-24 opacity-10"></i>
        </div>
        <div class="bg-white p-8 rounded-[40px] shadow-xl border border-slate-100 relative overflow-hidden">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Current IP Address</p>
            <h3 class="text-2xl font-black text-[#0A1B3D]">{{ $currentIp ?? '-' }}</h3>
            <i data-lucide="globe" class="absolute right-[-10px] bottom-[-10px] w-24 h-24 text-slate-50"></i>
        </div>
        <div class="bg-white p-8 rounded-[40px] shadow-xl border border-slate-100 relative overflow-hidden">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Active Device</p>
            <h3 class="text-2xl font-black text-[#0A1B3D]">{{ $lastDevice ?? '-' }}</h3>
            <i data-lucide="smartphone" class="absolute right-[-10px] bottom-[-10px] w-24 h-24 text-slate-50"></i>
        </div>
    </div>

    <div class="bg-white rounded-[40px] border border-slate-100 overflow-hidden shadow-2xl mx-4">
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-10 py-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Timestamp</th>
                        <th class="px-6 py-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">IP Address</th>
                        <th class="px-6 py-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">OS & Browser</th>
                        <th class="px-10 py-8 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] text-center">Status</th>
                    </tr>
                </thead>
                    <tbody class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                        <tr class="hover:bg-slate-50/80 transition-all duration-300">
                            <td class="px-10 py-6">
                                <div class="flex flex-col">
                                    <span class="font-black text-[#0A1B3D] italic">{{ $log->created_at ? $log->created_at->format('d F Y') : '-' }}</span>
                                    <span class="text-[10px] text-slate-400 font-bold uppercase">{{ $log->created_at ? $log->created_at->format('H:i') : '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-6 font-mono text-sm font-bold text-[#0A1B3D]">{{ $log->ip_address }}</td>
                            <td class="px-6 py-6">
                                <div class="flex items-center gap-3 text-sm font-bold text-[#0A1B3D]">
                                    <i data-lucide="{{ Str::contains(strtolower($log->os ?? ''),'win') ? 'monitor' : (Str::contains(strtolower($log->os ?? ''),'android') ? 'smartphone' : 'cpu') }}" class="w-4 h-4 text-indigo-600"></i>
                                    <span>{{ ($log->os ?? '-') . ' - ' . ($log->browser ?? '-') }}</span>
                                </div>
                            </td>
                            <td class="px-10 py-6 text-center">
                                <span class="bg-emerald-500/10 text-emerald-600 px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-widest border border-emerald-500/20">SUCCESS</span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function activityLogManager(payload = {}) {
        return {
            currentIp: payload.currentIp || '-',
            lastLoginTime: payload.lastLoginTime || '-',
            lastDevice: payload.lastDevice || '-',
            logs: payload.logs || [],
            init() {
                this.$nextTick(() => { if(window.lucide) lucide.createIcons(); });
            },
            getOsIcon(os) {
                if(!os) return 'cpu';
                if(os.toLowerCase().includes('win')) return 'monitor';
                if(os.toLowerCase().includes('android')) return 'smartphone';
                return 'cpu';
            }
        }
    }
</script>
@endpush