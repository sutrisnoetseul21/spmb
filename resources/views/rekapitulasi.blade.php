<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekapitulasi Pendaftaran - {{ get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { 
            --primary: {{ get_setting('primary_color', '#0077b6') }}; 
            --bg: #f8fafc;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg); color: #0f172a; line-height: 1.5;
        }
        .header {
            position: sticky; top: 0; width: 100%; padding: 0.75rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 50; background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-brand { background: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.75rem; }
        .header-logo { height: 2.5rem; }
        .header-logo-fallback { width: 2.25rem; height: 2.25rem; background: var(--primary); border-radius: 0.5rem; color: white; display: flex; align-items: center; justify-content: center; font-weight: 800; }
        .header-title { font-weight: 800; font-size: 1.125rem; color: #0f172a; }
        .nav-link { font-size: 0.875rem; font-weight: 700; color: rgba(255,255,255,0.9); text-decoration: none; margin: 0 0.75rem; transition: color 0.2s; }
        .nav-link:hover { color: white; }
        .admin-link { padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem; font-weight: 700; background: #ffcc00; color: #000; text-decoration: none; }
        
        .page-header-rekap {
            text-align: center; padding: 4rem 1.5rem 3rem; background: white; border-bottom: 1px solid #e2e8f0; margin-bottom: 3rem;
        }
        .page-header-rekap h1 { font-size: 2.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; margin-bottom: 0.5rem; }
        .page-header-rekap p { font-size: 1.125rem; color: #64748b; font-weight: 500; }

        .page-content { padding: 0 1.5rem 5rem; }
        .footer { text-align: center; padding: 3rem 1.5rem; color: #94a3b8; font-size: 0.875rem; border-top: 1px solid #e2e8f0; margin-top: 4rem; }
    </style>
    @livewireStyles
</head>
<body>
    @include('frontend.partials.header')

    <div class="page-header-rekap">
        <h1>Rekapitulasi Pendaftaran</h1>
        <p>Transparansi data sebaran pendaftar secara real-time</p>
    </div>

    <div class="page-content">
        @livewire('rekapitulasi-pendaftaran')
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ get_setting('site_name', 'SPMB') }} - Seluruh data diperbarui secara otomatis.
    </footer>

    @livewireScripts
</body>
</html>
