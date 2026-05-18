<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Peserta - {{ get_setting('site_name', 'SPMB') }}</title>
    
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

    <!-- Hero Shell Modern -->
    <div class="relative bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] overflow-hidden">
        <div class="absolute inset-0 bg-grid-white/[0.05] -z-0"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-500 rounded-full blur-[100px] opacity-20"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-cyan-400 rounded-full blur-[100px] opacity-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 relative z-10">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-6">
                    Data Peserta Baru
                </h1>
                <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mx-auto font-medium leading-relaxed">
                    Lengkapi formulir pendaftaran secara bertahap. Pastikan seluruh data valid dan sesuai dengan berkas asli peserta.
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-24 pb-20 relative z-20">
        @livewire('frontend-registration-v3')

        <footer class="mt-12 text-center text-slate-500 text-sm font-bold">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Engine V3 Modernization Project
        </footer>
    </main>

    @livewireScripts
</body>
</html>
