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
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    @include('panitia.partials.header')

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="max-w-md w-full bg-white rounded-3xl p-10 text-center shadow-xl shadow-blue-900/5 border border-slate-100">
            <div class="w-20 h-20 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner">
                🚧
            </div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight mb-2">Segera Hadir</h1>
            <p class="text-sm font-medium text-slate-500 mb-8 leading-relaxed">
                Halaman <span class="font-bold text-blue-600">Verifikasi & Pengumuman</span> saat ini sedang dalam tahap pengembangan.
            </p>
            <a href="{{ public_url('/dashboard-panitia') }}" class="inline-block px-6 py-3 bg-slate-900 text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-slate-800 transition-colors shadow-lg">
                Kembali ke Dashboard
            </a>
        </div>
    </main>

    <footer class="py-6 text-center text-slate-400 text-[10px] font-black uppercase tracking-[0.2em] bg-white border-t border-slate-100">
        &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }}
    </footer>
</body>
</html>
