@extends('layouts.admin')

@section('content')
<div x-data="opdManager()" class="min-h-screen p-4 md:p-8 space-y-8 bg-[#F4F7FE] dark:bg-[#0b1437]">
    
    <div class="relative overflow-hidden rounded-3xl shadow-2xl">
        <div class="absolute inset-0 bg-gradient-to-br from-[#1E293B] via-[#2B3674] to-[#059669] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 animate-pulse">
                    <i data-lucide="building-2" class="w-8 h-8 text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-1 flex items-center gap-3">
                        Manajemen OPD
                        <i data-lucide="verified" class="w-6 h-6 text-emerald-400"></i>
                    </h1>
                    <p class="text-white/80 font-medium">Pengaturan Organisasi Perangkat Daerah Smart City Bengkulu</p>
                </div>
            </div>
            
            <button @click="openCreateModal()" 
                class="bg-white/20 hover:bg-white/30 backdrop-blur-xl text-white px-8 py-4 rounded-2xl border border-white/40 flex items-center transition-all transform hover:scale-105 active:scale-95 shadow-lg font-bold">
                <i data-lucide="plus-circle" class="w-5 h-5 mr-2"></i>
                Tambah OPD Baru
            </button>
        </div>
    </div>

    <div class="flex justify-center mt-4">
        <div class="inline-flex p-1 bg-white dark:bg-[#111c44] rounded-2xl shadow-sm border border-gray-100 dark:border-gray-800">
            <a href="{{ route('admin.layanan') }}" class="px-6 py-2 rounded-xl text-sm font-medium text-gray-500 hover:text-[#2B3674] dark:text-gray-400 transition-all flex items-center gap-2">
                <i data-lucide="layout-grid" class="w-4 h-4"></i> Manajemen Layanan
            </a>
            <button class="px-6 py-2 rounded-xl text-sm font-bold bg-[#2B3674] text-white shadow-lg flex items-center gap-2">
                <i data-lucide="building" class="w-4 h-4"></i> Manajemen OPD
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <template x-for="stat in stats" :key="stat.label">
            <div class="bg-white dark:bg-[#111c44] p-6 rounded-3xl border border-gray-100 dark:border-gray-800 shadow-sm hover:shadow-md transition-all">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1" x-text="stat.label"></p>
                        <p class="text-3xl font-black text-[#2B3674] dark:text-white" x-text="stat.value"></p>
                    </div>
                    <div :class="`w-12 h-12 rounded-2xl flex items-center justify-center text-white ${stat.color} shadow-lg`">
                        <i :data-lucide="stat.icon" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="bg-white/50 dark:bg-[#111c44]/50 backdrop-blur-md p-4 rounded-[2rem] border border-gray-100 dark:border-gray-800 flex flex-col md:flex-row gap-4">
        <div class="relative flex-1 group">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-[#2B3674]"></i>
            <input type="text" x-model="search" placeholder="Cari OPD, Kode, atau Nama Pimpinan..." 
                class="w-full pl-12 pr-4 py-3 rounded-2xl bg-white dark:bg-[#0b1437] border-none focus:ring-2 focus:ring-[#2B3674] dark:text-white transition-all">
        </div>
        <select x-model="selectedDimensi" class="md:w-48 rounded-2xl bg-white dark:bg-[#0b1437] border-none focus:ring-2 focus:ring-[#2B3674] dark:text-white">
            <option value="">Semua Dimensi</option>
            <template x-for="d in dimensiOptions" :key="d.value">
                <option :value="d.value" x-text="d.label"></option>
            </template>
        </select>

        <select x-model="filterStatus" class="md:w-48 rounded-2xl bg-white dark:bg-[#0b1437] border-none focus:ring-2 focus:ring-[#2B3674] dark:text-white">
            <option value="all">Semua Status</option>
            <option value="aktif">Aktif</option>
            <option value="tidak aktif">Tidak Aktif</option>
        </select>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <template x-for="opd in filteredOPD" :key="opd.id">
            <div class="group bg-white dark:bg-[#111c44] rounded-[2.5rem] p-8 border-2 border-transparent hover:border-emerald-500 shadow-xl transition-all hover:-translate-y-2 flex flex-col">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl flex items-center justify-center text-emerald-600">
                        <i data-lucide="landmark" class="w-7 h-7"></i>
                    </div>
                    <span class="bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400 px-4 py-1 rounded-full text-[10px] font-black uppercase tracking-widest" x-text="opd.namaDimensi"></span>
                    <span :class="`ml-3 px-3 py-1 rounded-full text-xs font-bold ${ (opd.status||'').toLowerCase() === 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' }`" x-text="(opd.status || '').toString().charAt(0).toUpperCase() + (opd.status || '').toString().slice(1)"></span>
                </div>

                <div class="mb-6 flex-1">
                    <h3 class="text-xl font-bold text-[#2B3674] dark:text-white mb-2" x-text="opd.namaOPD"></h3>
                    <div class="flex items-center gap-2 text-sm text-blue-500 hover:underline break-all">
                        <i data-lucide="globe" class="w-4 h-4 flex-shrink-0"></i>
                        <a :href="opd.linkWebsite || '#'" target="_blank" x-text="opd.linkWebsite"></a>
                    </div>
                </div>

                <div class="mt-6 flex gap-2">
                    <button @click="editOPD(opd)" class="flex-1 bg-[#2B3674] text-white py-3 rounded-2xl font-bold text-sm hover:shadow-lg transition-all flex items-center justify-center gap-2">
                        <i data-lucide="edit-3" class="w-4 h-4"></i> Edit
                    </button>
                    <button @click="confirmDelete(opd)" class="px-5 bg-red-50 text-red-600 rounded-2xl hover:bg-red-600 hover:text-white transition-all">
                        <i data-lucide="trash-2" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </template>
    </div>
    <template x-if="filteredOPD.length === 0">
        <p class="text-sm text-gray-500">Tidak ada OPD.</p>
    </template>

    <div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
        <div @click="modalOpen = false" class="absolute inset-0 bg-[#0b1437]/80 backdrop-blur-sm transition-opacity"></div>
        <div class="relative bg-white dark:bg-[#111c44] w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden animate-modal-enter">
            <div class="p-8 bg-gradient-to-r from-[#2B3674] to-[#3a4796] text-white flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-black uppercase tracking-tighter" x-text="editMode ? 'Perbarui Data OPD' : 'Registrasi OPD Baru'"></h3>
                    <p class="text-white/60 text-xs mt-1">Pastikan data yang dimasukkan sudah valid.</p>
                </div>
                <button @click="modalOpen = false" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <form @submit.prevent="submitForm()" class="p-8 space-y-6">
                <div class="space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase ml-1">Nama OPD / Instansi</label>
                    <input type="text" x-model="formData.namaOPD" required class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none">
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase ml-1">Nama Dimensi</label>
                    <select x-model="formData.namaDimensi" required
                        class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none cursor-pointer">
                        <option value="">Pilih Dimensi</option>
                        <template x-for="d in dimensiOptions" :key="d.value">
                            <option :value="d.value" x-text="d.label"></option>
                        </template>
                    </select>
                    <p x-show="errors.namaDimensi" x-text="errors.namaDimensi[0]" class="text-red-500 text-sm mt-1" x-cloak></p>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase ml-1">Status</label>
                    <select name="status" x-model="formData.status" class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none cursor-pointer">
                        <option value="aktif">Aktif</option>
                        <option value="tidak aktif">Tidak Aktif</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-xs font-black text-gray-400 uppercase ml-1">Link Website</label>
                    <input type="url" x-model="formData.linkWebsite" required placeholder="https://..." 
                        class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none">
                    <p x-show="errors.linkWebsite" x-text="errors.linkWebsite[0]" class="text-red-500 text-sm mt-1" x-cloak></p>
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" @click="modalOpen = false" class="flex-1 py-4 font-bold text-gray-400 uppercase text-xs tracking-widest">Batalkan</button>
                    <button type="submit" class="flex-[2] bg-emerald-500 text-white py-4 rounded-2xl font-black uppercase text-xs tracking-widest shadow-lg hover:bg-emerald-600 transition-all">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="confirmModalOpen" x-cloak class="fixed inset-0 z-[110] flex items-center justify-center p-4">
        <div @click="confirmModalOpen = false" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div class="relative bg-white dark:bg-[#0b1437] p-8 rounded-[2.5rem] max-w-sm w-full shadow-2xl text-center">
            <div class="w-20 h-20 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-6">
                <i data-lucide="trash-2" class="w-10 h-10 text-red-600"></i>
            </div>
            <h3 class="text-xl font-bold text-[#2B3674] dark:text-white mb-2">Hapus Instansi?</h3>
            <p class="text-gray-500 text-sm mb-8">Data <strong x-text="pendingDeleteName"></strong> akan dihapus permanen. Tindakan ini tidak dapat dibatalkan.</p>
            <div class="flex gap-3">
                <button @click="confirmModalOpen = false" class="flex-1 py-3 font-bold text-gray-400 uppercase text-xs">Batal</button>
                <button @click="deleteConfirmed()" class="flex-1 bg-red-600 text-white py-3 rounded-2xl font-bold text-xs uppercase shadow-lg shadow-red-200 dark:shadow-none">Ya, Hapus</button>
            </div>
        </div>
    </div>

    <div class="fixed bottom-6 right-6 z-[120] flex flex-col gap-3">
        <template x-for="t in toasts" :key="t.id">
            <div :class="`px-6 py-4 rounded-2xl shadow-2xl text-white font-bold flex items-center gap-3 animate-slide-in ${t.type === 'success' ? 'bg-emerald-500' : 'bg-red-500'}`">
                <i :data-lucide="t.type === 'success' ? 'check-circle' : 'alert-circle'" class="w-5 h-5"></i>
                <span x-text="t.message"></span>
            </div>
        </template>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    // Load dimensi options from DB to populate select
    const SERVER_DIMENSI = {!! \App\Models\Dimensi::orderBy('nama')->get()->map(function($d){ return ['value' => $d->nama, 'label' => $d->nama]; })->toJson() !!};

    function opdManager() {
        return {
            search: '',
            filterStatus: 'all',
            selectedDimensi: '',
            modalOpen: false,
            editMode: false,
            confirmModalOpen: false,
            formData: { id: '', namaOPD: '', kodeOPD: '', alamat: '', kontak: '', email: '', namaPimpinan: '', jabatanPimpinan: 'Kepala Dinas', status: 'aktif', logo: '', namaDimensi: '', linkWebsite: '' },
            errors: {},
            toasts: [],
            pendingDelete: null,
            pendingDeleteName: '',
            dimensiOptions: [],
            
            // Data dari server (already mapped in controller)
            opdList: {!! isset($opds) ? $opds->toJson() : '[]' !!},

            stats: [],

            get filteredOPD() {
                const q = (this.search || '').toString().trim().toLowerCase();
                return this.opdList.filter(o => {
                    const name = (o.namaOPD || '').toString().toLowerCase();
                    const site = (o.linkWebsite || '').toString().toLowerCase();
                    const matchSearch = q === '' || name.includes(q) || site.includes(q);
                    const matchStatus = this.filterStatus === 'all' || ((o.status || '') === this.filterStatus);
                    const matchDimensi = this.selectedDimensi === '' || ((o.namaDimensi || '') === this.selectedDimensi);
                    return matchSearch && matchStatus && matchDimensi;
                });
            },

            computeStats() {
                    const total = this.opdList.length;
                    const aktif = this.opdList.filter(o => (o.status || '').toLowerCase() === 'aktif').length;
                this.stats = [
                    { label: 'Total Instansi', value: total, color: 'bg-[#2B3674]', icon: 'building-2' },
                    { label: 'OPD Aktif', value: aktif, color: 'bg-emerald-500', icon: 'check-circle' },
                    { label: 'Non-Aktif', value: total - aktif, color: 'bg-red-500', icon: 'x-circle' },
                    { label: 'Layanan Terintegrasi', value: this.opdList.reduce((a,b) => a + (b.jumlahLayanan || 0), 0), color: 'bg-blue-500', icon: 'zap' },
                ];
            },

            openCreateModal() {
                this.editMode = false;
                this.formData = { id: '', namaOPD: '', kodeOPD: '', alamat: '', kontak: '', email: '', namaPimpinan: '', jabatanPimpinan: 'Kepala Dinas', status: 'aktif', logo: '', namaDimensi: '', linkWebsite: '' };
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            editOPD(item) {
                this.editMode = true;
                this.formData = { ...item };
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            confirmDelete(item) {
                this.pendingDelete = item.id;
                this.pendingDeleteName = item.namaOPD;
                this.confirmModalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            async deleteConfirmed() {
                const id = this.pendingDelete;
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                try {
                    const res = await fetch(`/admin/opd/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        }
                    });

                    if (res.status === 404) {
                        this.addToast('Data tidak ditemukan', 'error');
                        this.confirmModalOpen = false;
                        return;
                    }

                    if (!res.ok) throw new Error('Gagal menghapus data');

                    // remove from local list and update UI
                    this.opdList = this.opdList.filter(o => o.id !== id);
                    this.addToast('Instansi berhasil dihapus dari sistem');
                    this.confirmModalOpen = false;
                    this.computeStats();
                    this.$nextTick(() => lucide.createIcons());

                } catch (err) {
                    console.error(err);
                    this.addToast('Terjadi kesalahan saat menghapus', 'error');
                    this.confirmModalOpen = false;
                }
            },

            async submitForm() {
                // clear previous errors
                this.errors = {};

                const payload = {
                    id: this.editMode ? this.formData.id : undefined,
                    namaOPD: this.formData.namaOPD,
                    namaDimensi: this.formData.namaDimensi,
                    linkWebsite: this.formData.linkWebsite,
                    status: this.formData.status
                };

                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                try {
                    const res = await fetch('{{ route("admin.opd.store") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (res.status === 422) {
                        const data = await res.json();
                        this.errors = data.errors || {};
                        return;
                    }

                    if (!res.ok) throw new Error('Gagal menyimpan data');

                    const data = await res.json();
                    // Update local list for UI preview
                    if (this.editMode) {
                        const idx = this.opdList.findIndex(o => o.id === data.data.id);
                        if (idx !== -1) {
                            this.opdList[idx] = { ...this.opdList[idx], namaOPD: data.data.nama_opd, namaDimensi: this.formData.namaDimensi, linkWebsite: data.data.website, status: this.formData.status };
                        }
                        this.addToast('Data OPD berhasil diperbarui');
                    } else {
                        this.opdList.unshift({ id: data.data.id, namaOPD: data.data.nama_opd, namaDimensi: this.formData.namaDimensi, linkWebsite: data.data.website, jumlahLayanan: 0, status: this.formData.status || 'aktif' });
                        this.addToast('OPD baru berhasil didaftarkan');
                    }
                    this.modalOpen = false;
                    this.computeStats();
                    this.$nextTick(() => lucide.createIcons());

                } catch (err) {
                    console.error(err);
                    this.addToast('Terjadi kesalahan saat menyimpan', 'error');
                }
            },

            addToast(message, type = 'success') {
                const id = Date.now();
                this.toasts.push({ id, message, type });
                this.$nextTick(() => lucide.createIcons());
                setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3000);
            },

            init() {
                lucide.createIcons();
                this.computeStats();
                // populate dimensi options
                if (typeof SERVER_DIMENSI !== 'undefined' && Array.isArray(SERVER_DIMENSI)) {
                    this.dimensiOptions = SERVER_DIMENSI.map(d => ({ value: d.value, label: d.label }));
                }
                this.$watch('search', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('filterStatus', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('selectedDimensi', () => this.$nextTick(() => lucide.createIcons()));
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    
    @keyframes modal-enter {
        from { opacity: 0; transform: scale(0.95) translateY(10px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    .animate-modal-enter { animation: modal-enter 0.3s ease-out forwards; }

    @keyframes slide-in {
        from { opacity: 0; transform: translateX(20px); }
        to { opacity: 1; transform: translateX(0); }
    }
    .animate-slide-in { animation: slide-in 0.3s ease-out forwards; }
</style>
@endsection