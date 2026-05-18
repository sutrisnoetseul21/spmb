<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi & Pengumuman - {{ get_setting('site_name', 'SPMB') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @livewireStyles
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans'] text-slate-900 flex flex-col min-h-screen theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('panitia.partials.header')

    <!-- Main Content Shell -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10 flex-grow w-full">
        <div class="mb-10 text-center sm:text-left flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Verifikasi & Pengumuman</h1>
                <p class="text-slate-500 font-medium mt-2">Pusat kendali validasi data pendaftar dan persiapan hasil kelulusan.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-50 text-emerald-700 rounded-xl text-[10px] font-black uppercase tracking-widest border border-emerald-100 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                Zona Verifikator
            </div>
        </div>

        @livewire('panitia.verifikasi-pengumuman')
    </main>

    <footer class="mt-auto py-6 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] bg-white border-t border-slate-100">
        &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }}
    </footer>
    @livewireScripts
</body>
</html>
