<!DOCTYPE html>
{{-- Tambahkan x-data di sini agar sidebarOpen bisa diakses secara global --}}
<html lang="id" x-data="{ sidebarOpen: true }" :class="{ 'dark': $store.theme && $store.theme.darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Smart City Bengkulu</title>

    {{-- Import CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Font & Icons --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    {{-- Alpine Plugins --}}
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="antialiased bg-[#F4F7FE] dark:bg-[#0B1137] text-slate-900 dark:text-white">
    
    {{-- Tambahkan w-full di sini agar flex container mengambil seluruh lebar --}}
    <div class="flex min-h-screen w-full overflow-x-hidden">
        {{-- Sidebar untuk admin --}}
        @include('components.admin-sidebar')

        {{-- Area konten utama: navbar + halaman spesifik --}}
        <div class="flex-1 flex flex-col min-h-screen">
            @include('components.admin-navbar')

            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
    @stack('scripts')
</body>
</html>