<div x-show="modalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
    <div @click="modalOpen = false" class="fixed inset-0 bg-[#0A1B3D]/80 backdrop-blur-md transition-opacity"></div>
    <div class="relative bg-white dark:bg-slate-900 w-full max-w-lg rounded-[40px] shadow-2xl overflow-hidden animate-in zoom-in duration-300">
        <div class="p-8 border-b border-slate-100 dark:border-white/5 flex justify-between items-center bg-slate-50/50 dark:bg-white/5">
            <h3 class="text-2xl font-black text-[#0A1B3D] dark:text-white uppercase italic" x-text="editMode ? 'Editor Redaksi' : 'Rilis Konten'"></h3>
            <button @click="modalOpen = false" class="text-slate-400 hover:text-red-500"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <div class="p-8 space-y-5">
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Headline Galeri</label>
                <input type="text" x-model="formData.judul" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Tipe</label>
                    <select x-model="formData.tipe" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white">
                        <option value="foto">Foto</option>
                        <option value="video">Video</option>
                    </select>
                </div>
                <div>
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Thumbnail (File atau URL)</label>
                    <div class="mt-2 flex gap-2 items-center">
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" x-model="formData.thumbnailType" value="url" class="form-radio">
                            <span class="text-sm font-bold">URL</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" x-model="formData.thumbnailType" value="file" class="form-radio">
                            <span class="text-sm font-bold">File</span>
                        </label>
                    </div>
                    <template x-if="formData.thumbnailType === 'url'">
                        <input type="text" x-model="formData.thumbnail" placeholder="https://..." class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white">
                    </template>
                    <template x-if="formData.thumbnailType === 'file'">
                        <input type="file" @change="handleFileUpload($event)" class="w-full px-6 py-2 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 text-sm">
                        <template x-if="formData.thumbnail">
                            <img :src="formData.thumbnail" class="mt-3 w-full h-32 object-cover rounded-lg" />
                        </template>
                    </template>
                </div>
            </div>
            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Deskripsi Narasi</label>
                <textarea x-model="formData.deskripsi" rows="3" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white"></textarea>
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Link URL (opsional)</label>
                <input type="text" x-model="formData.link" placeholder="https://example.com/" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white">
            </div>

            <div>
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-2">Tanggal Posting</label>
                <input type="date" x-model="formData.posting_date" class="w-full px-6 py-3 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold mt-2 dark:text-white">
            </div>
            <button type="button" @click="saveMedia()" class="w-full bg-[#0A1B3D] text-white py-5 rounded-[20px] font-black uppercase tracking-widest hover:bg-blue-600 transition-all shadow-xl">Publish Warta Galeri</button>
        </div>
    </div>
</div>

<div x-show="sourceModalOpen" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
    <div @click="sourceModalOpen = false; isEdit = false; editId = null" class="fixed inset-0 bg-[#0A1B3D]/80 backdrop-blur-md transition-opacity"></div>
    <div class="relative bg-white dark:bg-slate-900 w-full max-w-md rounded-[40px] shadow-2xl overflow-hidden animate-in zoom-in duration-300">
        <div class="p-8 bg-[#0A1B3D] text-white">
            <h3 class="text-xl font-black uppercase italic tracking-tighter" x-text="isEdit ? 'Edit Sumber Media' : 'Tambah Sumber Media'"></h3>
            <p class="text-white/60 text-xs mt-1">Gunakan RSS Feed atau YouTube Channel ID</p>
        </div>
        <div class="p-8 space-y-4">
            <select x-model="sourceForm.platform" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold dark:text-white">
                <option value="RSS">RSS Feed (Untuk Foto)</option>
                <option value="YouTube">YouTube Channel (Untuk Video)</option>
            </select>
            <input type="text" x-model="sourceForm.name" placeholder="Nama Sumber (Misal: Foto Antara)" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold dark:text-white">
            <input type="text" x-model="sourceForm.identifier" placeholder="URL RSS atau Channel ID" class="w-full px-6 py-4 rounded-2xl bg-slate-100 dark:bg-slate-800 border-none font-bold dark:text-white">
            <div class="flex items-center gap-3">
                <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="sourceForm.verified"> <span class="text-sm font-bold">Terverifikasi</span></label>
            </div>
            <button @click="saveMediaSource()" class="w-full bg-blue-600 text-white py-5 rounded-[20px] font-black uppercase tracking-widest hover:bg-blue-700 transition-all shadow-xl">Simpan Sumber</button>
        </div>
    </div>
</div>

<!-- Preview Modal for live items -->
<div x-show="previewModalOpen" class="fixed inset-0 z-[110] flex items-center justify-center p-4" x-cloak>
    <div @click="previewModalOpen = false" class="fixed inset-0 bg-black/50"></div>
    <div class="relative bg-white dark:bg-slate-900 w-full max-w-3xl rounded-[20px] shadow-2xl overflow-hidden animate-in zoom-in duration-300">
        <div class="p-6 border-b border-slate-100 dark:border-white/5 flex justify-between items-start bg-slate-50/50 dark:bg-white/5">
            <div>
                <h3 class="text-xl font-black text-[#0A1B3D] dark:text-white" x-text="previewItem ? previewItem.title || previewItem.judul : ''"></h3>
                <p class="text-sm text-slate-500" x-text="previewItem ? (previewItem.source || '') + ' • ' + (previewItem.published_at || '') : ''"></p>
            </div>
            <button @click="previewModalOpen = false" class="text-slate-400 hover:text-red-500"><i data-lucide="x" class="w-6 h-6"></i></button>
        </div>
        <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2">
                <template x-if="previewItem && previewItem.tipe === 'video'">
                    <div class="aspect-video">
                        <iframe :src="'https://www.youtube.com/embed/' + (previewItem.external_id || previewItem.externalId || '')" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                    </div>
                </template>
                <template x-if="previewItem && previewItem.tipe === 'foto'">
                    <img :src="previewItem.thumbnail || previewItem.img" class="w-full h-auto object-cover rounded-md" />
                </template>
                <div class="mt-4 text-slate-600" x-text="previewItem && (previewItem.description || previewItem.deskripsi || '')"></div>
            </div>
            <div class="md:col-span-1">
                <div class="bg-slate-50 p-4 rounded-lg">
                    <p class="text-xs text-slate-400 uppercase font-bold">Sumber</p>
                    <p class="font-semibold text-sm mt-2" x-text="previewItem ? previewItem.source : ''"></p>
                    <p class="text-xs text-slate-400 mt-4">Tanggal</p>
                    <p class="text-sm mt-1" x-text="previewItem ? previewItem.published_at : ''"></p>
                </div>
                <div class="mt-6">
                    <button @click="importToGaleri(previewItem)" class="w-full bg-[#0A1B3D] text-white py-3 rounded-lg font-black uppercase">Tarik ke Galeri</button>
                </div>
            </div>
        </div>
    </div>
</div>