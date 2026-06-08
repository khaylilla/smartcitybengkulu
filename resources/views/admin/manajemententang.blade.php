@extends('layouts.admin')

@section('content')
<style>
    [x-cloak] { display: none !important; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 10px; }
    .hover-lift { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
    .hover-lift:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1); }
    .banner-gradient { background: linear-gradient(135deg, #2D3178 0%, #211649 35%, #D31D33 100%); }
    .input-locked { pointer-events: none; user-select: none; opacity: 0.8; border: none !important; }
</style>

<div x-data="setupAdmin()" x-init="init()">
    <div class="fixed top-5 right-5 z-[100] space-y-3">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.show" x-transition 
                 class="flex items-center gap-3 px-6 py-4 rounded-2xl shadow-2xl bg-slate-900 text-white font-bold border border-white/10">
                <i :data-lucide="toast.type === 'success' ? 'check-circle' : 'alert-circle'" 
                   :class="toast.type === 'success' ? 'text-emerald-400' : 'text-rose-400'" class="w-5 h-5"></i>
                <span x-text="toast.message"></span>
            </div>
        </template>
    </div>

    <div class="banner-gradient rounded-[2rem] p-10 text-white shadow-2xl relative overflow-hidden flex items-center gap-8 mb-8">
        <div class="absolute right-[-5%] top-[-10%] opacity-10 rotate-12">
            <i data-lucide="sparkles" class="w-64 h-64"></i>
        </div>
        <div class="w-20 h-20 bg-white/20 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/30 shadow-2xl">
            <i data-lucide="layout-template" class="w-10 h-10 text-white"></i>
        </div>
        <div class="relative z-10">
            <h1 class="text-4xl font-black tracking-tight flex items-center gap-3">
                Manajemen Tentang
                <i data-lucide="sparkles" class="w-6 h-6 text-yellow-300"></i>
            </h1>
            <p class="text-white/70 mt-2 text-lg font-medium">Kelola Profil, Visi, Misi, dan Program Unggulan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
        <template x-for="tab in tabs" :key="tab.id">
            <button @click="activeTab = tab.id" 
                    :class="activeTab === tab.id ? 'bg-white border-[#2D3178] shadow-2xl scale-[1.02] ring-4 ring-blue-500/5' : 'bg-white/60 border-transparent hover:border-slate-200'"
                    class="p-8 cursor-pointer transition-all duration-500 border-2 rounded-[2rem] flex items-center justify-between text-left outline-none group">
                <div class="flex items-center gap-6">
                    <div :class="activeTab === tab.id ? 'bg-[#2D3178] text-white shadow-lg' : 'bg-slate-100 text-slate-400'" 
                         class="p-5 rounded-2xl transition-all duration-500 group-hover:rotate-6">
                        <i :data-lucide="tab.icon" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <span class="block font-black text-[#2D3178] text-2xl tracking-tighter" x-text="tab.label"></span>
                        <span class="text-xs text-slate-400 font-bold uppercase tracking-widest" x-text="tab.desc"></span>
                    </div>
                </div>
            </button>
        </template>
    </div>

    <div class="space-y-10 mb-10">
        <div x-show="activeTab === 'deskripsi'" x-transition x-cloak class="space-y-10">
            <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                <div class="p-8 border-b bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-10 bg-[#D31D33] rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Deskripsi Smart City</h2>
                    </div>
                    <button @click="sectionEdit === 'deskripsi' ? saveToDatabase() : toggleEdit('deskripsi')" 
                            :class="sectionEdit === 'deskripsi' ? 'bg-emerald-500' : 'bg-[#2D3178]'"
                            class="text-white px-8 py-3 rounded-2xl font-black transition-all shadow-lg flex items-center gap-2">
                        <i :data-lucide="sectionEdit === 'deskripsi' ? 'check' : 'edit-3'" class="w-5 h-5"></i>
                        <span x-text="sectionEdit === 'deskripsi' ? 'Simpan' : 'Edit Deskripsi'"></span>
                    </button>
                </div>
                <div class="p-10">
                    <template x-if="sectionEdit === 'deskripsi'">
                        <textarea x-model="data.deskripsi" class="w-full min-h-[250px] p-8 border-2 border-indigo-100 rounded-[2.5rem] focus:border-indigo-500 outline-none text-slate-700 bg-slate-50/30 text-xl leading-relaxed font-medium transition-all"></textarea>
                    </template>
                    <template x-if="sectionEdit !== 'deskripsi'">
                        <div class="p-10 border border-slate-100 rounded-[2.5rem] bg-slate-50/30 relative">
                            <i data-lucide="quote" class="absolute top-6 left-6 w-12 h-12 text-[#2D3178] opacity-5"></i>
                            <p class="text-2xl text-slate-600 leading-relaxed italic" x-text="data.deskripsi"></p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                <div class="p-8 border-b bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-10 bg-[#2D3178] rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Nilai-Nilai Utama</h2>
                    </div>
                    <button @click="addNilai()" class="bg-[#2D3178] text-white px-6 py-2 rounded-xl font-black hover:bg-slate-800 transition-all shadow-lg flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Nilai
                    </button>
                </div>
                <div class="p-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <template x-for="(nilai, index) in data.nilai_utama" :key="nilai.id || index">
                            <div class="flex gap-6 items-start p-8 rounded-[2.5rem] border border-slate-50 bg-slate-50/30 group hover-lift relative transition-all"
                                 x-data="{ isEditing: false }">
                                <div class="w-16 h-16 bg-white shadow-xl rounded-3xl flex items-center justify-center font-black text-[#2D3178] text-xl flex-shrink-0">
                                    <i data-lucide="award" class="w-8 h-8"></i>
                                </div>
                                <div class="flex-1 space-y-3">
                                    <input type="text" x-model="nilai.judul" 
                                           :class="!isEditing ? 'input-locked' : 'border-b border-indigo-500'"
                                           class="w-full bg-transparent p-0 text-2xl font-black text-slate-800 outline-none focus:ring-0 transition-all" 
                                           placeholder="Judul Nilai Utama...">
                                    <textarea x-model="nilai.deskripsi" 
                                              :class="!isEditing ? 'input-locked' : 'border-indigo-500'"
                                              class="w-full bg-transparent p-0 text-lg font-medium text-slate-500 outline-none focus:ring-0 resize-none transition-all" 
                                              rows="2" placeholder="Deskripsi nilai..."></textarea>
                                </div>
                                <div class="absolute top-4 right-4 flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                    <button @click="isEditing = !isEditing; if(!isEditing) saveToDatabase()" 
                                            :class="isEditing ? 'text-emerald-500 bg-emerald-50' : 'text-slate-400 bg-white'"
                                            class="p-3 rounded-xl shadow-sm hover:scale-110 transition-all">
                                        <i :data-lucide="isEditing ? 'check' : 'pencil'" class="w-4 h-4"></i>
                                    </button>
                                    <button @click="removeNilai(nilai, index)" class="bg-white text-rose-500 p-3 rounded-xl shadow-sm hover:scale-110 transition-all">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'visimisi'" x-transition x-cloak class="space-y-10">
            <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                <div class="p-8 border-b bg-slate-50/50 flex justify-between items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-10 bg-[#D31D33] rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Visi & Misi Strategis</h2>
                    </div>
                    <button @click="sectionEdit === 'visi' ? saveToDatabase() : toggleEdit('visi')" 
                            :class="sectionEdit === 'visi' ? 'bg-emerald-500' : 'bg-[#2D3178]'"
                            class="text-white px-8 py-3 rounded-2xl font-black transition-all shadow-lg flex items-center gap-2">
                        <i :data-lucide="sectionEdit === 'visi' ? 'check' : 'edit-3'" class="w-5 h-5"></i>
                        <span x-text="sectionEdit === 'visi' ? 'Simpan' : 'Edit Visi'"></span>
                    </button>
                </div>
                <div class="p-10 space-y-12">
                    <div class="bg-slate-900 rounded-[3rem] p-12 text-white relative overflow-hidden shadow-2xl">
                        <div class="absolute -right-10 -top-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-[80px]"></div>
                        <div class="flex items-center gap-4 text-indigo-300 font-black text-xs mb-6 uppercase tracking-widest">
                            <i data-lucide="sparkles" class="w-4 h-4 text-yellow-400"></i> Visi Utama
                        </div>
                        <template x-if="sectionEdit === 'visi'">
                            <textarea x-model="data.visi" class="w-full bg-transparent border-b-2 border-white/20 text-3xl font-black outline-none focus:border-indigo-400 py-4"></textarea>
                        </template>
                        <template x-if="sectionEdit !== 'visi'">
                            <h3 class="text-4xl lg:text-5xl font-black italic tracking-tighter leading-tight" x-text="'&quot;' + data.visi + '&quot;'"></h3>
                        </template>
                    </div>

                    <div class="space-y-8">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-6 px-4">
                            <h3 class="text-3xl font-black text-[#2D3178]">Misi Strategis</h3>
                            <button @click="addMisi()" class="bg-[#2D3178] text-white px-6 py-2 rounded-xl font-black hover:bg-slate-800 transition-all">+ Tambah</button>
                        </div>
                        <div class="grid gap-6">
                            <template x-for="(misi, index) in data.misi" :key="misi.id || index">
                                <div class="flex gap-6 items-center p-6 rounded-[2rem] border border-slate-50 bg-slate-50/30 group hover-lift relative transition-all"
                                     x-data="{ isEditing: false }">
                                    <div class="w-14 h-14 bg-white shadow-xl rounded-2xl flex items-center justify-center font-black text-[#D31D33] text-xl" x-text="index + 1"></div>
                                    <input type="text" x-model="misi.isi" 
                                           :class="!isEditing ? 'input-locked' : 'border-b border-indigo-500'"
                                           class="flex-1 bg-transparent p-0 text-xl font-bold text-slate-700 outline-none focus:ring-0 transition-all">
                                    <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                        <button @click="isEditing = !isEditing; if(!isEditing) saveToDatabase()" class="text-slate-400 p-2 hover:bg-white rounded-lg transition-all">
                                            <i :data-lucide="isEditing ? 'check' : 'pencil'" class="w-5 h-5"></i>
                                        </button>
                                        <button @click="removeMisi(misi, index)" class="text-rose-500 p-2 hover:bg-rose-50 rounded-lg transition-all">
                                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="activeTab === 'programs'" x-transition x-cloak class="space-y-10">
            <div class="bg-white rounded-[3rem] shadow-xl border border-slate-100 overflow-hidden">
                <div class="p-8 border-b bg-slate-50/50 flex justify-between items-center text-slate-800">
                    <div class="flex items-center gap-4">
                        <div class="w-2 h-10 bg-[#D31D33] rounded-full"></div>
                        <h2 class="text-2xl font-black tracking-tight">Program Unggulan</h2>
                    </div>
                </div>
                <div class="p-10 space-y-16">
                    <template x-for="kat in ['baru', 'lanjutan']" :key="kat">
                        <div class="space-y-8">
                            <div class="flex justify-between items-center border-b border-slate-100 pb-6 px-4 text-slate-800">
                                <div class="flex items-center gap-4">
                                    <div :class="kat === 'baru' ? 'bg-orange-500' : 'bg-emerald-500'" class="w-4 h-4 rounded-full shadow-lg"></div>
                                    <h3 class="text-3xl font-black capitalize tracking-tighter" x-text="'Program ' + kat"></h3>
                                </div>
                                <button @click="addProgram(kat)" 
                                        :class="kat === 'baru' ? 'bg-orange-500 hover:bg-orange-600' : 'bg-emerald-500 hover:bg-emerald-600'"
                                        class="text-white px-6 py-2 rounded-xl font-black transition-all shadow-lg">+ Tambah</button>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <template x-for="(prog, index) in data.programs.filter(p => p.kategori === kat)" :key="prog.id || index">
                                    <div class="flex gap-6 items-center p-6 rounded-[2rem] border border-slate-50 bg-slate-50/30 group hover-lift relative transition-all text-slate-800"
                                         x-data="{ isEditing: false }">
                                        <div :class="kat === 'baru' ? 'text-orange-600' : 'text-emerald-600'" 
                                             class="w-14 h-14 bg-white shadow-xl rounded-2xl flex items-center justify-center font-black flex-shrink-0">
                                            <i :data-lucide="kat === 'baru' ? 'sparkles' : 'trending-up'" class="w-6 h-6"></i>
                                        </div>
                                        <input type="text" x-model="prog.nama" 
                                               :class="!isEditing ? 'input-locked' : 'border-b border-indigo-500'"
                                               class="flex-1 bg-transparent p-0 text-xl font-bold outline-none focus:ring-0 transition-all" placeholder="Nama program...">
                                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                            <button @click="isEditing = !isEditing; if(!isEditing) saveToDatabase()" class="text-slate-400 p-2 hover:bg-white rounded-lg transition-all">
                                                <i :data-lucide="isEditing ? 'check' : 'pencil'" class="w-5 h-5"></i>
                                            </button>
                                            <button @click="removeProgram(prog, index)" class="text-rose-500 p-2 hover:bg-rose-50 rounded-lg transition-all">
                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $manajementData = [
        'deskripsi' => $tentang->deskripsi ?? '',
        'visi' => $tentang->visi ?? '',
        'nilai_utama' => $tentang->nilaiUtamas ? $tentang->nilaiUtamas->toArray() : [],
        'misi' => $tentang->misis ? $tentang->misis->toArray() : [],
        'programs' => $tentang->programs ? $tentang->programs->toArray() : []
    ];
@endphp

<script>
function setupAdmin() {
    return {
        activeTab: 'deskripsi',
        sectionEdit: null,
        toasts: [],
        tabs: [
            { id: 'deskripsi', label: 'Profil Kota', desc: 'Profil & Nilai', icon: 'file-text' },
            { id: 'visimisi', label: 'Visi & Misi', desc: 'Target Strategis', icon: 'target' },
            { id: 'programs', label: 'Program Unggulan', desc: 'Inovasi Per Poin', icon: 'rocket' }
        ],
        data: @json($manajementData),

        init() {
            this.reInitIcons();
            this.$watch('activeTab', () => this.reInitIcons());
        },

        reInitIcons() {
            this.$nextTick(() => { if(typeof lucide !== 'undefined') lucide.createIcons(); });
        },

        toggleEdit(section) {
            this.sectionEdit = (this.sectionEdit === section) ? null : section;
            this.reInitIcons();
        },

        async saveToDatabase() {
            try {
                const res = await fetch('/admin/tentang/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.data)
                });
                const result = await res.json();
                if (result.success) {
                    this.addToast('🔥 Data tersimpan ke database!');
                    this.sectionEdit = null;
                } else {
                    this.addToast('Gagal menyimpan: ' + (result.message || 'Error'), 'error');
                }
            } catch (e) {
                this.addToast('Kesalahan jaringan', 'error');
            }
        },

        addToast(message, type = 'success') {
            const id = Date.now();
            this.toasts.push({ id, message, type, show: true });
            setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 3000);
        },

        addNilai() {
            this.data.nilai_utama.push({ id: null, judul: '', deskripsi: '' });
            this.reInitIcons();
        },

        async removeNilai(item, index) {
            if(!confirm('Hapus nilai ini?')) return;
            if(item.id) {
                const res = await fetch('/admin/tentang/nilai/' + item.id, { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } 
                });
                const result = await res.json();
                if(!result.success) return this.addToast('Gagal hapus', 'error');
            }
            this.data.nilai_utama.splice(index, 1);
            this.addToast('Nilai dihapus');
        },

        addMisi() {
            this.data.misi.push({ id: null, isi: '' });
            this.reInitIcons();
        },

        async removeMisi(item, index) {
            if(!confirm('Hapus misi ini?')) return;
            if(item.id) {
                const res = await fetch('/admin/tentang/misi/' + item.id, { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } 
                });
                const result = await res.json();
                if(!result.success) return this.addToast('Gagal hapus', 'error');
            }
            this.data.misi.splice(index, 1);
            this.addToast('Misi dihapus');
        },

        addProgram(kategori) {
            this.data.programs.push({ id: null, nama: '', kategori: kategori });
            this.reInitIcons();
        },

        async removeProgram(item, index) {
            if(!confirm('Hapus program ini?')) return;
            if(item.id) {
                const res = await fetch('/admin/tentang/program/' + item.id, { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') } 
                });
                const result = await res.json();
                if(!result.success) return this.addToast('Gagal hapus', 'error');
            }
            // Karena program difilter berdasarkan kategori di UI, hapus global
            this.data.programs = this.data.programs.filter(p => p !== item);
            this.addToast('Program dihapus');
        }
    }
}
</script>
@endsection