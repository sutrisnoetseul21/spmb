<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pindah Jalur Pendaftaran - {{ get_setting('site_name', 'SPMB') }}</title>
    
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
        <div class="mb-10 text-center sm:text-left">
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Manajemen Perpindahan Jalur</h1>
            <p class="text-slate-500 font-medium mt-2">Kelola perpindahan jalur siswa yang sudah terverifikasi dengan riwayat yang tercatat otomatis.</p>
        </div>

        @livewire('panitia.pindah-jalur')

        <footer class="mt-20 text-center text-slate-400 text-xs font-bold uppercase tracking-widest">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} • Admin & Staff Portal
        </footer>
    </main>

    @livewireScripts
</body>
</html>
