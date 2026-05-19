<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Peserta — {{ $student->nama_lengkap }} | {{ get_setting('site_name', 'SPMB') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    @livewireStyles
    
    <style>
        [x-cloak] { display: none !important; }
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
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full text-white text-[11px] font-black uppercase tracking-widest mb-6 border border-white/30">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                    Edit Data Peserta
                </div>
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-6">
                    {{ $student->nama_lengkap }}
                </h1>
                <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mx-auto font-medium leading-relaxed">
                    No. Pendaftaran: <strong class="text-white">{{ $student->no_pendaftaran ?? '-' }}</strong>
                    &nbsp;&middot;&nbsp; Jalur: <strong class="text-white">{{ $student->admissionPath?->nama ?? '-' }}</strong>
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-24 pb-20 relative z-20">
        {{-- Elegant Back Button --}}
        <div class="mb-6 flex justify-start">
            <a href="{{ route('daftar-peserta') }}" class="inline-flex items-center gap-2.5 px-5 py-3 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg transition-all border border-white/20 active:scale-95 group">
                <svg class="w-4 h-4 text-blue-100 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar Peserta
            </a>
        </div>

        @livewire('frontend-verification-v3', ['student' => $student, 'mode' => 'edit', 'readonly' => false])

        <footer class="mt-12 text-center text-slate-500 text-sm font-bold">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Portal Portal Manajemen Peserta
        </footer>
    </main>

    @livewireScripts
</body>
</html>
