<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Smart City Kota Bengkulu</title>

    <script>
        // Pre-render theme to avoid FOUC: read persistent preference BEFORE styles load
        (function() {
            try {
                // If we're on admin pages, force light mode and skip stored preference
                if (typeof window !== 'undefined' && window.location && window.location.pathname && window.location.pathname.startsWith('/admin')) {
                    document.documentElement.classList.remove('dark');
                    document.documentElement.style.backgroundColor = '#ffffff';
                    return;
                }

                const stored = localStorage.getItem('darkMode');
                if (stored === 'true') {
                    document.documentElement.classList.add('dark');
                } else if (stored === 'false') {
                    document.documentElement.classList.remove('dark');
                } else {
                    // no explicit preference -> respect OS preference
                    if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                }
                // keep background consistent to reduce visible flash
                document.documentElement.style.backgroundColor = document.documentElement.classList.contains('dark') ? '#031029' : '#ffffff';
            } catch (e) {
                // noop
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background-color 0.5s ease; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #dc2626; border-radius: 10px; }
    </style>
    
    @stack('styles')
</head>
<body class="antialiased bg-white dark:bg-[#031029] text-[#0A1B3D] dark:text-white overflow-x-hidden">

    @include('components.navbar')

    <div id="accessibility-banner" x-show="$store.accessibility.showBanner" 
        x-cloak
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 -translate-y-full"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-500"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-full"
        /* positioned below navbar via JS (keeps dynamic height) */
        class="fixed left-0 right-0 z-[9999] bg-red-600 text-white px-4 py-2 text-center text-xs font-bold shadow-lg transition-all duration-500"> 
        <div class="flex items-center justify-center gap-3">
            <div class="flex gap-1">
                <span class="animate-bounce inline-block w-1 h-3 bg-white rounded-full"></span>
                <span class="animate-bounce inline-block w-1 h-3 bg-white rounded-full [animation-delay:0.2s]"></span>
                <span class="animate-bounce inline-block w-1 h-3 bg-white rounded-full [animation-delay:0.4s]"></span>
            </div>
            <span class="text-[10px] md:text-xs font-black tracking-widest uppercase italic">
                Mode Aksesibilitas Aktif — Smart City Bengkulu
            </span>
        </div>
    </div>

    <main class="relative transition-all duration-500" 
          id="main-content"
          /* Didorong sesuai tinggi navbar + tinggi bar merah (sekitar 40px) */
          :style="{ marginTop: $store.accessibility.isActive ? (document.querySelector('nav')?.offsetHeight + 40) + 'px' : '0px' }">
        @yield('content')
    </main>

    @include('components.footer')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        document.addEventListener('alpine:init', () => {
            // If we're on admin pages, force light mode and do not register a theme store
            try {
                if (typeof window !== 'undefined' && window.location && window.location.pathname && window.location.pathname.startsWith('/admin')) {
                    document.documentElement.classList.remove('dark');
                    document.body.style.backgroundColor = '#ffffff';
                    // Do not initialize theme store on admin pages
                } else {
                    // Theme store: manages dark mode persistence and application
                    if (!Alpine.store('theme')) {
                        Alpine.store('theme', {
                        darkMode: false,

                        init() {
                            try {
                                this.darkMode = localStorage.getItem('darkMode') === 'true';
                            } catch (e) {
                                this.darkMode = false;
                            }
                            this.apply();
                        },

                        toggle() {
                            this.darkMode = !this.darkMode;
                            try { localStorage.setItem('darkMode', this.darkMode); } catch (e) {}
                            this.apply();
                        },

                        apply() {
                            if (this.darkMode) {
                                document.documentElement.classList.add('dark');
                                document.body.style.backgroundColor = '#031029';
                            } else {
                                document.documentElement.classList.remove('dark');
                                document.body.style.backgroundColor = '#ffffff';
                            }
                        }
                        });

                        // Initialize theme store to restore persisted preference immediately
                        Alpine.store('theme').init();
                    } else {
                        // If store already exists (e.g., from bundled JS), ensure it's in sync with preferred key
                        try {
                            const existing = Alpine.store('theme');
                            if (existing && typeof existing.init === 'function') existing.init();
                        } catch (e) {}
                    }
                }
            } catch (e) {
                // swallowing errors here is safe — theme is non-critical
            }

           Alpine.store('accessibility', {
            isActive: localStorage.getItem('screenReaderActive') === 'true',
            showBanner: false, // Variabel baru khusus untuk tampilan bar merah

            init() {
                // restore and enact state from localStorage
                this.isActive = localStorage.getItem('screenReaderActive') === 'true';
                if (this.isActive) {
                    // Jika refresh halaman, tampilkan bar sebentar lalu sembunyikan lagi
                    this.triggerBanner(); 
                    setTimeout(() => {
                        this.speak("Mode aksesibilitas dilanjutkan.");
                        setTimeout(() => this.readFullPage(), 2000);
                    }, 1000);
                }
            },

            toggle() {
                this.isActive = !this.isActive;
                localStorage.setItem('screenReaderActive', this.isActive);
                
                if (this.isActive) {
                    // ensure any previous speech is stopped before starting
                    window.speechSynthesis.cancel();
                    this.triggerBanner(); // Munculkan bar merah
                    
                    this.speak("Mode aksesibilitas diaktifkan.");
                    this.speak("Panduan penggunaan: Gunakan tombol Tab untuk pindah menu. Enter untuk pilih menu. Alt dan Panah Kiri untuk kembali. Tekan L untuk pindah link. Dan gunakan tombol Panah untuk scroll halaman.");
                    
                    const navLinks = Array.from(document.querySelectorAll('nav a'))
                        .map(a => a.innerText.trim())
                        .filter(txt => txt.length > 2 && !txt.includes('\n'))
                        .join(', ');
                    this.speak("Daftar menu saat ini adalah: " + navLinks);

                    setTimeout(() => {
                        if(this.isActive) this.readFullPage();
                    }, 15000); 
                } else {
                    this.showBanner = false;
                    window.speechSynthesis.cancel();
                }
            },

            // Fungsi untuk memunculkan banner lalu menghilangkannya setelah 50 detik
            triggerBanner() {
                this.showBanner = true;
                setTimeout(() => {
                    this.showBanner = false; // Bar merah hilang, tapi isActive tetap TRUE
                }, 50000); // 50 Detik
            },

            speak(text) {
                if (!this.isActive || !text) return;
                const utter = new SpeechSynthesisUtterance(text);
                utter.lang = 'id-ID';
                utter.rate = 1.0; 
                window.speechSynthesis.speak(utter);
            },

            readFullPage() {
                if (!this.isActive) return;
                const mainContent = document.getElementById('main-content');
                if (mainContent) {
                    const elements = mainContent.querySelectorAll('h1, h2, h3, p, li');
                    elements.forEach((el) => {
                        const txt = el.innerText.trim();
                        if (txt.length > 2) this.speak(txt);
                    });
                }
            }
        });

            Alpine.store('accessibility').init();

            // Navigasi Keyboard (TAB) - Mendukung Instruksi Kamu
            window.addEventListener('keyup', (e) => {
                if (e.key === 'Tab' && Alpine.store('accessibility').isActive) {
                    // Batalkan pembacaan panjang jika user mulai navigasi manual
                    window.speechSynthesis.cancel(); 
                    
                    setTimeout(() => {
                        const el = document.activeElement;
                        const text = el.innerText || el.getAttribute('aria-label') || el.placeholder || "Elemen interaktif";
                        const utter = new SpeechSynthesisUtterance(text);
                        utter.lang = 'id-ID';
                        window.speechSynthesis.speak(utter);
                    }, 50);
                }
            });
        });

        // Init Pihak Ketiga
        document.addEventListener('DOMContentLoaded', function() {
            lucide.createIcons();
            AOS.init({
                duration: 800,
                once: false,
                mirror: true,
                easing: 'ease-in-out'
            });
            // Ensure accessibility banner sits below navbar and updates when navbar changes
            (function() {
                const banner = document.getElementById('accessibility-banner');
                const nav = document.querySelector('nav');
                if (!banner || !nav) return;

                function updateBannerTop() {
                    const h = nav.offsetHeight || 70;
                    banner.style.top = h + 'px';
                }

                // Update on load, resize and scroll (navbar may animate on scroll)
                updateBannerTop();
                window.addEventListener('resize', updateBannerTop);
                window.addEventListener('scroll', updateBannerTop);

                // Watch for class/attribute changes on nav (Alpine toggles classes)
                const mo = new MutationObserver(updateBannerTop);
                mo.observe(nav, { attributes: true, attributeFilter: ['class', 'style'] });
            })();
        });

        // Stop suara saat pindah/tutup tab
        window.addEventListener('beforeunload', () => {
            window.speechSynthesis.cancel();
        });
    </script>


    {{-- ═══════════════════════════════════════════════
         Floating Chatbot — Diskominfo Kota Bengkulu
         Muncul di semua halaman publik
    ═══════════════════════════════════════════════ --}}
    <link rel="stylesheet" href="/chatbot/chatbot.css">
    <script type="module" src="/chatbot/ui.js"></script>
    @stack('scripts')

    <script>
        // User activity tracker — runs only on public (non-admin) pages
        (function(){
            try {
                if (typeof window === 'undefined') return;
                const path = window.location.pathname || '';
                if (path.startsWith('/admin')) return; // don't track admin

                const STORAGE_KEY = 'sc_user_id';
                let userId = null;
                try { userId = localStorage.getItem(STORAGE_KEY); } catch(e) { userId = null; }
                if (!userId) {
                    userId = 'GUEST-' + Math.floor(1000 + Math.random() * 9000);
                    try { localStorage.setItem(STORAGE_KEY, userId); } catch(e) {}
                }

                const isMobile = /Mobi|Android|iPhone|iPad|Phone/i.test(navigator.userAgent || '');
                const payload = {
                    user_id: userId,
                    url: path || window.location.href,
                    activity_type: 'visit',
                    device: isMobile ? 'Mobile' : 'Desktop'
                };

                // fire-and-forget POST (non-blocking)
                try {
                    fetch('/api/user-activity', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify(payload),
                        keepalive: true
                    }).catch(() => {});
                } catch (e) { /* swallow errors */ }
            } catch (e) { /* noop */ }
        })();
    </script>
</body>
</html>