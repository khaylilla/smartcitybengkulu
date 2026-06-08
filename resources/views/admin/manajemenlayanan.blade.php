@extends('layouts.admin') {{-- Sesuaikan dengan layout admin kamu --}}

@section('content')
<div x-data="layananManager()" class="min-h-screen p-4 md:p-8 space-y-8 bg-[#F4F7FE] dark:bg-[#0b1437]">
    
    <div class="relative overflow-hidden rounded-3xl shadow-2xl">
        <div class="absolute inset-0 bg-gradient-to-br from-[#2B3674] via-[#3a4796] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-8 flex flex-col md:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 animate-pulse">
                    <i data-lucide="network" class="w-8 h-8 text-white"></i>
                </div>
                <div>
                    <h1 class="text-3xl md:text-4xl font-bold text-white mb-1 flex items-center gap-3">
                        Manajemen Layanan
                        <i data-lucide="sparkles" class="w-6 h-6 text-yellow-300"></i>
                    </h1>
                    <p class="text-white/80 font-medium">Kelola ekosistem layanan digital Smart City Bengkulu</p>
                </div>
            </div>
            
            <button @click="openCreateModal()" 
                class="bg-white/20 hover:bg-white/30 backdrop-blur-xl text-white px-8 py-4 rounded-2xl border border-white/40 flex items-center transition-all transform hover:scale-105 active:scale-95 shadow-lg">
                <i data-lucide="plus" class="w-5 h-5 mr-2"></i>
                Tambah Layanan
            </button>
        </div>
    </div>

    <!-- Compact centered tabs -->
    <div class="mt-6">
        <div class="flex justify-center">
            <div class="inline-flex items-center bg-white dark:bg-[#06102a] rounded-full shadow-md p-1">
                <button class="flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-purple-600 to-indigo-500 text-white font-semibold text-sm">
                    <i data-lucide="git-branch" class="w-4 h-4"></i>
                    <span>Manajemen Layanan</span>
                </button>

                <a href="{{ route('admin.opd') }}" class="flex items-center gap-2 px-4 py-2 rounded-full text-sm text-gray-700 dark:text-gray-200 hover:bg-white/5">
                    <i data-lucide="building-2" class="w-4 h-4"></i>
                    <span>Manajemen OPD</span>
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <template x-for="stat in stats" :key="stat.label">
            <div class="bg-white dark:bg-[#111c44] p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 hover:shadow-xl transition-all group overflow-hidden relative">
                <div class="relative flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-gray-500 dark:text-gray-400 mb-1" x-text="stat.label"></p>
                        <p class="text-3xl font-bold text-[#2B3674] dark:text-white" x-text="stat.value"></p>
                    </div>
                    <div :class="`w-14 h-14 rounded-2xl flex items-center justify-center text-white shadow-lg ${stat.color}`">
                        <i :data-lucide="stat.icon" class="w-7 h-7"></i>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <div class="bg-white/80 dark:bg-[#111c44]/80 backdrop-blur-md p-6 rounded-3xl shadow-sm border border-gray-100 dark:border-gray-800 flex flex-col gap-4">
            <div class="relative group flex-1">
            <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-[#2B3674] transition-colors"></i>
            <input type="text" x-model="search" placeholder="Cari layanan atau OPD (nama, deskripsi, OPD)" 
                class="w-full pl-12 pr-4 py-3 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:ring-2 focus:ring-[#2B3674] outline-none transition-all">
        </div>
        
        <div class="flex flex-wrap gap-4">
            <select x-model="filterDimensi" class="flex-1 md:flex-none md:w-64 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white">
                <option value="all">Semua Dimensi</option>
                <template x-for="dim in dimensiOptions" :key="dim.value">
                    <option :value="dim.value" x-text="dim.label"></option>
                </template>
            </select>

            <select x-model="filterStatus" class="flex-1 md:flex-none md:w-48 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white">
                <option value="all">Semua Status</option>
                <option value="aktif">Aktif</option>
                <option value="nonaktif">Nonaktif</option>
            </select>

            <select x-model="sortBy" class="flex-1 md:flex-none md:w-48 rounded-2xl border-gray-200 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white">
                <option value="terbaru">Terbaru</option>
                <option value="nama">Nama A-Z</option>
                <option value="dimensi">Kategori Dimensi</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <template x-for="item in filteredLayanan" :key="item.id">
            <div class="group bg-white dark:bg-[#111c44] rounded-[2.5rem] border-2 border-transparent hover:border-[#2B3674] dark:hover:border-blue-500 shadow-xl transition-all duration-300 p-8 flex flex-col hover:-translate-y-2">
                
                <div class="flex items-start justify-between mb-6">
                    <div :class="`w-14 h-14 rounded-2xl flex items-center justify-center shadow-lg text-white bg-gradient-to-br ${getDimensiColor(item.dimensi)}`">
                        <i :data-lucide="getDimensiIcon(item.dimensi)" class="w-7 h-7"></i>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <span :class="item.status === 'aktif' ? 'bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400'" 
                            class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                            <div x-show="item.status === 'aktif'" class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span x-text="item.status"></span>
                        </span>
                        <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest" x-text="getDimensiLabel(item.dimensi)"></span>
                    </div>
                </div>

                <h3 class="text-xl font-bold text-[#2B3674] dark:text-white mb-3 line-clamp-2" x-text="item.nama"></h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed line-clamp-3 mb-6 flex-1" x-text="item.deskripsi"></p>

                <div class="space-y-4">
                    <div class="p-4 bg-gray-50 dark:bg-[#0b1437] rounded-2xl border border-gray-100 dark:border-gray-800">
                        <div class="flex items-center gap-3 mb-2">
                            <i data-lucide="building-2" class="w-4 h-4 text-[#2B3674] dark:text-blue-400"></i>
                            <span class="text-xs font-bold text-gray-700 dark:text-gray-200 line-clamp-1" x-text="item.opd"></span>
                        </div>
                        <div class="flex items-center gap-3 text-blue-600 dark:text-blue-400">
                            <i data-lucide="globe" class="w-4 h-4"></i>
                            <span class="text-[11px] font-medium truncate" x-text="item.url"></span>
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <button @click="editLayanan(item)" class="flex-1 bg-[#2B3674] text-white py-3 rounded-xl font-bold hover:bg-navy-800 transition-all flex items-center justify-center gap-2">
                            <i data-lucide="edit-2" class="w-4 h-4"></i> Edit
                        </button>
                        <button @click="confirmDelete(item)" class="px-4 bg-red-50 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all">
                            <i data-lucide="trash-2" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Empty state when no layanan found -->
    <template x-if="filteredLayanan.length === 0">
        <div class="py-12 flex items-center justify-center">
            <div class="text-center">
                <i data-lucide="inbox" class="w-12 h-12 text-gray-400 mx-auto mb-4"></i>
                <p class="text-lg font-semibold text-gray-700 dark:text-gray-200">Data tidak ditemukan</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Tidak ada layanan yang cocok dengan kriteria pencarian.</p>
            </div>
        </div>
    </template>

    <div x-show="modalOpen" 
        class="fixed inset-0 z-[100] overflow-y-auto" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        x-cloak>
        
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
                <div @click="modalOpen = false" 
                class="fixed inset-0 bg-[#0b1437]/80 backdrop-blur-lg transition-opacity z-[9999] pointer-events-auto"></div>

            <div class="relative bg-white dark:bg-[#111c44] w-full max-w-2xl rounded-[2.5rem] shadow-2xl overflow-hidden transform transition-all sm:my-8 z-[10000]"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
                
                <div class="relative p-8 border-b dark:border-gray-800 bg-gradient-to-r from-[#2B3674] to-[#3a4796] text-white">
                    <div class="absolute top-0 right-0 p-4">
                        <button @click="modalOpen = false" class="text-white/60 hover:text-white transition-colors">
                            <i data-lucide="x" class="w-6 h-6"></i>
                        </button>
                    </div>
                    <div class="flex items-center gap-5">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 shadow-lg">
                            <i :data-lucide="editMode ? 'edit-3' : 'plus-circle'" class="w-7 h-7 text-white"></i>
                        </div>
                        <div class="text-left">
                            <h3 class="text-2xl font-black tracking-tight" x-text="editMode ? 'Perbarui Layanan' : 'Tambah Layanan Baru'"></h3>
                            <p class="text-white/70 text-sm font-medium">Lengkapi informasi detail layanan di bawah ini</p>
                        </div>
                    </div>
                </div>
                
                <form @submit.prevent="submitForm()" class="p-8 space-y-6 text-left">
                    @csrf
                    <input type="hidden" name="id" x-model="formData.id">
                    
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Nama Layanan <span class="text-red-500">*</span></label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#2B3674] transition-colors">
                                <i data-lucide="tag" class="w-5 h-5"></i>
                            </div>
                            <input type="text" name="nama" x-model="formData.nama" required
                                placeholder="Contoh: E-Government Portal"
                                :class="errors.nama ? 'border-red-500 ring-1 ring-red-200' : ''"
                                class="w-full pl-12 pr-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] focus:ring-0 outline-none transition-all font-medium placeholder:text-gray-300">
                            <p x-show="errors.nama" x-text="errors.nama?.[0]" class="text-xs text-red-500 mt-1"></p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Deskripsi Singkat <span class="text-red-500">*</span></label>
                        <textarea name="deskripsi" x-model="formData.deskripsi" rows="3" required
                            placeholder="Jelaskan fungsi utama layanan ini..."
                            :class="errors.deskripsi ? 'border-red-500 ring-1 ring-red-200' : ''"
                            class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] focus:ring-0 outline-none resize-none transition-all font-medium placeholder:text-gray-300"></textarea>
                        <p x-show="errors.deskripsi" x-text="errors.deskripsi?.[0]" class="text-xs text-red-500 mt-1"></p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Kategori Dimensi</label>
                            <div class="relative">
                                <!-- Kategori Dimensi: select (enum) populated from DB -->
                                <select name="dimensi" x-model="formData.dimensi" required
                                    :class="errors.dimensi ? 'border-red-500 ring-1 ring-red-200' : ''"
                                    class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none font-bold transition-all cursor-pointer">
                                    <option value="">Pilih Dimensi</option>
                                    <template x-for="d in dimensiOptions" :key="d.value">
                                        <option :value="d.value" x-text="d.label"></option>
                                    </template>
                                </select>
                                <p x-show="errors.dimensi" x-text="errors.dimensi?.[0]" class="text-xs text-red-500 mt-1"></p>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Status Publikasi</label>
                            <div class="relative">
                                <select name="status" x-model="formData.status" 
                                    class="w-full px-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white appearance-none focus:border-[#2B3674] outline-none font-bold transition-all cursor-pointer">
                                    <option value="aktif">Aktif (Publik)</option>
                                    <option value="nonaktif">Nonaktif (Draft)</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-gray-400">
                                    <i data-lucide="chevron-down" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Tautan / URL Layanan</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#2B3674] transition-colors">
                                <i data-lucide="external-link" class="w-5 h-5"></i>
                            </div>
                            <input type="url" name="url" x-model="formData.url" required placeholder="https://bengkulu.go.id/layanan-xyz"
                                :class="errors.url ? 'border-red-500 ring-1 ring-red-200' : ''"
                                class="w-full pl-12 pr-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] focus:ring-0 outline-none transition-all font-medium">
                            <p x-show="errors.url" x-text="errors.url?.[0]" class="text-xs text-red-500 mt-1"></p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">OPD Penanggung Jawab</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-gray-400 group-focus-within:text-[#2B3674] transition-colors">
                                <i data-lucide="building-2" class="w-5 h-5"></i>
                            </div>
                            <select name="opd" x-model="formData.opd" required
                                :class="errors.opd ? 'border-red-500 ring-1 ring-red-200' : ''"
                                class="w-full pl-12 pr-5 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] focus:ring-0 outline-none transition-all font-medium cursor-pointer">
                                <option value="">Pilih OPD</option>
                                <template x-for="o in availableOpds" :key="o.id">
                                    <option :value="o.value" x-text="o.label"></option>
                                </template>
                            </select>
                            <p x-show="errors.opd" x-text="errors.opd?.[0]" class="text-xs text-red-500 mt-1"></p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Icon (pilih)</label>
                        <div class="relative">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                    <i :data-lucide="formData.ikon || 'box'" class="w-6 h-6"></i>
                                </div>
                                <div class="flex-1">
                                    <input type="hidden" name="ikon" x-model="formData.ikon">
                                    <div class="flex gap-2 items-center">
                                        <button type="button" @click="iconPickerOpen = !iconPickerOpen; $nextTick(() => lucide.createIcons())"
                                            class="px-4 py-2 rounded-2xl border bg-white dark:bg-[#081028] text-sm">Pilih Icon</button>
                                        <span class="text-sm text-gray-500 dark:text-gray-400" x-text="formData.ikon || 'Belum dipilih'"></span>
                                    </div>
                                </div>
                            </div>

                            <div x-show="iconPickerOpen" x-cloak class="mt-3 p-3 bg-white dark:bg-[#071428] rounded-xl shadow max-h-48 overflow-auto border border-gray-100 dark:border-gray-800">
                                <div class="grid grid-cols-6 gap-2">
                                    <template x-for="ic in iconOptions" :key="ic">
                                        <button type="button" @click="formData.ikon = ic; iconPickerOpen = false; $nextTick(()=>lucide.createIcons())"
                                            class="flex flex-col items-center justify-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-900">
                                            <i :data-lucide="ic" class="w-5 h-5 mb-1"></i>
                                            <span class="text-[10px] text-gray-500" x-text="ic"></span>
                                        </button>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-[#2B3674] dark:text-white ml-1 tracking-wide uppercase">Image (upload / URL)</label>
                        <div class="flex items-start gap-4">
                            <div class="flex flex-col gap-2 mt-1">
                                <label class="inline-flex items-center gap-2 text-sm">
                                    <input type="radio" name="img_source" value="file" x-model="imgSource" class="form-radio" />
                                    <span>Upload File</span>
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm">
                                    <input type="radio" name="img_source" value="url" x-model="imgSource" class="form-radio" />
                                    <span>Gunakan URL</span>
                                </label>
                            </div>

                            <div class="w-20 h-20 bg-gray-100 dark:bg-gray-800 rounded-lg flex items-center justify-center overflow-hidden">
                                <template x-if="selectedFilePreview">
                                    <img :src="selectedFilePreview" alt="preview" class="w-full h-full object-cover">
                                </template>
                                <template x-if="!selectedFilePreview">
                                    <img x-show="(imgSource === 'url' && formData.img_url) || (formData.img && imgSource === 'file' && !selectedFilePreview)" :src="imgSource === 'url' ? formData.img_url : formData.img" alt="img" class="w-full h-full object-cover" x-cloak>
                                    <i data-lucide="image" class="w-6 h-6 text-gray-400" x-show="!formData.img && !formData.img_url && !selectedFilePreview"></i>
                                </template>
                            </div>

                            <div class="flex-1">
                                <div x-show="imgSource === 'file'">
                                    <input x-ref="imgInput" type="file" accept="image/*" @change="onFileChange($event)" class="w-full" />
                                    <p class="text-xs text-gray-500 mt-2">Pilih file gambar (jpg, png). Maks 5MB.</p>
                                </div>
                                <div x-show="imgSource === 'url'">
                                    <input type="url" name="img_url" x-model="formData.img_url" placeholder="https://example.com/image.jpg"
                                        class="w-full px-5 py-3 rounded-2xl border-2 border-gray-100 dark:border-gray-700 dark:bg-[#0b1437] dark:text-white focus:border-[#2B3674] outline-none transition-all" />
                                    <p class="text-xs text-gray-500 mt-2">Masukkan URL gambar publik yang dapat diakses.</p>
                                </div>
                                <p x-show="errors.img" x-text="errors.img?.[0]" class="text-xs text-red-500 mt-1"></p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row gap-4">
                        <button type="button" @click="modalOpen = false" 
                            class="flex-1 px-8 py-4 rounded-2xl border-2 border-gray-100 dark:border-gray-700 font-black text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-gray-600 transition-all uppercase tracking-widest text-xs">
                            Batalkan
                        </button>
                        <button type="submit" :disabled="isSaving"
                            class="flex-[2] bg-gradient-to-r from-[#2B3674] to-[#D31D33] text-white px-8 py-4 rounded-2xl font-black shadow-[0_10px_20px_-5px_rgba(43,54,116,0.4)] hover:shadow-[0_15px_25px_-5px_rgba(43,54,116,0.5)] transition-all transform active:scale-95 uppercase tracking-widest text-xs flex items-center justify-center gap-3 disabled:opacity-60 disabled:cursor-not-allowed">
                            <template x-if="!isSaving"><i data-lucide="save" class="w-5 h-5"></i></template>
                            <template x-if="isSaving"><i data-lucide="loader" class="w-5 h-5 animate-spin"></i></template>
                            <span x-text="isSaving ? (editMode ? 'Menyimpan...' : 'Membuat...') : 'Simpan Perubahan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Confirmation Modal -->
    <div x-show="confirmModalOpen" x-cloak class="fixed inset-0 z-[9998] flex items-center justify-center">
        <div @click="confirmModalOpen = false" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div class="bg-white dark:bg-[#0b1437] rounded-2xl p-6 z-50 w-full max-w-md">
            <h3 class="text-lg font-bold text-[#2B3674] dark:text-white mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">Yakin ingin menghapus layanan <strong x-text="pendingDeleteName"></strong>?</p>
            <div class="flex justify-end gap-3">
                <button @click="confirmModalOpen = false" class="px-4 py-2 rounded-lg border">Batal</button>
                <button @click="deleteConfirmed()" class="px-4 py-2 rounded-lg bg-red-600 text-white">Hapus</button>
            </div>
        </div>
    </div>

    <!-- Toasts -->
    <div class="fixed bottom-6 right-6 z-60 flex flex-col gap-3">
        <template x-for="t in toasts" :key="t.id">
            <div x-text="t.message" :class="`px-4 py-2 rounded-lg shadow-lg text-white ${t.type === 'success' ? 'bg-green-500' : 'bg-red-500'}`"></div>
        </template>
    </div>
</div>

@php
    $serverDimensi = \App\Models\Dimensi::orderBy('nama')->get()->map(function($d){ return ['value' => $d->nama, 'label' => $d->nama, 'icon' => $d->icon_name ?? 'layers']; });
    $serverOpds = \App\Models\Opd::with('dimensi')->orderBy('nama_opd')->get()->map(function($o){
        return [
            'id' => $o->id,
            'value' => $o->nama_opd,
            'label' => $o->nama_opd,
            'dimensi' => is_object($o->dimensi) ? ($o->dimensi->nama ?? null) : ($o->dimensi ?? null),
            'website' => $o->website ?? null,
        ];
    });
@endphp

<script>
    const SERVER_DIMENSI = {!! $serverDimensi->toJson() !!};
    const SERVER_OPDS = {!! $serverOpds->toJson() !!};
</script>

@push('scripts')
<script src="https://unpkg.com/lucide@latest"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
<script>
    function layananManager() {
        return {
            search: '',
            filterDimensi: 'all',
            filterStatus: 'all',
            sortBy: 'terbaru',
            modalOpen: false,
            editMode: false,
            formData: { id: '', nama: '', deskripsi: '', dimensi: '', status: 'aktif', url: '', opd: '', ikon: '', img: '', img_url: '' },
            selectedFile: null,
            selectedFilePreview: null,
            imgSource: 'file', // 'file' or 'url'
            errors: {},
            dimensiOptions: [],
            opdOptionsAll: [],
            isSaving: false,
            isDeleting: false,
            optimisticMap: {},
            

            layananList: {!! isset($layanans) ? $layanans->map(function($l){ return [
                'id' => $l->id,
                'nama' => $l->nama,
                'deskripsi' => $l->deskripsi,
                'dimensi' => is_object($l->dimensi) ? ($l->dimensi->nama ?? $l->dimensi) : ($l->dimensi ?? null),
                'opd' => is_object($l->opd) ? ($l->opd->nama_opd ?? $l->opd) : ($l->opd ?? null),
                'ikon' => $l->ikon ?? null,
                'img' => $l->img_url ?? null,
                'url' => $l->url,
                'status' => $l->status,
                'updated_at' => $l->updated_at,
            ]; })->toJson() : '[]' !!},

            stats: [],
            confirmModalOpen: false,
            pendingDelete: null,
            pendingDeleteName: '',
            toasts: [],
            iconPickerOpen: false,
            iconOptions: ['home','user','settings','globe','book','search','check-circle','alert-circle','layers','crown','megaphone','external-link','tag','network','sparkles'],

            get filteredLayanan() {
                const q = (this.search || '').toString().trim().toLowerCase();
                let filtered = this.layananList.filter(l => {
                    let matchSearch = true;
                    if (q.length > 0) {
                        const nama = (l.nama || '').toString().toLowerCase();
                        const desc = (l.deskripsi || '').toString().toLowerCase();
                        const opd = (l.opd || '').toString().toLowerCase();
                        matchSearch = nama.includes(q) || desc.includes(q) || opd.includes(q);
                    }

                    const matchDimensi = this.filterDimensi === 'all' || (l.dimensi === this.filterDimensi);
                    const matchStatus = this.filterStatus === 'all' || (l.status === this.filterStatus);
                    return matchSearch && matchDimensi && matchStatus;
                });

                if (this.sortBy === 'nama') return filtered.sort((a,b) => (a.nama || '').localeCompare(b.nama || ''));
                if (this.sortBy === 'dimensi') return filtered.sort((a,b) => (a.dimensi || '').localeCompare(b.dimensi || ''));
                return filtered.sort((a,b) => new Date(b.updated_at) - new Date(a.updated_at));
            },

            getDimensiColor(val) { return this.dimensiOptions.find(d => d.value === val)?.color || 'from-gray-500 to-gray-600'; },
            getDimensiIcon(val) { return this.dimensiOptions.find(d => d.value === val)?.icon || 'help-circle'; },
            getDimensiLabel(val) { return this.dimensiOptions.find(d => d.value === val)?.label || 'Unknown'; },

            computeStats() {
                const list = this.layananList || [];
                const total = list.length;
                const aktif = list.filter(l => l.status === 'aktif').length;
                const nonaktif = total - aktif;
                const kategori = new Set(list.map(l => l.dimensi)).size;
                this.stats = [
                    { label: 'Total Layanan', value: total, color: 'bg-[#2B3674]', icon: 'network' },
                    { label: 'Aktif', value: aktif, color: 'bg-green-500', icon: 'check-circle' },
                    { label: 'Nonaktif', value: nonaktif, color: 'bg-orange-500', icon: 'alert-circle' },
                    { label: 'Kategori', value: kategori, color: 'bg-red-500', icon: 'layers' },
                ];
            },

            openCreateModal() {
                this.editMode = false;
                this.formData = { id: '', nama: '', deskripsi: '', dimensi: '', status: 'aktif', url: '', opd: '' };
                this.selectedFile = null;
                this.selectedFilePreview = null;
                this.errors = {};
                this.imgSource = 'file';
                this.formData.img_url = '';
                this.modalOpen = true;
                this.$nextTick(() => lucide.createIcons());
            },

            // wrapper requested: openForm(item = null)
            openForm(item = null) {
                if (item === null) return this.openCreateModal();
                return this.editLayanan(item);
            },

            // wrapper: closeForm()
            closeForm() {
                this.modalOpen = false;
            },

            editLayanan(item) {
                this.editMode = true;
                // deep clone to avoid mutating original list objects
                const copy = JSON.parse(JSON.stringify(item || {}));
                this.formData = Object.assign({ id: '', nama: '', deskripsi: '', dimensi: '', status: 'aktif', url: '', opd: '', ikon: '', img: '', img_url: '' }, copy);
                this.selectedFile = null;
                this.selectedFilePreview = null;
                this.errors = {};
                // if existing image available, treat as URL by default
                this.imgSource = this.formData.img_url ? 'url' : 'file';
                this.$nextTick(() => lucide.createIcons());
                this.modalOpen = true;
            },

            confirmDelete(item) {
                this.pendingDelete = item.id;
                this.pendingDeleteName = item.nama;
                this.confirmModalOpen = true;
            },

            async deleteConfirmed() {
                if (!this.pendingDelete) return;
                const id = this.pendingDelete;
                const base = '{{ url('/admin/layanan') }}';
                this.isDeleting = true;
                try {
                    const res = await fetch(`${base}/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        }
                    });
                    const json = await res.json();
                    if (json.success) {
                        this.layananList = this.layananList.filter(l => l.id !== id);
                        this.computeStats();
                        this.addToast('Layanan berhasil dihapus', 'success');
                    } else {
                        this.addToast('Gagal menghapus layanan', 'error');
                    }
                } catch (e) {
                    this.addToast('Kesalahan jaringan saat menghapus', 'error');
                } finally {
                    this.isDeleting = false;
                    this.pendingDelete = null;
                    this.pendingDeleteName = '';
                    this.confirmModalOpen = false;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            // wrapper requested: deleteLayanan(id)
            deleteLayanan(id) {
                this.pendingDelete = id;
                const found = this.layananList.find(l => l.id === id);
                this.pendingDeleteName = found ? found.nama : '';
                this.confirmModalOpen = true;
            },

            addToast(message, type = 'success') {
                const id = Date.now() + Math.random();
                this.toasts.push({ id, message, type });
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 3500);
            },
            onFileChange(e) {
                const file = e.target.files && e.target.files[0] ? e.target.files[0] : null;
                if (!file) {
                    this.selectedFile = null;
                    this.selectedFilePreview = null;
                    return;
                }
                this.selectedFile = file;
                this.selectedFilePreview = URL.createObjectURL(file);
            },

            // alias as requested: handleImageUpload(event)
            handleImageUpload(e) { this.onFileChange(e); },

            // alias saveLayanan -> submitForm
            saveLayanan() { return this.submitForm(); },

            // alias resetForm
            resetForm() {
                this.formData = { id: '', nama: '', deskripsi: '', dimensi: '', status: 'aktif', url: '', opd: '', ikon: '', img: '', img_url: '' };
                this.selectedFile = null;
                this.selectedFilePreview = null;
                this.errors = {};
                this.imgSource = 'file';
            },

            async submitForm() {
                const url = '{{ route('admin.layanan.store') }}';
                try {
                    // reset previous errors
                    this.errors = {};
                    this.isSaving = true;

                    // Basic client-side validation
                    const required = ['nama','deskripsi','dimensi','url','opd'];
                    for (const f of required) {
                        if (!this.formData[f] || String(this.formData[f]).trim() === '') {
                            this.errors[f] = [`Kolom ${f} wajib diisi.`];
                        }
                    }

                    // basic URL validation
                    if (this.formData.url) {
                        try { new URL(this.formData.url); } catch(e) { this.errors.url = ['Format URL tidak valid.']; }
                    }

                    // file size check (5MB)
                    if (this.selectedFile && this.selectedFile.size > 5 * 1024 * 1024) {
                        this.errors.img = ['Ukuran gambar maksimal 5MB.'];
                    }

                    if (Object.keys(this.errors).length > 0) {
                        // don't send to server if client validation fails
                        this.isSaving = false;
                        return;
                    }

                    const fd = new FormData();
                    for (const key of ['id','nama','deskripsi','dimensi','status','url','opd','ikon']) {
                        if (this.formData[key] !== undefined && this.formData[key] !== null) {
                            fd.append(key, this.formData[key]);
                        }
                    }
                    // image handling: either file upload or URL
                    if (this.imgSource === 'file' && this.selectedFile) {
                        fd.append('img', this.selectedFile);
                    } else if (this.imgSource === 'url' && this.formData.img_url) {
                        fd.append('img_url', this.formData.img_url);
                    }

                    // optimistic UI: apply provisional change immediately
                    let optimisticIndex = -1;
                    let tempId = null;
                    if (!this.formData.id) {
                        // create optimistic item
                        tempId = 'tmp_' + Date.now();
                        const optimistic = JSON.parse(JSON.stringify(this.formData));
                        optimistic.id = tempId;
                        this.layananList.unshift(optimistic);
                        optimisticIndex = 0;
                    } else {
                        // update optimistic local copy
                        const idx = this.layananList.findIndex(l => l.id == this.formData.id);
                        if (idx !== -1) {
                            this.layananList.splice(idx, 1, JSON.parse(JSON.stringify(this.formData)));
                            optimisticIndex = idx;
                        }
                    }

                    const res = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: fd
                    });

                    const json = await res.json();
                    console.log('Layanan store response', res.status, json);

                    if (res.status === 419) {
                        this.addToast('CSRF token tidak valid atau sesi kedaluwarsa. Silakan refresh halaman.', 'error');
                        return;
                    }

                    if (res.status === 422 && json.errors) {
                        // validation failed on server, show inline messages
                        this.errors = json.errors;
                        // also show first server message as toast
                        const firstKey = Object.keys(json.errors)[0];
                        if (firstKey) this.addToast(json.errors[firstKey][0], 'error');
                        // revert optimistic change if present
                        if (typeof optimisticIndex === 'number' && optimisticIndex !== -1) {
                            if (tempId) {
                                // remove provisional item
                                this.layananList = this.layananList.filter(l => l.id !== tempId);
                            }
                        }
                        this.isSaving = false;
                        return;
                    }

                    if (json.success && json.data) {
                        const data = json.data;

                        // replace provisional or existing with server response
                        const idx = this.layananList.findIndex(l => String(l.id) === String(data.id) || String(l.id) === String(this.formData.id) || (l.id && String(l.id).startsWith('tmp_') && tempId && l.id === tempId));
                        if (idx !== -1) {
                            this.layananList.splice(idx, 1, data);
                        } else {
                            this.layananList.unshift(data);
                        }
                        this.addToast(this.editMode ? 'Layanan berhasil diperbarui' : 'Layanan berhasil ditambahkan', 'success');

                        this.computeStats();
                        this.computeDimensiOptions();
                        this.modalOpen = false;

                        if (this.$refs.imgInput) {
                            this.$refs.imgInput.value = null;
                        }

                        this.selectedFile = null;
                        this.selectedFilePreview = null;
                    } else {
                        this.addToast('Gagal menyimpan layanan', 'error');
                        // revert optimistic on error
                        if (tempId) this.layananList = this.layananList.filter(l => l.id !== tempId);
                    }

                } catch (e) {
                    this.addToast('Kesalahan jaringan saat menyimpan', 'error');
                } finally {
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            computeDimensiOptions() {
                if (typeof SERVER_DIMENSI !== 'undefined' && Array.isArray(SERVER_DIMENSI) && SERVER_DIMENSI.length > 0) {
                    this.dimensiOptions = SERVER_DIMENSI.map(d => ({ value: d.value, label: d.label, color: 'from-gray-500 to-gray-600', icon: d.icon || 'layers' }));
                } else {
                    const set = new Set((this.layananList || []).map(l => l.dimensi).filter(Boolean));
                    this.dimensiOptions = Array.from(set).map(d => ({ value: d, label: d, color: 'from-gray-500 to-gray-600', icon: 'layers' }));
                }
                // load OPD options from server constant if available
                if (typeof SERVER_OPDS !== 'undefined' && Array.isArray(SERVER_OPDS)) {
                    this.opdOptionsAll = SERVER_OPDS.map(o => ({ id: o.id, value: o.value, label: o.label, dimensi: o.dimensi, website: o.website }));
                } else {
                    this.opdOptionsAll = [];
                }
            },

            get availableOpds() {
                if (!this.opdOptionsAll || this.opdOptionsAll.length === 0) return [];
                if (!this.formData.dimensi) return this.opdOptionsAll;
                return this.opdOptionsAll.filter(o => o.dimensi === this.formData.dimensi);
            },

            init() {
                lucide.createIcons();
                this.computeStats();
                this.computeDimensiOptions();
                this.$watch('search', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('filterDimensi', () => this.$nextTick(() => lucide.createIcons()));
                this.$watch('filterStatus', () => this.$nextTick(() => lucide.createIcons()));
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection