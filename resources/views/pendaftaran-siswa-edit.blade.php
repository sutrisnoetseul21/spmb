<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Peserta - {{ get_setting('site_name', 'SPMB') }}</title>
    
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
    </style>
</head>
<body class="antialiased bg-slate-50 font-['Plus_Jakarta_Sans'] text-slate-900 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('student.partials.header')

    <!-- Hero Shell Modern (Same as /pendaftaran) -->
    <div class="relative bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] overflow-hidden">
        <div class="absolute inset-0 bg-grid-white/[0.05] -z-0"></div>
        <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 bg-blue-500 rounded-full blur-[100px] opacity-20"></div>
        <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-cyan-400 rounded-full blur-[100px] opacity-10"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 sm:py-28 relative z-10">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-white tracking-tight mb-6">
                    Edit Data Peserta
                </h1>
                <p class="text-lg sm:text-xl text-blue-100 max-w-2xl mx-auto font-medium leading-relaxed">
                    Perbarui data pendaftaran <strong>{{ $student->nama_lengkap }}</strong>. Klik simpan di setiap bagian setelah melakukan perubahan.
                </p>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 sm:-mt-24 pb-20 relative z-20">
        @if(!get_setting('enable_pendaftaran_mandiri', true))
            <div class="bg-white rounded-[2.5rem] shadow-2xl border border-slate-100 p-12 text-center">
                <div class="w-20 h-20 bg-amber-100 rounded-2xl flex items-center justify-center text-amber-600 mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                </div>
                <h2 class="text-2xl font-black text-slate-900 mb-4">Fitur Edit Data Dinonaktifkan</h2>
                <p class="text-slate-600 font-bold mb-8">
                    Mohon maaf, saat ini fitur edit data mandiri sedang ditutup oleh sekolah.<br>
                    Silakan hubungi Panitia di sekolah untuk melakukan perubahan data.
                </p>
                <a href="{{ route('student.dashboard') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95">
                    KEMBALI KE DASHBOARD
                </a>
            </div>
        @else
            @livewire('mandiri-registration-form-v2', ['student' => $student, 'readonly' => false])
        @endif

        <footer class="mt-12 text-center text-slate-500 text-sm font-bold">
            &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Portal Manajemen Peserta
        </footer>
    </main>

    @livewireScripts
</body>
</html>
