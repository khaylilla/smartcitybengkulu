<!DOCTYPE html>
<html lang="id" x-data="{ 
    step: 'username', 
    username: '', 
    password: '', 
    error: '',
    isLoading: false
}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengelola - Smart City Bengkulu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        
        /* Animasi Gradasi Berjalan */
        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradientFlow 6s ease infinite;
        }

        /* Partikel Halus Sidebar */
        @keyframes floatParticle {
            0% { transform: translateY(0); opacity: 0; }
            50% { opacity: 0.5; }
            100% { transform: translateY(-100vh); opacity: 0; }
        }
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            pointer-events: none;
            animation: floatParticle linear infinite;
        }

        /* Glassmorphism Sidebar */
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="antialiased font-sans bg-[#F8FAFC]">

    <div class="min-h-screen flex relative overflow-hidden">
        
        <div class="hidden lg:flex w-[40%] relative overflow-hidden flex-shrink-0 bg-gradient-to-br from-[#1e293b] via-[#2B3674] to-[#1e293b] flex-col p-16 shadow-[10px_0_30px_rgba(0,0,0,0.1)] z-20">
            <div class="absolute top-0 right-0 w-64 h-64 bg-red-500/20 rounded-full blur-[100px]"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-500/20 rounded-full blur-[100px]"></div>
            
            <template x-for="i in 15">
                <div class="particle" 
                     :style="`left: ${Math.random() * 100}%; width: ${Math.random() * 6 + 2}px; height: ${Math.random() * 6 + 2}px; bottom: -20px; animation-duration: ${Math.random() * 5 + 5}s; animation-delay: ${Math.random() * 5}s;` font-bold">
                </div>
            </template>

            <div class="relative z-10 flex flex-col h-full">
                <div class="flex justify-center mb-12">
                    <div class="w-48 h-48 glass-card rounded-[2.5rem] flex items-center justify-center border border-white/30 shadow-2xl transition-all duration-700 hover:scale-105">
                        <i data-lucide="building-2" class="w-24 h-24 text-white drop-shadow-[0_0_15px_rgba(255,255,255,0.5)]" stroke-width="1.2"></i>
                    </div>
                </div>

                <div class="glass-card rounded-3xl p-10 shadow-2xl border border-white/20">
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <i data-lucide="component" class="w-6 h-6 text-red-500"></i>
                        <h1 class="text-white text-4xl font-black tracking-tighter uppercase italic">KOMINFO</h1>
                    </div>
                    <div class="w-20 h-1.5 bg-gradient-to-r from-blue-400 via-red-500 to-blue-400 mx-auto mb-8 rounded-full animate-gradient"></div>
                    <p class="text-white/80 text-center text-lg leading-relaxed font-medium">
                        Portal Layanan Internal Administrasi<br />
                        <span class="text-white">Smart City Kota Bengkulu</span>
                    </p>
                </div>

                <div class="mt-auto flex items-center gap-3 text-white/60">
                    <i data-lucide="fingerprint" class="w-4 h-4"></i>
                    <p class="text-[10px] font-bold uppercase tracking-[0.2em]">Secure Administrator Access Only</p>
                </div>
            </div>
        </div>

        <div class="flex-1 flex items-center justify-center p-8 lg:p-24 relative bg-white overflow-hidden">
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-blue-50 rounded-full blur-[120px] -mr-48 -mt-48 opacity-70"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-red-50 rounded-full blur-[100px] -ml-24 -mb-24 opacity-70"></div>

            <div class="w-full max-w-lg relative z-10">
                <div class="bg-white/80 backdrop-blur-md p-12 lg:p-16 rounded-[3rem] shadow-[0_30px_100px_rgba(0,0,0,0.08)] border border-slate-100">
                    
                    <template x-if="error">
                        <div class="mb-6 p-4 bg-red-50 text-red-600 text-sm font-bold rounded-2xl flex items-center gap-3 animate-bounce">
                            <i data-lucide="alert-circle" class="w-5 h-5"></i>
                            <span x-text="error"></span>
                        </div>
                    </template>

                    <form x-show="step === 'username'" 
                          x-transition:enter="transition ease-out duration-500 transform"
                          x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                          x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                          @submit.prevent="if(username === 'admin123') { step = 'password'; error = ''; } else { error = 'Username tidak terdaftar!'; }">
                        
                        <div class="space-y-4 mb-10">
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-600 rounded-full text-xs font-black uppercase tracking-widest">
                                <i data-lucide="unlock" class="w-3 h-3"></i> Authentication
                            </div>
                            <h2 class="text-5xl font-black text-slate-800 tracking-tighter">Selamat <br><span class="text-blue-600">Datang.</span></h2>
                        </div>

                        <div class="space-y-4 mb-8">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Account ID</label>
                            <div class="relative group">
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-all duration-300">
                                    <i data-lucide="user-circle" class="w-7 h-7"></i>
                                </span>
                                <input type="text" x-model="username" required placeholder="Username Anda" class="w-full pl-12 pr-4 py-5 bg-transparent border-b-2 border-slate-100 focus:border-blue-600 outline-none transition-all text-xl font-medium text-slate-700 placeholder:text-slate-200">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-6 bg-slate-900 hover:bg-blue-600 text-white rounded-2xl font-black text-xl shadow-2xl transition-all duration-500 transform hover:-translate-y-1 flex items-center justify-center gap-3 group">
                            LANJUTKAN <i data-lucide="arrow-right" class="w-6 h-6 group-hover:translate-x-2 transition-transform"></i>
                        </button>
                    </form>

                    <form x-show="step === 'password'" x-cloak
                          x-transition:enter="transition ease-out duration-500 transform"
                          x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                          x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                          method="POST" action="{{ route('login.post') }}"
                          @submit.prevent="if(password === 'smartcity123') { error = ''; $el.submit(); } else { error = 'Kunci akses salah!'; }">
                        @csrf
                        <input type="hidden" name="username" :value="username">

                        <button type="button" @click="step = 'username'; error = ''" class="flex items-center gap-2 text-slate-400 font-black text-xs hover:text-blue-600 transition-all mb-10 group">
                            <i data-lucide="chevron-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i> GANTI USERNAME
                        </button>

                        <div class="space-y-2 mb-10">
                            <h2 class="text-4xl font-black text-slate-800 tracking-tighter">Verifikasi</h2>
                            <p class="text-slate-400 font-medium text-sm">Hello, <span class="text-blue-600 font-black underline" x-text="username"></span>. Masukkan kunci akses.</p>
                        </div>

                        <div class="space-y-4 mb-8">
                            <label class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Access Key</label>
                            <div class="relative group">
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 text-slate-300 group-focus-within:text-blue-600 transition-all duration-300">
                                    <i data-lucide="key-round" class="w-7 h-7"></i>
                                </span>
                                <input type="password" x-model="password" name="password" required placeholder="••••••••" class="w-full pl-12 pr-4 py-5 bg-transparent border-b-2 border-slate-100 focus:border-blue-600 outline-none transition-all text-xl font-medium text-slate-700">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-6 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-2xl font-black text-xl shadow-xl transition-all duration-500 transform hover:-translate-y-1">
                            LOGIN
                        </button>
                    </form>
                </div>

                <p class="text-center mt-12 text-slate-300 text-[10px] font-bold uppercase tracking-[0.3em]">
                    &copy; 2026 Bengkulu Smart City Ecosystem
                </p>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>