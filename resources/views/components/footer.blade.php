<footer class="relative bg-[#020617] text-slate-400 pt-24 pb-12 overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-30"></div>
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-600/10 rounded-full blur-[100px]"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-indigo-600/10 rounded-full blur-[100px]"></div>
    
    <div class="container mx-auto px-6 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16">
            
            <div class="lg:col-span-4" data-aos="fade-up">
                <a href="{{ url('/') }}" class="flex items-center gap-4 mb-8 group">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white shadow-lg shadow-blue-500/20 group-hover:scale-105 transition-transform duration-500">
                        <span class="font-black text-2xl">B</span>
                    </div>
                    <div>
                        <h3 class="text-white font-black text-2xl tracking-tight leading-none uppercase">Smart City</h3>
                        <p class="text-blue-400 font-bold text-xs tracking-[0.2em] mt-1 uppercase">Bengkulu</p>
                    </div>
                </a>
                <p class="text-slate-400 leading-relaxed mb-8 max-w-sm text-sm">
                    Membangun ekosistem digital yang inklusif dan berkelanjutan untuk meningkatkan kualitas hidup masyarakat Kota Bengkulu melalui inovasi teknologi informasi.
                </p>
                <div class="flex gap-4">
                    @php
                        $socials = [
                            ['icon' => 'instagram', 'link' => '#', 'label' => 'Instagram'],
                            ['icon' => 'facebook', 'link' => '#', 'label' => 'Facebook'],
                            ['icon' => 'twitter', 'link' => '#', 'label' => 'Twitter'],
                        ];
                    @endphp
                    @foreach($socials as $social)
                        <a href="{{ $social['link'] }}" 
                           aria-label="{{ $social['label'] }}"
                           class="w-10 h-10 rounded-full bg-slate-800/50 flex items-center justify-center hover:bg-blue-600 hover:text-white transition-all border border-slate-700 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 group">
                            <i data-lucide="{{ $social['icon'] }}" class="w-4.5 h-4.5"></i>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-2" data-aos="fade-up" data-aos-delay="100">
                <h4 class="text-white font-bold mb-8 text-sm uppercase tracking-widest relative inline-block">
                    Navigasi
                    <span class="absolute -bottom-2 left-0 w-8 h-1 bg-blue-500 rounded-full"></span>
                </h4>
                <ul class="space-y-4">
                    @foreach([
                        ['label' => 'Beranda', 'path' => '/'],
                        ['label' => 'Profil', 'path' => '/profile'],
                        ['label' => 'Layanan', 'path' => '/layanan'],
                        ['label' => 'Galeri', 'path' => '/galeri'],
                        ['label' => 'Berita', 'path' => '/berita']
                    ] as $item)
                        <li>
                            <a href="{{ url($item['path']) }}" class="hover:text-blue-400 transition-colors flex items-center gap-2 group text-sm">
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5 text-blue-500 transform group-hover:translate-x-1 transition-transform"></i>
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-3" data-aos="fade-up" data-aos-delay="200">
                <h4 class="text-white font-bold mb-8 text-sm uppercase tracking-widest relative inline-block">
                    6 Dimensi
                    <span class="absolute -bottom-2 left-0 w-8 h-1 bg-blue-500 rounded-full"></span>
                </h4>
                <div class="grid grid-cols-1 gap-3">
                    @php
                        $footerDims = \App\Models\Dimensi::where('status', 'aktif')->orderBy('urutan')->get();
                    @endphp
                    @foreach($footerDims as $d)
                        <a href="{{ route('dimensi.detail', $d->id) }}" class="text-sm hover:text-blue-400 transition-colors flex items-center gap-2 group">
                            <div class="w-1.5 h-1.5 rounded-full bg-slate-700 group-hover:bg-blue-500 transition-colors"></div>
                            {{ $d->nama }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-3" data-aos="fade-up" data-aos-delay="300">
                <h4 class="text-white font-bold mb-8 text-sm uppercase tracking-widest relative inline-block">
                    Hubungi Kami
                    <span class="absolute -bottom-2 left-0 w-8 h-1 bg-blue-500 rounded-full"></span>
                </h4>
                <div class="space-y-5">
                    <div class="flex gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all shrink-0">
                            <i data-lucide="globe" class="w-5 h-5"></i>
                        </div>
                        <p class="text-xs leading-relaxed text-slate-400">Jl. S. Parman No. 1, Simpang Lima, Ratu Samban, Kota Bengkulu</p>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all shrink-0">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <p class="text-xs text-slate-400">kominfo@bengkulukota.go.id</p>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-10 h-10 rounded-xl bg-blue-500/10 flex items-center justify-center text-blue-500 group-hover:bg-blue-500 group-hover:text-white transition-all shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </div>
                        <p class="text-xs text-slate-400">(0736) 123 456</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="pt-8 border-t border-slate-800/50 flex flex-col md:flex-row justify-between items-center gap-6">
            <p class="text-[10px] font-medium tracking-wider text-center md:text-left uppercase text-slate-500">
                &copy; {{ date('Y') }}
                <a href="https://www.linkedin.com/in/khaylilla?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app"
                target="_blank"
                rel="noopener noreferrer"
                class="text-slate-400 hover:text-blue-400 transition-colors">
                    Khaylilla Shafaraly Irnanda
                </a>.
                Engineered for the future.
            </p>
            
            <div class="flex flex-wrap justify-center gap-6 text-[10px] uppercase tracking-widest font-bold">
                <a href="#" class="text-slate-500 hover:text-blue-400 transition-colors">Privacy Policy</a>
                <a href="#" class="text-slate-500 hover:text-blue-400 transition-colors">Terms of Service</a>
                
                <a href="{{ route('login') }}" class="flex items-center gap-2 text-slate-400 hover:text-blue-400 transition-all group">
                    <span class="w-1 h-1 rounded-full bg-blue-500 animate-pulse"></span>
                    Pengelola
                </a>
            </div>
        </div>
    </div>
</footer>