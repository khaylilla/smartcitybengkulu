<nav 
    x-data="{
        isOpen: false,
        isScrolled: false,
    }"
    x-init="
        window.addEventListener('scroll', () => { isScrolled = window.scrollY > 50 });
    "
    :class="isScrolled 
        ? 'bg-white/95 dark:bg-[#031029]/95 backdrop-blur-xl shadow-lg py-3 border-b border-slate-200 dark:border-slate-800' 
        : 'bg-gradient-to-b from-white/40 via-white/20 to-transparent backdrop-blur-md py-6'"
    class="fixed top-0 left-0 right-0 z-50 transition-all duration-500"
>
    <div class="container mx-auto px-4 md:px-6">
        <div class="flex items-center justify-between">
            
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 flex items-center justify-center group-hover:scale-110 transition-all">
                    <img src="{{ asset('images/logo-bengkulu.png') }}" alt="Logo" class="w-full h-full object-contain" />
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-black leading-none tracking-tighter transition-colors dark:text-white"
                        :class="isScrolled ? 'text-[#0A1B3D]' : 'text-[#0A1B3D] drop-shadow-lg'">
                        SMART CITY
                    </span>
                    <span class="text-[10px] font-bold tracking-[0.3em] uppercase transition-colors"
                        :class="isScrolled ? 'text-red-500' : 'text-red-600 drop-shadow-md'">
                        Bengkulu
                    </span>
                </div>
            </a>

            <div class="hidden lg:flex items-center gap-10">
                <div class="flex items-center gap-8">
                    @php
                        $navLinks = [
                            ['name' => 'Beranda', 'href' => route('home'), 'sub' => null],
                            ['name' => 'Tentang', 'href' => '#', 'sub' => [
                                ['name' => 'Profile', 'href' => route('about') . '#profile'],
                                ['name' => 'Visi Misi', 'href' => route('about') . '#visi-misi'],
                            ]],
                            ['name' => 'Dimensi', 'href' => route('dimensi'), 'sub' => null],
                            ['name' => 'Layanan', 'href' => route('layanan'), 'sub' => null],
                            ['name' => 'Galeri', 'href' => route('galeri'), 'sub' => null],
                            ['name' => 'Berita', 'href' => route('berita'), 'sub' => null],
                        ];
                    @endphp

                    @foreach($navLinks as $link)
                        <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            @if($link['sub'])
                                <span class="text-sm font-bold transition-all relative flex items-center gap-1 py-2 cursor-pointer dark:text-slate-200"
                                    :class="isScrolled ? 'text-[#0A1B3D] hover:text-red-500' : 'text-[#0A1B3D] hover:text-red-600'">
                                    {{ $link['name'] }}
                                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180"></i>
                                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                                </span>
                                <div x-show="open" x-cloak
                                    x-transition:enter="transition ease-out duration-200"
                                    class="absolute top-full left-0 pt-4 w-48">
                                    <div class="bg-white dark:bg-slate-900 rounded-xl shadow-2xl border border-slate-200 dark:border-slate-800 overflow-hidden py-2">
                                        @foreach($link['sub'] as $sub)
                                            <a href="{{ $sub['href'] }}" class="block px-4 py-3 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:text-red-500 hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                                {{ $sub['name'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <a href="{{ $link['href'] }}" class="text-sm font-bold transition-all relative flex items-center gap-1 py-2 dark:text-slate-200"
                                    :class="isScrolled ? 'text-[#0A1B3D] hover:text-red-500' : 'text-[#0A1B3D] hover:text-red-600'">
                                    {{ $link['name'] }}
                                    <span class="absolute bottom-0 left-0 w-0 h-0.5 bg-red-600 transition-all duration-300 group-hover:w-full"></span>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="flex items-center gap-4">
                    <form action="{{ route('search') }}" method="GET" class="relative hidden lg:block">
                        <label for="nav-search" class="sr-only">Cari</label>
                        <input id="nav-search" name="q" type="search" placeholder="Cari layanan atau berita..." 
                            class="pl-10 pr-4 py-2 rounded-xl bg-white/90 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-300 focus:outline-none focus:ring-2 focus:ring-red-600 transition-all duration-300 w-64" />
                        
                        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-200"></i>
                    </form>
                </div>

                    <button @click="Alpine.store('accessibility').toggle()"
                        class="p-2.5 rounded-xl transition-all duration-300"
                        :class="Alpine.store('accessibility').isActive ? 'bg-red-600 text-white shadow-lg' : (isScrolled ? 'bg-slate-100 text-[#0A1B3D] dark:bg-slate-800 dark:text-white' : 'bg-white/10 text-[#0A1B3D] dark:text-white')">
                        <i data-lucide="volume-2" 
                        :class="Alpine.store('accessibility').isActive && 'animate-pulse'" 
                        class="w-5 h-5 pointer-events-none dark:text-slate-100"></i>
                    </button>

                    @if(!request()->is('admin*'))
                    <button @click="$store.theme.toggle()"
                        class="p-2.5 rounded-xl transition-all duration-300 flex items-center justify-center min-w-[44px]"
                        :class="isScrolled ? 'bg-slate-100 dark:bg-slate-800' : 'bg-white/10'">
                        
                        <div x-show="!$store.theme.darkMode" class="flex items-center">
                            <i data-lucide="moon" class="w-5 h-5 text-[#0A1B3D] dark:text-slate-100 fill-current"></i>
                        </div>

                        <div x-show="$store.theme.darkMode" class="flex items-center" x-cloak>
                            <i data-lucide="sun" class="w-5 h-5 text-amber-400 fill-amber-400"></i>
                        </div>
                    </button>
                    @endif
                </div>
            </div>

            <button @click="isOpen = !isOpen" class="lg:hidden p-2 rounded-xl transition-colors"
                :class="isScrolled ? 'text-[#0A1B3D] hover:bg-slate-100' : 'text-[#0A1B3D] dark:text-white hover:bg-white/10'">
                <i x-show="!isOpen" data-lucide="menu" class="pointer-events-none"></i>
                <i x-show="isOpen" data-lucide="x" class="pointer-events-none"></i>
            </button>
        </div>
    </div>

    <div x-show="isOpen" x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 -translate-y-4"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="lg:hidden bg-white dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 shadow-2xl max-h-[90vh] overflow-y-auto">
        
        <div class="container mx-auto px-4 py-8 flex flex-col gap-6">
            <div class="flex gap-3">
                <button @click="Alpine.store('accessibility').toggle()"
                    class="flex-1 p-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all"
                    :class="Alpine.store('accessibility').isActive ? 'bg-red-600 text-white' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300'">
                    <i data-lucide="volume-2" class="w-4.5 h-4.5 pointer-events-none"></i> Screen Reader
                </button>

                @if(!request()->is('admin*'))
                <button @click="$store.theme.toggle()"
                    class="flex-1 p-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2 transition-all"
                    :class="$store.theme.darkMode ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-700'">
                    
                    <div x-show="!$store.theme.darkMode" class="flex items-center gap-2">
                        <i data-lucide="moon" class="w-4.5 h-4.5 text-[#0A1B3D] fill-[#0A1B3D]"></i>
                        <span>Dark Mode</span>
                    </div>

                    <div x-show="$store.theme.darkMode" class="flex items-center gap-2" x-cloak>
                        <i data-lucide="sun" class="w-4.5 h-4.5 text-amber-400 fill-amber-400"></i>
                        <span>Light Mode</span>
                    </div>
                </button>
                @endif
            </div>

            <!-- Mobile search form -->
            <form action="{{ route('search') }}" method="GET" class="mt-4">
                <label for="mobile-search" class="sr-only">Cari</label>
                <div class="relative">
                    <input id="mobile-search" name="q" type="search" placeholder="Cari layanan atau berita..."
                        class="w-full pl-10 pr-4 py-3 rounded-xl bg-white/90 dark:bg-slate-800/30 border border-slate-200 dark:border-slate-800 text-slate-900 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-red-600 transition-colors duration-300" />
                    <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-400"></i>
                </div>
            </form>

            <div class="flex flex-col gap-1">
                @foreach($navLinks as $link)
                    <div x-data="{ open: false }">
                        <div @click="{{ $link['sub'] ? 'open = !open' : 'window.location.href=\''.$link['href'].'\'' }}"
                            class="text-slate-600 dark:text-slate-300 text-lg font-bold hover:bg-blue-50 dark:hover:bg-slate-800 px-4 py-3 rounded-xl transition-all flex items-center justify-between cursor-pointer"
                            :class="open ? 'text-blue-600 bg-blue-50 dark:bg-slate-800' : ''">
                            <span>{{ $link['name'] }}</span>
                            @if($link['sub'])
                                <i data-lucide="chevron-down" class="w-4.5 h-4.5 transition-transform duration-300" :class="open && 'rotate-180'"></i>
                            @endif
                        </div>
                        @if($link['sub'])
                            <div x-show="open" x-collapse class="bg-slate-50 dark:bg-slate-800/50 rounded-b-xl mb-2">
                                @foreach($link['sub'] as $sub)
                                    <a href="{{ $sub['href'] }}" class="block pl-8 pr-4 py-3 text-sm font-semibold text-slate-500 dark:text-slate-400 hover:text-blue-600 transition-all">
                                        {{ $sub['name'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        lucide.createIcons();
    });
</script>