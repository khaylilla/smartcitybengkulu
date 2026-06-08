@extends('layouts.admin')

@section('content')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <div x-data="sosmedManager()" x-init="init()" class="min-h-screen p-4 md:p-8 space-y-6 bg-[#F4F7FE] dark:bg-[#031029] transition-colors duration-500">
    <div class="relative overflow-hidden rounded-[40px] shadow-2xl group">
        <div class="absolute inset-0 bg-gradient-to-r from-[#0A1B3D] via-[#2B3674] to-[#DC2626] opacity-95"></div>
        <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
        
        <div class="relative p-10 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="flex items-center gap-8">
                <div class="w-20 h-20 bg-white/10 backdrop-blur-xl rounded-3xl flex items-center justify-center border border-white/20">
                    <i data-lucide="trending-up" class="w-10 h-10 text-white"></i>
                </div>
                <div>
                    <h1 class="text-4xl font-black text-white mb-2 tracking-tighter uppercase italic">TRENDING <span class="text-red-500">SOSMED</span></h1>
                    <p class="text-white/70 font-medium italic">Pantau viralitas dan tarik konten ke redaksi.</p>
                </div>
            </div>
            
            <div class="bg-black/20 backdrop-blur-md p-2 rounded-[25px] border border-white/10 flex gap-2">
                <a href="{{ route('admin.berita') }}" class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2 text-white hover:bg-white/10">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Kelola Berita
                </a>
                <a href="{{ route('admin.berita.monitoring-sosmed') }}" class="px-6 py-3 rounded-[20px] font-black uppercase tracking-widest text-[10px] transition-all flex items-center gap-2 bg-red-600 text-white shadow-lg">
                    <i data-lucide="globe" class="w-4 h-4"></i> Monitoring Sosmed
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-900 p-4 rounded-[30px] shadow-sm border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row gap-4">
        <div class="relative flex-1 group">
            <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-red-600 transition-colors"></i>
            <input type="text" x-model="searchQuery" placeholder="Cari trending..." class="w-full pl-14 pr-6 py-4 rounded-2xl bg-slate-50 dark:bg-slate-800 border-none focus:ring-2 focus:ring-red-600/20 dark:text-white font-medium">
        </div>
    </div>

    <div class="space-y-8">
        <div class="flex flex-col md:flex-row justify-between items-start gap-6 px-4">
            <div class="w-full">
                <div>
                    <h2 class="text-3xl font-black text-[#0A1B3D] dark:text-white uppercase italic tracking-tighter">VIRAL <span class="text-red-600">INTELLIGENCE</span></h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm font-medium italic">Data real-time dari berbagai platform digital.</p>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3">
                    <button @click="setPlatform('youtube')" :class="activePlatform === 'youtube' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-4 py-2 rounded-full text-[12px] font-black uppercase tracking-widest transition-all">YouTube <span class="ml-2 text-sm font-bold" x-text="platformCounts.youtube"></span></button>
                    <button @click="setPlatform('rss')" :class="activePlatform === 'rss' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-4 py-2 rounded-full text-[12px] font-black uppercase tracking-widest transition-all">RSS <span class="ml-2 text-sm font-bold" x-text="platformCounts.rss"></span></button>
                    <button @click="setPlatform('instagram')" :class="activePlatform === 'instagram' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-4 py-2 rounded-full text-[12px] font-black uppercase tracking-widest transition-all">Instagram <span class="ml-2 text-sm font-bold" x-text="platformCounts.instagram"></span></button>
                    <button @click="setPlatform('facebook')" :class="activePlatform === 'facebook' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-4 py-2 rounded-full text-[12px] font-black uppercase tracking-widest transition-all">Facebook <span class="ml-2 text-sm font-bold" x-text="platformCounts.facebook"></span></button>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-4">
                <div class="bg-slate-200/50 dark:bg-white/5 p-1.5 rounded-[25px] flex items-center backdrop-blur-md border border-slate-200 dark:border-white/10">
                    <button @click="selectTrending()" :class="sosmedView === 'trending' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-6 py-2.5 rounded-[20px] text-[10px] font-black uppercase tracking-widest transition-all duration-300 flex items-center gap-2"><i data-lucide="zap" class="w-3.5 h-3.5"></i> Trending</button>
                    <button @click="sosmedView = 'sumber'" :class="sosmedView === 'sumber' ? 'bg-white dark:bg-red-600 text-[#0A1B3D] dark:text-white shadow-xl' : 'text-slate-500 dark:text-white/60 hover:text-red-600'" class="px-6 py-2.5 rounded-[20px] text-[10px] font-black uppercase tracking-widest transition-all duration-300 flex items-center gap-2"><i data-lucide="layers" class="w-3.5 h-3.5"></i> Sumber Media</button>
                </div>

                <template x-if="sosmedView === 'sumber'">
                    <button @click="openSourceModal()" class="bg-[#0A1B3D] text-white px-6 py-3 rounded-2xl font-black text-[10px] uppercase hover:bg-red-600 hover:text-white transition-all flex items-center gap-2 shadow-lg group"><i data-lucide="plus-circle" class="w-4 h-4 group-hover:rotate-90 transition-transform"></i> Tambah Sumber</button>
                </template>
            </div>
        </div>

        <template x-if="sosmedView === 'trending'">
            <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <template x-for="(trend, idx) in paginatedTrendingItems" :key="trend.id || idx">
                    <div class="bg-white dark:bg-slate-800 p-6 rounded-[40px] border border-slate-100 dark:border-slate-800 group hover:shadow-2xl transition-all duration-500">
                        <div class="relative h-48 rounded-[30px] overflow-hidden mb-6 shadow-lg">
                            <template x-if="getItemImage(trend)">
                                <img :src="getItemImage(trend)" loading="lazy" decoding="async" @click="window.open(trend.url || (trend.videoId ? ('https://www.youtube.com/watch?v='+trend.videoId) : '#'), '_blank')" alt="thumbnail" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 cursor-pointer">
                            </template>
                            <template x-if="!getItemImage(trend)">
                                <div class="w-full h-full flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-500">Tidak ada gambar</div>
                            </template>
                            <template x-if="(trend.type || '').toLowerCase() === 'youtube' && (trend.videoId || trend.url)"><div class="absolute inset-0 flex items-center justify-center pointer-events-none"><div class="w-14 h-14 bg-black/50 rounded-full flex items-center justify-center"><svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 5v14l11-7-11-7z" fill="currentColor"/></svg></div></div></template>
                            <div class="absolute top-4 left-4 flex items-center gap-2">
                                <span :class="(trend.type || '').toLowerCase() === 'youtube' ? 'px-3 py-1 bg-red-600 text-white' : 'px-3 py-1 bg-blue-600 text-white'" class="text-[9px] font-black rounded-lg uppercase tracking-widest" x-text="(trend.type || '').toUpperCase() || 'RSS'"></span>
                                <span class="px-3 py-1 bg-[#001f3f] text-white text-[9px] font-black rounded-lg uppercase tracking-widest" x-text="trend.source || (trend.platform || 'Sosmed')"></span>
                                <template x-if="trend._isNew"><span class="px-2 py-0.5 bg-green-600 text-white text-[9px] font-black rounded-lg uppercase tracking-widest">BARU</span></template>
                                <template x-if="trend._isAdded"><span class="px-2 py-0.5 bg-slate-800 text-white text-[9px] font-black rounded-lg uppercase tracking-widest">DITAMBAHKAN</span></template>
                            </div>
                        </div>

                        <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white italic leading-tight mb-4 group-hover:text-red-600 transition-colors line-clamp-2" x-text="trend.title || trend.caption"></h3>
                        <p class="text-slate-500 dark:text-slate-400 text-sm italic line-clamp-2 mb-6" x-text="trend.excerpt || trend.caption"></p>

                        <template x-if="trend.url"><a :href="trend.url" target="_blank" class="text-[10px] text-blue-500 font-bold hover:underline mb-4 block italic">Lihat Sumber Berita →</a></template>

                        <div class="flex gap-2 border-t border-slate-50 dark:border-slate-700 pt-6">
                            <button @click="openPreview(trend)" class="flex-1 py-3 bg-slate-100 dark:bg-slate-700 rounded-xl font-black text-[10px] uppercase hover:bg-blue-600 hover:text-white transition-all">LIHAT WARTA</button>
                            <div class="text-xs text-slate-400 italic self-center"> <span x-text="new Date(trend.published_at || trend.created_at || Date.now()).toLocaleString()"></span></div>
                        </div>
                    </div>
                </template>
            </div>
            <div x-show="totalItems > 0" class="mt-6 flex items-center justify-between gap-4">
                <div class="text-xs font-semibold text-slate-500">
                    Menampilkan
                    <span x-text="pageStart"></span>
                    -
                    <span x-text="pageEnd"></span>
                    dari
                    <span x-text="totalItems"></span>
                    data
                    <span x-text="activePlatform.toUpperCase()"></span>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="prevTrendingPage()"
                        :disabled="currentPage <= 1"
                        class="h-9 w-9 rounded-full bg-white shadow disabled:opacity-40 disabled:cursor-not-allowed">
                        ←
                    </button>

                    <div class="text-xs font-bold text-slate-600">
                        Halaman
                        <span x-text="currentPage"></span>
                        /
                        <span x-text="totalPages"></span>
                    </div>

                    <button
                        type="button"
                        @click="nextTrendingPage()"
                        :disabled="currentPage >= totalPages"
                        class="h-9 w-9 rounded-full bg-white shadow disabled:opacity-40 disabled:cursor-not-allowed">
                        →
                    </button>
                </div>
            </div>
            <div x-show="filteredTrendingItems.length === 0" class="py-20 text-center">
                <i data-lucide="search-x" class="w-16 h-16 text-slate-300 mx-auto mb-4"></i>
                <p class="text-slate-500 font-bold italic">Belum ada data trending untuk platform ini.</p>
            </div>
            </div>
        </template>

        <template x-if="sosmedView === 'sumber'">
            <div class="bg-white dark:bg-slate-900/50 backdrop-blur-md rounded-[40px] border border-slate-100 dark:border-white/5 overflow-hidden shadow-2xl" data-aos="fade-up">
                <div class="overflow-x-auto">
                    <table class="w-full table-auto">
                        <thead>
                            <tr class="bg-slate-50 dark:bg-white/5 text-left">
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Media Name</th>
                                <th class="px-6 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Platform</th>
                                <th class="px-6 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest">Identifier</th>
                                <th class="px-8 py-6 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center w-28">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-white/5">
                            <template x-for="ms in mediaSources" :key="ms.id">
                                <tr class="hover:bg-slate-50/50 dark:hover:bg-white/5 transition-colors group">
                                    <td class="px-8 py-5">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center font-black text-[#0A1B3D] dark:text-white flex-shrink-0" x-text="ms.name.charAt(0)"></div>
                                            <div class="truncate max-w-[150px] md:max-w-xs">
                                                <div class="font-black text-[#0A1B3D] dark:text-white italic truncate" x-text="ms.name"></div>
                                                <template x-if="ms.verified"><div class="flex items-center gap-1 text-[9px] text-blue-500 font-bold uppercase mt-0.5"><i data-lucide="badge-check" class="w-3 h-3"></i> Verified</div></template>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-center"><span :class="ms.platform === 'YouTube' ? 'text-red-600 bg-red-50 dark:bg-red-900/20' : 'text-purple-600 bg-purple-50 dark:bg-purple-900/20'" class="px-3 py-1 rounded-lg text-[9px] font-black uppercase inline-block" x-text="ms.platform"></span></td>
                                    <td class="px-6 py-5"><div class="font-mono text-[11px] text-slate-500 dark:text-slate-400 max-w-[200px] truncate" x-text="ms.identifier"></div></td>
                                    <td class="px-8 py-5">
                                        <div class="flex items-center justify-center gap-2">
                                            <button @click="editMediaSource(ms)" class="p-2.5 bg-green-50 dark:bg-green-900/20 text-green-600 rounded-xl hover:bg-green-600 hover:text-white transition-all transform active:scale-95 shadow-sm" title="Edit"><i data-lucide="edit-3" class="w-4 h-4 text-green-600"></i></button>
                                            <button @click="deleteMediaSource(ms)" class="p-2.5 bg-red-50 dark:bg-red-900/30 text-red-600 rounded-xl hover:bg-red-600 hover:text-white transition-all transform active:scale-95 shadow-sm" title="Hapus"><i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <template x-if="mediaSources.length === 0">
                    <div class="py-12 text-center">
                        <i data-lucide="database-zap" class="w-12 h-12 text-slate-200 mx-auto mb-3"></i>
                        <p class="text-slate-400 text-sm italic font-medium">Belum ada sumber media terdaftar.</p>
                    </div>
                </template>
            </div>
        </template>
    </div>

    <!-- Preview modal for trending item -->
    <div x-show="previewModalOpen" class="fixed inset-0 z-[130] flex items-center justify-center p-4" x-cloak>
        <div @click="previewModalOpen = false" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-2xl max-h-[85vh] rounded-[30px] shadow-2xl overflow-hidden border border-slate-200 dark:border-slate-800 animate-modal-enter flex flex-col">
            <div class="p-6 pb-4 border-b border-slate-100 dark:border-slate-800 flex-shrink-0">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-black" x-text="previewTrend ? (previewTrend.title || previewTrend.caption) : ''"></h3>
                        <p class="text-sm text-slate-500 mt-1" x-text="previewTrend ? (previewTrend.source || previewTrend.platform) : ''"></p>
                    </div>
                    <button @click="previewModalOpen = false" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-red-600 transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
                </div>
            </div>

            <div class="p-6 overflow-y-auto flex-1 preview-scroll">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-1">
                        <template x-if="getItemImage(previewTrend)">
                            <img :src="getItemImage(previewTrend)" loading="lazy" decoding="async" class="w-full h-40 object-cover rounded-lg" />
                        </template>
                        <template x-if="!getItemImage(previewTrend)">
                            <div class="w-full h-40 flex items-center justify-center bg-slate-100 dark:bg-slate-800 text-slate-500 rounded-lg">Tidak ada gambar</div>
                        </template>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-slate-700 dark:text-slate-300 mb-4 whitespace-pre-line break-words leading-relaxed max-h-[320px] overflow-y-auto pr-2 preview-scroll" x-text="previewTrend ? (previewTrend.excerpt || previewTrend.caption) : ''"></p>
                        <div class="flex items-center gap-3 mb-4">
                            <span :class="(previewTrend && (previewTrend.type || '').toLowerCase() === 'youtube') ? 'px-3 py-1 bg-red-600 text-white' : 'px-3 py-1 bg-blue-600 text-white'" class="text-[10px] font-black rounded-lg uppercase tracking-widest" x-text="previewTrend ? ((previewTrend.type || '').toUpperCase() || 'RSS') : ''"></span>
                            <span class="px-2 py-1 bg-[#001f3f] text-white text-[10px] font-black uppercase rounded" x-text="previewTrend ? (previewTrend.source || previewTrend.platform) : ''"></span>
                        </div>

                        <div class="flex gap-3">
                            <button @click="pullFromPreview()" :disabled="loadingPull" class="px-6 py-3 bg-[#0A1B3D] text-white rounded-xl font-black disabled:opacity-50 flex items-center gap-3">
                                <template x-if="loadingPull"><svg class="w-4 h-4 animate-spin text-white" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg></template>
                                <span x-text="loadingPull ? 'Memproses...' : 'TARIK KE REDAKSI'"></span>
                            </button>
                            <a :href="previewTrend ? previewTrend.url : '#'" target="_blank" class="px-6 py-3 rounded-xl bg-slate-100 font-black">Buka Sumber</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="deleteModalOpen" class="fixed inset-0 z-[115] flex items-center justify-center p-4" x-cloak>
        <div @click="cancelDeleteMediaSource()" class="fixed inset-0 bg-black/50"></div>
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-md rounded-[20px] shadow-2xl p-6 border border-white/10">
            <h3 class="text-lg font-black mb-2">Konfirmasi Hapus</h3>
            <p class="text-sm text-slate-600 dark:text-slate-300">Hapus sumber "<span x-text="deleteTarget ? deleteTarget.name : ''"></span>"? Aksi ini tidak dapat dibatalkan.</p>
            <div class="mt-6 flex justify-end gap-3">
                <button @click="cancelDeleteMediaSource()" class="px-4 py-2 rounded-lg bg-slate-100 dark:bg-slate-800 font-bold">Batal</button>
                <button @click="performDeleteMediaSource()" class="px-4 py-2 rounded-lg bg-red-600 text-white font-bold">Hapus</button>
            </div>
        </div>
    </div>

    <div x-show="sourceModalOpen" class="fixed inset-0 z-[110] flex items-center justify-center p-4 overflow-y-auto" x-cloak>
        <div @click="sourceModalOpen = false" class="fixed inset-0 bg-[#0A1B3D]/90 backdrop-blur-2xl transition-opacity"></div>
        <div class="relative bg-white dark:bg-slate-900 w-full max-w-lg rounded-[50px] shadow-2xl overflow-hidden border border-white/10 animate-modal-enter my-auto">
            <div class="sticky top-0 z-10 p-6 bg-gradient-to-r from-[#0A1B3D] to-[#2B3674] text-white flex justify-between items-center">
                <div>
                    <h3 class="text-2xl font-black uppercase italic tracking-tighter" x-text="msForm.id ? 'Edit Sumber' : 'Tambah Sumber'"></h3>
                    <p class="text-white/60 text-sm">Kelola sumber media untuk monitoring</p>
                </div>
                <button @click="sourceModalOpen = false" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center hover:bg-red-600 transition-colors"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>

            <form @submit.prevent="saveMediaSource()" class="p-6 space-y-4">
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Nama Media</label>
                    <input type="text" x-model="msForm.name" placeholder="Contoh: BengkuluPost" class="w-full px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-800 border-none font-medium dark:text-white">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Platform</label>
                        <select x-model="msForm.platform" class="w-full px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-800 border-none font-medium dark:text-white">
                            <option value="YouTube">YouTube</option>
                            <option value="RSS">RSS</option>
                            <option value="Instagram">Instagram</option>
                            <option value="Facebook">Facebook</option>
                        </select>
                    </div>

                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase ml-2">Identifier (channelId / feed URL)</label>
                        <input type="text" x-model="msForm.identifier" placeholder="UCxxxx... or https://..." class="w-full px-4 py-3 rounded-lg bg-slate-50 dark:bg-slate-800 border-none font-mono text-xs dark:text-white">
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" id="ms-verified" x-model="msForm.verified" class="w-4 h-4" />
                    <label for="ms-verified" class="text-sm font-medium text-slate-600 dark:text-slate-300">Verified source</label>
                </div>

                <div class="flex justify-end gap-3 mt-4">
                    <button type="button" @click="sourceModalOpen = false" class="px-6 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 font-black">Batal</button>
                    <button type="submit" class="px-6 py-2 rounded-xl bg-[#0A1B3D] text-white font-black">Simpan Sumber</button>
                </div>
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
    function sosmedManager() {
        const getCsrf = () => document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        return {
            searchQuery: '',
            activePlatform: 'youtube',
            currentPageByPlatform: { youtube: 1, rss: 1, instagram: 1, facebook: 1 },
            pageSize: 10,
            previewModalOpen: false,
            previewTrend: null,
            loadingPull: false,
            seenTrendingIds: new Set(),
            addedTrendingIds: new Set(),
            trendingSosmed: [],
            liveIntervalId: null,
            livePolling: false,
            isLoadingLive: false,
            liveIntervalSeconds: 300,
            sosmedView: 'trending',
            mediaSources: [],
            groupedTrending: { youtube: [], rss: [], instagram: [], facebook: [] },
            triedNoMedia: false,
            msForm: { id: null, platform: 'YouTube', identifier: '', name: '', verified: false },
            sourceModalOpen: false,
            deleteModalOpen: false,
            deleteTarget: null,
            toasts: [],

            get activeTrendingItems() {
                if (this.activePlatform === 'youtube') return this.groupedTrending.youtube || [];
                if (this.activePlatform === 'rss') return this.groupedTrending.rss || [];
                if (this.activePlatform === 'instagram') return this.groupedTrending.instagram || [];
                if (this.activePlatform === 'facebook') return this.groupedTrending.facebook || [];
                return this.groupedTrending.youtube || [];
            },

            getItemImage(item) {
                try {
                    const src = (item && (item.thumbnail || item.img || item.image || item.media_thumbnail)) || '';
                    if (!src) return '';
                    let s = src.toString().trim();
                    if (!s) return '';
                    if (s.includes('placeholder.png')) return '';
                    if (s.includes('facebook.com/photo.php')) return '';
                    if (s.includes('/posts/')) return '';
                    if (s.startsWith('{')) {
                        try {
                            const parsed = JSON.parse(s);
                            s = parsed?.uri || parsed?.url || parsed?.src || '';
                        } catch (e) { return ''; }
                    }
                    if (!s) return '';
                    if (s.includes('placeholder.png')) return '';
                    if (s.includes('facebook.com/photo.php')) return '';
                    if (s.includes('/posts/')) return '';
                    if (s.startsWith('http')) return s;
                    return '/storage/' + s;
                } catch (e) { return ''; }
            },

            get filteredTrendingItems() {
                const q = (this.searchQuery || '').toLowerCase();
                return (this.activeTrendingItems || []).filter(t => {
                    const hay = `${t.title || ''} ${t.caption || ''} ${t.excerpt || ''} ${t.source || ''} ${t.platform || ''}`.toLowerCase();
                    return hay.includes(q);
                });
            },

            get currentPage() {
                return this.currentPageByPlatform[this.activePlatform] || 1;
            },

            get totalItems() {
                return (this.filteredTrendingItems || []).length;
            },

            get totalPages() {
                return Math.max(1, Math.ceil(this.totalItems / this.pageSize));
            },

            get paginatedTrendingItems() {
                const page = this.currentPage;
                const start = (page - 1) * this.pageSize;
                return (this.filteredTrendingItems || []).slice(start, start + this.pageSize);
            },

            get pageStart() {
                if (this.totalItems === 0) return 0;
                return ((this.currentPage - 1) * this.pageSize) + 1;
            },

            get pageEnd() {
                return Math.min(this.currentPage * this.pageSize, this.totalItems);
            },

            get platformCounts() {
                return {
                    youtube: (this.groupedTrending.youtube || []).length,
                    rss: (this.groupedTrending.rss || []).length,
                    instagram: (this.groupedTrending.instagram || []).length,
                    facebook: (this.groupedTrending.facebook || []).length,
                };
            },

            addToast(message) {
                const id = Date.now(); this.toasts.push({ id, message, type: 'success' });
                setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3000);
            },

            loadSeenTrending() {
                try { const raw = localStorage.getItem('seenTrendingIds'); const arr = raw ? JSON.parse(raw) : []; this.seenTrendingIds = new Set(Array.isArray(arr) ? arr : []); } catch (e) { this.seenTrendingIds = new Set(); }
            },

            loadAddedTrending() {
                try { const raw = localStorage.getItem('addedTrendingIds'); const arr = raw ? JSON.parse(raw) : []; this.addedTrendingIds = new Set(Array.isArray(arr) ? arr : []); } catch (e) { this.addedTrendingIds = new Set(); }
            },

            saveAddedTrending() { try { localStorage.setItem('addedTrendingIds', JSON.stringify(Array.from(this.addedTrendingIds))); } catch(e){} },
            saveSeenTrending() { try { localStorage.setItem('seenTrendingIds', JSON.stringify(Array.from(this.seenTrendingIds))); } catch(e){} },

            getIdForTrend(trend) { return (trend.id || trend.videoId || trend.url || trend.title || '').toString(); },

            markSeenForTrend(trend) { try { const id = this.getIdForTrend(trend); if (!id) return; this.seenTrendingIds.add(id); this.saveSeenTrending(); } catch(e){} },
            markAddedForTrend(trend) { try { const id = this.getIdForTrend(trend); if (!id) return; this.addedTrendingIds.add(id); this.saveAddedTrending(); } catch(e){} },

            async loadMediaSources() {
                try { const res = await fetch('/admin/berita/mediasources'); if (res.ok) { this.mediaSources = await res.json(); this.triedNoMedia = false; this.$nextTick(() => lucide.createIcons()); } } catch(e){}
            },

            resetMsForm() { this.msForm = { id: null, platform: 'YouTube', identifier: '', name: '', verified: false }; },
            openSourceModal() { this.resetMsForm(); this.sourceModalOpen = true; this.$nextTick(() => lucide.createIcons()); },

            async saveMediaSource() {
                try {
                    const url = this.msForm.id ? `/admin/berita/mediasources/${this.msForm.id}` : '/admin/berita/mediasources';
                    const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Content-Type': 'application/json' }, body: JSON.stringify(this.msForm) });
                    if (res.ok) { this.addToast('Sumber tersimpan'); this.resetMsForm(); await this.loadMediaSources(); this.sosmedView = 'sumber'; this.sourceModalOpen = false; this.$nextTick(() => lucide.createIcons()); } else { alert('Gagal menyimpan sumber'); }
                } catch (e) { console.error(e); alert('Kesalahan jaringan'); }
            },

            editMediaSource(ms) { this.msForm = { id: ms.id, platform: ms.platform, identifier: ms.identifier, name: ms.name, verified: !!ms.verified }; this.sosmedView = 'sumber'; this.sourceModalOpen = true; this.$nextTick(() => lucide.createIcons()); },

            deleteMediaSource(ms) { this.deleteTarget = ms; this.deleteModalOpen = true; },

            async performDeleteMediaSource() {
                if (!this.deleteTarget) return; try { const res = await fetch(`/admin/berita/mediasources/${this.deleteTarget.id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': getCsrf() } }); if (res.ok) { this.addToast('Sumber dihapus'); this.deleteModalOpen = false; this.deleteTarget = null; await this.loadMediaSources(); } else { alert('Gagal menghapus sumber'); } } catch (e) { console.error(e); alert('Kesalahan jaringan'); }
            },

            cancelDeleteMediaSource() { this.deleteModalOpen = false; this.deleteTarget = null; },

            startLivePolling() { if (this.livePolling) return; this.livePolling = true; this.loadLiveTrending(true); this.liveIntervalId = setInterval(() => { this.loadLiveTrending(true); }, this.liveIntervalSeconds * 1000); },
            stopLivePolling() { this.livePolling = false; if (this.liveIntervalId) { clearInterval(this.liveIntervalId); this.liveIntervalId = null; } },

            async refreshTrending(options = {}) {
                try {
                    const media = (this.mediaSources || []).flatMap(ms => [ms.identifier, ms.name]).filter(Boolean);
                    const body = Object.assign({ keyword: this.searchQuery || null, media }, options || {});
                    const res = await fetch('/admin/berita/trending/refresh', { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
                    if (res.ok) { const payload = await res.json(); const data = payload.data || payload || []; this.trendingSosmed = (Array.isArray(data) ? data : (data ? [data] : [])).map(t => { const item = Object.assign({}, t); item.title = item.title || item.caption || item.headline || item.name || ''; item.url = item.url || item.link || item.permalink || ''; try { const u = (item.url||'').toString(); const m = u.match(/(?:v=|youtu\.be\/)([^&?#]+)/); if (m && m[1]) item.videoId = item.videoId || m[1]; } catch(e){} item.type = (item.videoId ? 'youtube' : (item.type || 'rss')); item.thumbnail = item.thumbnail || item.thumb || item.image || item.img || item.media_thumbnail || ''; try { const idKey = this.getIdForTrend(item); item._idKey = idKey; item._isNew = idKey ? !this.seenTrendingIds.has(idKey) : false; item._isAdded = idKey ? (!!this.addedTrendingIds.has(idKey) || !!item.added || !!item.added_to_redaksi || !!item.added_to_berita || !!item.berita_id || !!item.inserted) : (!!item.added || !!item.added_to_redaksi || !!item.added_to_berita || !!item.berita_id || !!item.inserted); } catch(e){ item._isNew = false; } return item; }); this.$nextTick(() => lucide.createIcons()); this.addToast('Trending berhasil diperbarui'); } else { alert('Gagal memuat trending'); }
                } catch (e) { console.error(e); alert('Terjadi kesalahan jaringan saat memuat trending'); }
            },

            async loadLiveTrending(silent = false, options = {}) {
                if (this.isLoadingLive) return; // prevent overlapping requests
                this.isLoadingLive = true;
                try {
                    const media = (this.mediaSources || []).flatMap(ms => [ms.identifier, ms.name]).filter(Boolean);
                    const body = Object.assign({ keyword: this.searchQuery || null, media }, options || {});
                    const res = await fetch('/admin/berita/trending/live', { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
                    if (res.ok) {
                        const payload = await res.json();

                        // FACEBOOK debug: show provider debug_sources for Facebook
                        try {
                            console.log(
                                'FACEBOOK DEBUG',
                                (payload.meta?.debug_sources || []).filter(s => (s.platform || '').toLowerCase() === 'facebook')
                            );
                        } catch (e) { /* ignore */ }

                        // Additional FB RAW SAMPLE JSON for easy copy/paste debugging
                        try {
                            const fbDebug = (payload.meta?.debug_sources || [])
                                .filter(s => (s.platform || '').toLowerCase() === 'facebook')
                                .map(s => ({
                                    name: s.name,
                                    identifier: s.identifier,
                                    raw_count: s.raw_count,
                                    normalized_count: s.normalized_count,
                                    http_status: s.http_status,
                                    extracted_path: s.extracted_path,
                                    sample_normalized: s.sample || null,
                                    raw_sample_0: s.raw_sample_preview?.[0] || null,
                                    details: s.raw_sample_preview?.[0]?.details || null,
                                    reactions: s.raw_sample_preview?.[0]?.reactions || null,
                                    values: s.raw_sample_preview?.[0]?.values || null,
                                    attachments: s.raw_sample_preview?.[0]?.attachments || null,
                                    top_comments: s.raw_sample_preview?.[0]?.top_comments || null,
                                    attached_post: s.raw_sample_preview?.[0]?.attached_post || null
                                }));
                            console.log('FB RAW SAMPLE JSON');
                            console.log(JSON.stringify(fbDebug, null, 2));
                        } catch (e) { /* ignore */ }
                        const data = payload.data || payload || [];
                        // set global list and groups coming from backend (already sorted)
                        this.trendingSosmed = Array.isArray(data) ? data : (data ? [data] : []);
                        const groups = payload.groups || {};
                        this.groupedTrending = {
                            youtube: Array.isArray(groups.youtube) ? groups.youtube : (groups.youtube ? [groups.youtube] : []),
                            rss: Array.isArray(groups.rss) ? groups.rss : (groups.rss ? [groups.rss] : []),
                            instagram: Array.isArray(groups.instagram) ? groups.instagram : (groups.instagram ? [groups.instagram] : []),
                            facebook: Array.isArray(groups.facebook) ? groups.facebook : (groups.facebook ? [groups.facebook] : []),
                        };
                        // debug pagination state for UI verification
                        try { console.debug('[sosmed] pagination_debug', {
                            activePlatform: this.activePlatform,
                            counts: { youtube: (this.groupedTrending.youtube||[]).length, rss: (this.groupedTrending.rss||[]).length, instagram: (this.groupedTrending.instagram||[]).length, facebook: (this.groupedTrending.facebook||[]).length },
                            filtered: (this.filteredTrendingItems||[]).length,
                            totalItems: this.totalItems,
                            currentPage: this.currentPage,
                            pageStart: this.pageStart,
                            pageEnd: this.pageEnd,
                            totalPages: this.totalPages
                        }); } catch(e) {}
                        // normalize minimal fallback fields for UI but do not sort
                        this.trendingSosmed = (this.trendingSosmed || []).map((t) => { const item = Object.assign({}, t); item.title = item.title || item.caption || item.headline || item.name || ''; item.url = item.url || item.link || item.permalink || ''; try { const u = (item.url||'').toString(); const m = u.match(/(?:v=|youtu\.be\/)([^&?#]+)/); if (m && m[1]) item.videoId = item.videoId || m[1]; } catch(e){} item.type = (item.videoId ? 'youtube' : (item.type || 'rss')); item.thumbnail = item.thumbnail || item.thumb || item.image || item.img || item.media_thumbnail || ''; try { const idKey = this.getIdForTrend(item); item._idKey = idKey; item._isNew = idKey ? !this.seenTrendingIds.has(idKey) : false; item._isAdded = idKey ? !!this.addedTrendingIds.has(idKey) : false; } catch(e){ item._isNew = false; } return item; });
                        this.$nextTick(() => lucide.createIcons()); if (!silent) this.addToast('Live trending berhasil dimuat');
                        if (!this.triedNoMedia && (this.mediaSources || []).length > 1) {
                            try {
                                const sources = Array.from(new Set((this.trendingSosmed || []).map(t => (t.source || t.platform || 'unknown'))));
                                if (sources.length <= 1 && (media || []).length > 0) {
                                    this.triedNoMedia = true;
                                    const body2 = Object.assign({ keyword: this.searchQuery || null }, options || {});
                                    const res2 = await fetch('/admin/berita/trending/live', { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf(), 'Content-Type': 'application/json' }, body: JSON.stringify(body2) });
                                    if (res2.ok) {
                                        const payload2 = await res2.json(); const data2 = payload2.data || payload2 || []; this.trendingSosmed = Array.isArray(data2) ? data2 : (data2 ? [data2] : []); this.$nextTick(() => lucide.createIcons());
                                    }
                                }
                            } catch(e){}
                        }
                    } else { if (!silent) alert('Gagal memuat live trending'); }
                } catch(e) { console.error(e); if (!silent) alert('Terjadi kesalahan jaringan saat memuat live trending'); } finally { this.isLoadingLive = false; }
            },

            selectTrending() { this.sosmedView = 'trending'; this.loadLiveTrending(false, { max_per_channel: 12, max_items_per_feed: 20 }); },

            // backward-compatible methods
            goPrevPage() { this.prevTrendingPage(); },
            goNextPage() { this.nextTrendingPage(); },

            prevTrendingPage() {
                const page = this.currentPageByPlatform[this.activePlatform] || 1;
                if (page > 1) {
                    this.currentPageByPlatform[this.activePlatform] = page - 1;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            nextTrendingPage() {
                const page = this.currentPageByPlatform[this.activePlatform] || 1;
                if (page < this.totalPages) {
                    this.currentPageByPlatform[this.activePlatform] = page + 1;
                    this.$nextTick(() => lucide.createIcons());
                }
            },

            resetTrendingPage(platform = null) {
                const p = platform || this.activePlatform || 'youtube';
                this.currentPageByPlatform[p] = 1;
                this.$nextTick(() => lucide.createIcons());
            },

            setPlatform(platform) {
                this.activePlatform = platform;
                if (!this.currentPageByPlatform[platform]) this.currentPageByPlatform[platform] = 1;
                this.$nextTick(() => lucide.createIcons());
            },

            openPreview(trend) {
                this.previewTrend = trend; this.previewModalOpen = true; this.$nextTick(() => lucide.createIcons()); try { this.markSeenForTrend(trend); const idKey = this.getIdForTrend(trend); if (idKey) { this.trendingSosmed = (this.trendingSosmed || []).map(it => { if ((it._idKey || this.getIdForTrend(it)) == idKey) it._isNew = false; return it; }); } if (this.previewTrend) this.previewTrend._isNew = false; } catch(e){}
            },

            async pullFromPreview() {
                if (!this.previewTrend) return; const trend = this.previewTrend; this.loadingPull = true;
                try {
                    const fd = new FormData(); fd.append('title', trend.title || trend.caption || ''); fd.append('category', 'TRENDING NEWS'); fd.append('excerpt', trend.excerpt || trend.caption || ''); fd.append('author', trend.source || trend.platform || ''); fd.append('date', new Date().toISOString()); fd.append('url', trend.url || ''); fd.append('status', 'published'); if (trend.thumbnail || trend.img) fd.append('img', trend.thumbnail || trend.img); fd.append('source_type', 'trending'); fd.append('source_platform', (trend.type || '').toLowerCase()); fd.append('media_source', trend.source || trend.platform || '');
                    const res = await fetch('/admin/berita/store', { method: 'POST', headers: { 'X-CSRF-TOKEN': getCsrf() }, body: fd });
                    if (res.ok) {
                        const payload = await res.json(); const berita = payload.data || payload; this.addToast('Berita trending berhasil ditambahkan'); try { this.markSeenForTrend(trend); this.markAddedForTrend(trend); } catch(e){} const idKey2 = this.getIdForTrend(trend); if (idKey2) { this.trendingSosmed = (this.trendingSosmed || []).map(it => { if ((it._idKey || this.getIdForTrend(it)) == idKey2) { it._isNew = false; it._isAdded = true; } return it; }); }
                    } else { alert('Gagal menarik berita ke redaksi'); }
                } catch(e) { console.error(e); alert('Terjadi kesalahan saat menarik berita'); } finally { this.loadingPull = false; this.previewModalOpen = false; }
            },

            init() {
                AOS.init({ duration: 800 }); lucide.createIcons(); this.loadSeenTrending(); this.loadAddedTrending(); this.loadMediaSources(); // start live
                // watch searchQuery to reset pagination for active platform
                try { this.$watch && this.$watch('searchQuery', () => { this.currentPageByPlatform[this.activePlatform] = 1; }); } catch(e){}
                this.startLivePolling();
            }
        }
    }
</script>
@endpush

<style>
    [x-cloak] { display: none !important; }
    @keyframes modal-enter { from { opacity: 0; transform: scale(0.9) translateY(30px); } to { opacity: 1; transform: scale(1) translateY(0); } }
    .animate-modal-enter { animation: modal-enter 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
    .overflow-y-auto::-webkit-scrollbar { width: 6px; }
    .overflow-y-auto::-webkit-scrollbar-track { background: transparent; }
    .overflow-y-auto::-webkit-scrollbar-thumb { background: #DC2626; border-radius: 10px; }
    .preview-scroll::-webkit-scrollbar { width: 6px; }
    .preview-scroll::-webkit-scrollbar-track { background: transparent; }
    .preview-scroll::-webkit-scrollbar-thumb { background: #DC2626; border-radius: 10px; }
</style>

@endsection
