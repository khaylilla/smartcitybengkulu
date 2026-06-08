<header class="bg-white border-b border-slate-100 px-8 py-4 sticky top-0 z-40 transition-all duration-300">
    <div class="flex items-center justify-between">
        
        <div class="flex items-center gap-6">
            <button 
                @click="sidebarOpen = !sidebarOpen" 
                class="text-slate-600 hover:text-slate-900 transition-colors p-1"
            >
                <i x-show="sidebarOpen" data-lucide="x" class="w-6 h-6"></i>
                <i x-show="!sidebarOpen" data-lucide="menu" class="w-6 h-6"></i>
            </button>
            
            <div class="cursor-default">
                <h1 class="text-[40px] font-medium leading-tight tracking-tight">
                    <span class="text-[#2D3178]">Smart City</span> 
                    <span class="text-[#D31D33]">
                        @if(request()->routeIs('admin.dashboard'))
                                Dashboard
                            @elseif(request()->routeIs('admin.tentang'))
                                Tentang
                            @elseif(request()->routeIs('admin.dimensi'))
                                Dimensi
                            @elseif(request()->routeIs('admin.layanan') || request()->routeIs('admin.opd'))
                                Layanan & OPD
                            @elseif(request()->routeIs('admin.berita'))
                            Berita
                        @elseif(request()->routeIs('admin.galeri'))
                            Galeri
                        @else
                            Dashboard
                        @endif
                    </span>
                </h1>
                <p class="text-[13px] text-slate-400 mt-0.5 font-medium">
                    Kota Bengkulu • Real-time Monitoring
                </p>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right mr-1">
                <p class="text-[15px] font-bold text-[#1A1A1A] leading-none">Admin</p>
                <p class="text-[12px] text-slate-400 mt-1 font-medium">Diskominfo Kota Bengkulu</p>
            </div>
            
            <div class="w-14 h-14 rounded-full flex items-center justify-center text-white shadow-lg border-2 border-slate-200"
                style="background-color: #000080 !important;">
                <span class="font-black text-xl tracking-tighter text-white">AD</span>
            </div>
        </div>

    </div>
</header>