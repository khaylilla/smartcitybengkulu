<aside :class="sidebarOpen ? 'w-80' : 'w-24'" 
       class="bg-[#2B3674] dark:bg-[#111827] text-white transition-all duration-500 ease-in-out flex-shrink-0 flex flex-col relative z-50 overflow-hidden min-h-screen border-r border-white/10 shadow-[20px_0_50px_rgba(0,0,0,0.2)]">
    
    <div class="absolute top-[-10%] right-[-10%] w-64 h-64 bg-blue-500/20 rounded-full blur-[80px] pointer-events-none"></div>
    <div class="absolute bottom-[-10%] left-[-10%] w-64 h-64 bg-indigo-600/20 rounded-full blur-[80px] pointer-events-none"></div>

    <div class="p-6 flex items-center gap-4 h-24 border-b border-white/10 relative z-10 backdrop-blur-md">
        <div class="min-w-[56px] h-14 bg-gradient-to-br from-white/20 to-white/5 backdrop-blur-2xl rounded-2xl flex items-center justify-center border border-white/30 shadow-xl">
            <i data-lucide="building-2" class="w-8 h-8 text-blue-300"></i>
        </div>
        <div x-show="sidebarOpen" x-transition class="whitespace-nowrap">
            <h2 class="font-black tracking-tight leading-none text-xl bg-clip-text text-transparent bg-gradient-to-r from-white to-white/70">SMART CITY</h2>
            <p class="text-[11px] text-blue-300/60 uppercase tracking-[0.3em] mt-1.5 font-black">Kota Bengkulu</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-8 space-y-3 relative z-10 overflow-y-auto overflow-x-hidden custom-scrollbar">
        @php
            $menus = [
                ['route' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                ['route' => 'admin.tentang',   'icon' => 'info',             'label' => 'Manajemen Tentang'],
                ['route' => 'admin.dimensi',   'icon' => 'layers',           'label' => 'Manajemen Dimensi'],
                ['route' => 'admin.layanan',   'icon' => 'rss',              'label' => 'Manajemen Layanan & OPD'],
                ['route' => 'admin.berita',    'icon' => 'newspaper',        'label' => 'Manajemen Berita'],
                // Ini menyambungkan ke halaman Manajemen Galeri yang baru
                        ['route' => 'admin.galeri',    'icon' => 'image',            'label' => 'Manajemen Galeri'],
                        ['route' => 'admin.useractivitylog', 'icon' => 'shield-alert', 'label' => 'User Activity Log'],
                        ['route' => 'admin.chatbot',   'icon' => 'message-square',   'label' => 'Manajemen Chatbot'],
            ];
        @endphp

        @foreach($menus as $menu)
            @php $isActive = request()->routeIs($menu['route']); @endphp

            <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}" 
               class="w-full flex items-center gap-5 px-5 py-4 rounded-2xl border transition-all duration-300 outline-none group relative overflow-hidden 
               {{ $isActive 
                  ? 'bg-white/15 border-white/20 text-white shadow-[0_10px_20px_-5px_rgba(0,0,0,0.3)] translate-x-2' 
                  : 'bg-transparent border-transparent text-white/50 hover:bg-white/5 hover:text-white hover:translate-x-1' 
               }}">
                
                @if($isActive)
                    <div class="absolute inset-0 bg-gradient-to-r from-blue-500/10 to-transparent"></div>
                @endif

                <i data-lucide="{{ $menu['icon'] }}" 
                   class="w-6 h-6 flex-shrink-0 transition-all duration-300 group-hover:scale-125 {{ $isActive ? 'text-blue-400' : '' }}"></i>
                
                <span x-show="sidebarOpen" x-transition class="font-bold text-base tracking-tight relative z-10">
                    {{ $menu['label'] }}
                </span>

                @if($isActive)
                    <div x-show="sidebarOpen" 
                         class="ml-auto w-2 h-2 bg-blue-400 rounded-full shadow-[0_0_12px_rgba(96,165,250,1)]"></div>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-white/10 relative z-20" x-data="{ profileOpen: false }">
        <div x-show="profileOpen && sidebarOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             @click.away="profileOpen = false"
             class="absolute bottom-24 left-4 right-4 bg-white rounded-3xl overflow-hidden shadow-2xl z-30" x-cloak>
            
            <div class="p-4 border-b border-slate-100 bg-slate-50/50">
                <p class="text-slate-900 font-black text-sm uppercase tracking-wider">Profil Admin</p>
            </div>

            <div class="flex flex-col">
                <a href="{{ Route::has('admin.activity') ? route('admin.activity') : '#' }}" 
                   class="flex items-center gap-3 px-5 py-4 text-slate-600 hover:bg-slate-50 transition-colors font-bold text-sm">
                    <i data-lucide="shield-alert" class="w-5 h-5 text-indigo-500"></i> Activity Log
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-5 py-4 text-red-500 hover:bg-red-50 transition-colors font-bold text-sm">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
                    </button>
                </form>
            </div>
        </div>

        <button @click="profileOpen = !profileOpen" 
                class="w-full p-4 bg-white/5 hover:bg-white/10 border border-white/10 rounded-[30px] transition-all duration-300 group flex items-center justify-between shadow-lg">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-gradient-to-tr from-blue-500 to-indigo-600 flex items-center justify-center font-black text-white shadow-inner border-2 border-white/20">
                    AD
                </div>
                <div x-show="sidebarOpen" x-transition class="text-left">
                    <p class="font-black text-sm text-white leading-tight">Admin</p>
                    <p class="text-[10px] text-blue-300/60 font-medium truncate max-w-[120px]">Diskominfo Kota Bengkulu</p>
                </div>
            </div>
            <i x-show="sidebarOpen" data-lucide="chevron-up" 
               class="w-5 h-5 text-white/50 transition-transform duration-300" 
               :class="profileOpen ? 'rotate-180' : ''"></i>
        </button>
    </div>
</aside>