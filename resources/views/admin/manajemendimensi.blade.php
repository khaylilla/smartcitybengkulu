@extends('layouts.admin') {{-- Pastikan nama layout sesuai dengan aplikasi kamu --}}

@section('content')
<div x-data="dimensiManager()" class="min-h-screen p-4 md:p-8 space-y-8 bg-[#F4F7FE] dark:bg-[#0b1437]">
    
    <div class="relative overflow-hidden rounded-3xl shadow-2xl transition-all duration-300">
        <div class="absolute inset-0 bg-gradient-to-br from-[#2B3674] via-[#3a4796] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 animate-pulse">
                    <i data-lucide="layers" class="w-8 h-8 text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-1 flex items-center gap-3">
                        Dimensi Smart City
                        <i data-lucide="sparkles" class="w-6 h-6 text-yellow-300"></i>
                    </h1>
                    <p class="text-white/80 font-medium">Manajemen Kategori Utama Layanan Smart City Bengkulu</p>
                </div>
            </div>
            
            <button @click="openCreateModal()" 
                class="group bg-white/20 hover:bg-white/30 backdrop-blur-xl text-white px-8 py-4 rounded-2xl border border-white/40 flex items-center transition-all transform hover:scale-105 active:scale-95 shadow-lg">
                <i data-lucide="plus" class="w-5 h-5 mr-2 transition-transform group-hover:rotate-90"></i>
                Tambah Dimensi
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <template x-for="stat in stats" :key="stat.label">
            <div class="bg-white dark:bg-[#111c44] p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 hover:shadow-xl transition-all group overflow-hidden relative">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                <div class="relative flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1" x-text="stat.label"></p>
                        <p class="text-3xl font-bold text-[#2B3674] dark:text-white" x-text="stat.value"></p>
                    </div>
                    <div :class="`w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg ${stat.color} transform group-hover:rotate-12 transition-transform`">
                        <i :data-lucide="stat.icon" class="w-7 h-7"></i>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="bg-white/80 dark:bg-[#111c44]/80 backdrop-blur-md p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col lg:flex-row gap-4">
        <div class="relative flex-1 group">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-[#2B3674] transition-colors"></i>
            <input type="text" x-model="search" placeholder="Cari berdasarkan nama atau deskripsi..." 
                class="w-full pl-12 pr-4 py-3 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:ring-2 focus:ring-[#2B3674] focus:border-transparent transition-all outline-none">
        </div>
        <div class="flex gap-4">
            <select x-model="filterStatus" class="w-full md:w-48 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:ring-[#2B3674] transition-all">
                <option value="all">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>
            <select x-model="sortBy" class="w-full md:w-48 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:ring-[#2B3674] transition-all">
                <option value="urutan">Urutkan: Default</option>
                <option value="nama">Urutkan: Nama A-Z</option>
                <option value="layanan">Urutkan: Terpopuler</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <template x-for="(item, index) in filteredDimensi" :key="item.id">
            <div class="group relative bg-white dark:bg-[#111c44] rounded-[2.5rem] border-2 border-transparent hover:border-[#2B3674] dark:hover:border-blue-500 shadow-xl transition-all duration-300 p-8 overflow-hidden hover:-translate-y-2">
                <div class="absolute inset-0 bg-gradient-to-br from-[#2B3674]/5 to-[#DC2626]/5 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="relative">
                    <div class="flex items-start justify-between mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-[#2B3674] to-[#DC2626] rounded-2xl flex items-center justify-center shadow-2xl transform group-hover:scale-110 transition-transform text-white">
                            <i :data-lucide="item.ikon" class="w-8 h-8"></i>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <span :class="item.status === 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400'" 
                                class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                                <div x-show="item.status === 'aktif'" class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <span x-text="item.status"></span>
                            </span>
                            <span class="text-xs font-semibold text-gray-400 bg-gray-50 dark:bg-gray-800 px-3 py-1 rounded-lg" x-text="`Urutan #${item.urutan}`"></span>
                        </div>
                    </div>
                    
                    <h3 class="text-2xl font-bold text-[#2B3674] dark:text-white mb-3 group-hover:text-[#DC2626] transition-colors" x-text="item.nama"></h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed line-clamp-3 mb-6" x-text="item.deskripsi"></p>
                    
                    <div class="flex items-center gap-4 mb-8 p-4 bg-[#F7FAFC] dark:bg-[#0b1437] rounded-2xl border border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-2">
                            <i data-lucide="network" class="w-4 h-4 text-[#2B3674] dark:text-blue-400"></i>
                            <span class="text-sm font-bold text-[#2B3674] dark:text-white" x-text="`${item.jumlahLayanan} Layanan`"></span>
                        </div>
                        <div class="h-4 w-px bg-gray-300 dark:bg-gray-700"></div>
                        <span class="text-[10px] text-gray-400 font-medium uppercase tracking-tighter" x-text="`ID: ${item.id}`"></span>
                    </div>

                    <div class="flex gap-3">
                        <button @click="editDimensi(item)" class="flex-1 bg-gradient-to-r from-[#2B3674] to-[#1e2555] text-white py-3 rounded-xl font-bold hover:shadow-lg transition-all active:scale-95 flex items-center justify-center gap-2">
                            <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                        </button>
                        <button @click="confirmDelete(item)" class="px-4 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all active:scale-95 flex items-center justify-center shadow-sm">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div x-show="filteredDimensi.length === 0" class="py-20 text-center">
        <div class="w-32 h-32 bg-gray-100 dark:bg-[#111c44] rounded-full flex items-center justify-center mx-auto mb-6">
            <i data-lucide="search-x" class="w-16 h-16 text-gray-400"></i>
        </div>
        <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Tidak Ada Data Ditemukan</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-2">Coba kata kunci pencarian yang lain.</p>
    </div>

    <div x-show="modalOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen p-4">
            <div @click="modalOpen = false" class="fixed inset-0 bg-[#0b1437]/60 backdrop-blur-sm transition-opacity"></div>
            
            <div class="relative bg-white dark:bg-[#111c44] w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all border border-white/20">
                <div class="p-8 border-b dark:border-gray-800 flex justify-between items-center bg-gray-50 dark:bg-[#0b1437]">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-gradient-to-br from-[#2B3674] to-[#DC2626] rounded-xl flex items-center justify-center shadow-lg">
                            <i :data-lucide="editMode ? 'edit' : 'plus'" class="w-6 h-6 text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold dark:text-white" x-text="editMode ? 'Edit Dimensi Smart City' : 'Tambah Dimensi Baru'"></h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Pastikan data yang diinput sudah benar</p>
                        </div>
                    </div>
                    <button @click="modalOpen = false" class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-red-50 hover:text-red-500 transition-all">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                
                <form action="{{ route('admin.dimensi.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
                    @csrf
                    <input type="hidden" name="id" x-model="formData.id">
                    
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1">Nama Dimensi <span class="text-red-500">*</span></label>
                        <input type="text" name="nama" x-model="formData.nama" required
                            class="w-full px-5 py-4 rounded-2xl border-gray-200 dark:bg-[#0b1437] dark:border-gray-700 dark:text-white focus:ring-2 focus:ring-[#2B3674] transition-all outline-none" placeholder="Contoh: Smart Governance">
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1">Gambar (URL atau Upload)</label>
                        <div class="flex gap-3 items-center">
                            <input type="text" name="gambar_url" x-model="formData.gambar_url" placeholder="https://... atau kosong" 
                                class="flex-1 px-4 py-3 rounded-2xl border-gray-200 dark:bg-[#0b1437] dark:border-gray-700 dark:text-white focus:ring-2 focus:ring-[#2B3674] transition-all outline-none">
                            <label class="w-48 text-sm bg-white dark:bg-[#0b1437] border border-gray-200 dark:border-gray-700 rounded-2xl px-4 py-3 text-center cursor-pointer">
                                <input type="file" name="gambar_file" accept="image/*" class="hidden" @change="onFileChange($event)">
                                Pilih File
                            </label>
                        </div>

                        <div x-show="formData.gambarPreview || formData.gambar" class="mt-3">
                            <img :src="formData.gambarPreview ? formData.gambarPreview : formData.gambar" alt="preview" class="w-32 h-20 object-cover rounded-lg border">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1">Deskripsi Dimensi <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" x-model="formData.deskripsi" rows="4" required
                            class="w-full px-5 py-4 rounded-2xl border-gray-200 dark:bg-[#0b1437] dark:border-gray-700 dark:text-white focus:ring-2 focus:ring-[#2B3674] transition-all outline-none resize-none" placeholder="Jelaskan fokus dimensi ini..."></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1">Urutan Tampilan</label>
                            <input type="number" name="urutan" x-model="formData.urutan" 
                                class="w-full px-5 py-4 rounded-2xl border-gray-200 dark:bg-[#0b1437] dark:border-gray-700 dark:text-white focus:ring-2 focus:ring-[#2B3674] transition-all outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1">Status</label>
                            <select name="status" x-model="formData.status" 
                                class="w-full px-5 py-4 rounded-2xl border-gray-200 dark:bg-[#0b1437] dark:border-gray-700 dark:text-white focus:ring-2 focus:ring-[#2B3674] transition-all outline-none">
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-4 flex gap-4">
                        <button type="button" @click="modalOpen = false" class="flex-1 px-8 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 font-bold dark:text-white hover:bg-gray-50 transition-all">Batal</button>
                        <button type="submit" class="flex-[2] bg-gradient-to-r from-[#2B3674] to-[#DC2626] text-white px-8 py-4 rounded-2xl font-bold shadow-xl hover:shadow-2xl transition-all transform active:scale-95">
                            Simpan Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

@push('scripts')
@php
    $dimensiJson = $dimensi->map(function($d){
        return [
            'id' => $d->id,
            'nama' => $d->nama,
            'deskripsi' => $d->deskripsi,
            'ikon' => $d->ikon,
            'status' => $d->status,
            'urutan' => $d->urutan,
            'gambar' => $d->gambar ?? null,
            'jumlahLayanan' => $d->layanan_count ?? 0,
        ];
    })->toJson();
@endphp

<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function dimensiManager() {
        return {
            search: '',
            filterStatus: 'all',
            sortBy: 'urutan',
            modalOpen: false,
            editMode: false,
            formData: { id: '', nama: '', deskripsi: '', urutan: 1, status: 'aktif', ikon: 'crown', gambar: '', gambar_url: '', gambarPreview: '' },
            dimensiList: {!! $dimensiJson !!},
            stats: [],
            get filteredDimensi() {
                let filtered = this.dimensiList.filter(d => {
                    const matchSearch = d.nama.toLowerCase().includes(this.search.toLowerCase()) || 
                                      d.deskripsi.toLowerCase().includes(this.search.toLowerCase());
                    const matchStatus = this.filterStatus === 'all' || d.status === this.filterStatus;
                    return matchSearch && matchStatus;
                });

                if (this.sortBy === 'nama') {
                    return filtered.sort((a, b) => a.nama.localeCompare(b.nama));
                } else if (this.sortBy === 'layanan') {
                    return filtered.sort((a, b) => b.jumlahLayanan - a.jumlahLayanan);
                }
                return filtered.sort((a, b) => a.urutan - b.urutan);
            },
            computeStats() {
                const list = this.dimensiList || [];
                const total = list.length;
                const aktif = list.filter(d => d.status === 'aktif').length;
                const nonaktif = total - aktif;
                const totalLayanan = list.reduce((s, d) => s + (Number(d.jumlahLayanan) || 0), 0);
                this.stats = [
                    { label: 'Total Dimensi', value: total, color: 'bg-indigo-600', icon: 'layers' },
                    { label: 'Dimensi Aktif', value: aktif, color: 'bg-green-500', icon: 'check-circle' },
                    { label: 'Nonaktif', value: nonaktif, color: 'bg-orange-500', icon: 'alert-circle' },
                    { label: 'Total Layanan', value: totalLayanan, color: 'bg-red-500', icon: 'network' },
                ];
            },
            openCreateModal() {
                this.editMode = false;
                this.formData = { id: '', nama: '', deskripsi: '', urutan: this.dimensiList.length + 1, status: 'aktif', ikon: 'crown', gambar: '', gambar_url: '', gambarPreview: '' };
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },
            editDimensi(item) {
                this.editMode = true;
                this.formData = { ...item, gambar: item.gambar || '', gambar_url: item.gambar || '', gambarPreview: item.gambar || '' };
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            onFileChange(e) {
                const file = e.target.files && e.target.files[0];
                if (!file) return;
                this.formData.gambarPreview = URL.createObjectURL(file);
                // Clear gambar_url when a file is chosen
                this.formData.gambar_url = '';
            },
            async confirmDelete(item) {
                if(!confirm(`Hapus dimensi ${item.nama}? Data layanan terkait akan terpengaruh.`)) return;
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                    const res = await fetch('/admin/dimensi/' + item.id, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    });

                    if (res.ok) {
                        // remove from local list
                        this.dimensiList = this.dimensiList.filter(d => d.id !== item.id);
                        this.computeStats();
                        alert('Data berhasil dihapus');
                    } else {
                        const text = await res.text();
                        console.error('Delete failed', text);
                        alert('Gagal menghapus data');
                    }
                } catch (e) {
                    console.error(e);
                    alert('Terjadi kesalahan jaringan saat menghapus');
                }
            },
            init() {
                lucide.createIcons();
                this.computeStats();
                this.$watch('search', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('filterStatus', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('sortBy', () => this.$nextTick(() => lucide.createIcons()));
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection