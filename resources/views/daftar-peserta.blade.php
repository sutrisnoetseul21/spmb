<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Peserta - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
            --header-from: #0077b6;
            --header-to: #00b4d8;
            --bg: #f8fafc;
            --text: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Header */
        .header {
            position: sticky; top: 0; width: 100%; z-index: 50;
            padding: 0 2rem; height: 64px;
            display: flex; justify-content: space-between; align-items: center;
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 100%);
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.25);
        }
        .header-brand {
            display: flex; align-items: center; gap: 0.75rem;
            background: rgba(255,255,255,0.95); padding: 0.35rem 1rem; border-radius: 0.75rem;
        }
        .header-logo-fallback {
            height: 2.25rem; width: 2.25rem;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.875rem; color: white;
        }
        .header-title { font-weight: 800; font-size: 1rem; color: var(--text); }
        .header-actions { display: flex; gap: 0.75rem; align-items: center; }
        .nav-link {
            font-size: 0.85rem; font-weight: 600; color: rgba(255,255,255,0.9);
            text-decoration: none; padding: 0.4rem 0.75rem; border-radius: 0.5rem;
            transition: all 0.2s;
        }
        .nav-link:hover { background: rgba(255,255,255,0.15); color: white; }
        
        /* Banner */
        .page-banner {
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 50%, #48cae4 100%);
            padding: 2rem 2rem 3rem;
        }
        .banner-content {
            max-width: 80rem; margin: 0 auto;
        }
        .banner-content h1 { font-size: 1.75rem; font-weight: 800; color: white; margin-bottom: 0.5rem; }
        .banner-content p { font-size: 0.9rem; color: rgba(255,255,255,0.8); font-weight: 500; }

        /* Container */
        .page-container {
            max-width: 80rem;
            margin: -1.5rem auto 4rem;
            padding: 0 1rem;
            position: relative;
            z-index: 2;
        }
        
        .card-container {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 20px 50px -12px rgba(0,0,0,0.08);
            border: 1px solid #e2e8f0;
        }

        .footer { text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.8rem; }
    </style>
    @livewireStyles
    @filamentStyles
</head>
<body class="antialiased">
    <header class="header">
        <div class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" style="height: 2.25rem;">
            @else
                <div class="header-logo-fallback">S</div>
            @endif
            <span class="header-title">SPMB</span>
        </div>
        <div class="header-actions">
            <a href="{{ public_url('/dashboard-panitia') }}" class="nav-link">← Kembali ke Beranda</a>
        </div>
    </header>

    <div class="page-banner">
        <div class="banner-content">
            <h1>📋 Daftar Peserta Terdaftar</h1>
            <p>Kelola dan pantau seluruh data peserta didik yang mendaftar ke sekolah Anda.</p>
        </div>
    </div>

    <div class="page-container">
        <div class="card-container">
            <div class="filament-form-wrapper">
                @livewire('frontend-participant-list')
            </div>
        </div>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>

    @livewireScripts
    @filamentScripts
</body>
</html>
