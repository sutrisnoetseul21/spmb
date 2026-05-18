<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap & Laporan - {{ get_setting('site_name', 'SPMB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    @livewireStyles
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans'] text-slate-900 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('panitia.partials.header')

    <!-- Main Content Shell -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 relative z-10">
        <div class="mb-10 text-center sm:text-left flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Rekapitulasi Laporan</h1>
                <p class="text-slate-500 font-medium mt-2">Analisis data pendaftaran secara menyeluruh untuk membantu pengambilan keputusan.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-xl text-[10px] font-black uppercase tracking-widest border border-blue-100 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M7.5 3.75g1.5 1.5 0 114.5 3.75 1.5 1.5 0 017.5 3.75zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM7.5 12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM21 12a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM7.5 20.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM21 20.25a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z"/></svg>
                Laporan Real-time
            </div>
        </div>

        @livewire('panitia.rekap-laporan')

        <footer class="mt-20 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.2em]">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} • Data Analysis Center
        </footer>
    </main>

    @livewireScripts
</body>
</html>
