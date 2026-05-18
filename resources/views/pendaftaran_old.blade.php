<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Pendaftar - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --primary: {{ get_setting('primary_color', '#6366f1') }}; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #f1f5f9;
            color: #1e293b;
        }

        /* ===== Header ===== */
        .header {
            position: sticky; top: 0; width: 100%;
            padding: 0.75rem 2rem;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 50;
            background: linear-gradient(90deg, #00b4d8 0%, #0077b6 100%);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .header-brand {
            display: flex; align-items: center; gap: 0.75rem;
            background: white; padding: 0.25rem 0.75rem; border-radius: 0.5rem;
        }
        .header-logo { height: 2.5rem; width: auto; }
        .header-logo-fallback {
            height: 2.25rem; width: 2.25rem;
            background: linear-gradient(135deg, var(--primary), color-mix(in srgb, var(--primary) 70%, #8b5cf6));
            border-radius: 0.5rem; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.875rem; color: white;
        }
        .header-title { font-weight: 800; font-size: 1.125rem; color: #0f172a; }
        .admin-link {
            display: flex; align-items: center; gap: 0.375rem;
            padding: 0.5rem 1.25rem; border-radius: 0.5rem;
            font-size: 0.875rem; font-weight: 700; color: #000;
            background: #ffcc00; text-decoration: none;
            transition: all 0.2s ease; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .admin-link:hover { background: #e6b800; transform: translateY(-1px); }
        .header-nav { display: none; gap: 1.5rem; align-items: center; }
        @media (min-width: 768px) { .header-nav { display: flex; } }
        .nav-link {
            font-size: 0.875rem; font-weight: 700;
            color: rgba(255,255,255,0.9); text-decoration: none;
            transition: color 0.2s ease;
        }
        .nav-link:hover { color: white; }

        /* ===== Page ===== */
        .page-container {
            max-width: 72rem;
            margin: 0 auto;
            padding: 2rem 1rem 4rem;
        }

        .main-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        .footer { text-align: center; padding: 1.5rem; font-size: 0.75rem; color: #cbd5e1; }
    </style>
    @livewireStyles
    @filamentStyles
</head>
<body class="antialiased theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    <!-- Header -->
    <header class="header">
        <div class="header-brand">
            @if(get_setting('site_logo'))
                <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" class="header-logo">
            @else
                <div class="header-logo-fallback">S</div>
            @endif
            <span class="header-title">{{ get_setting('site_name', 'SPMB') }}</span>
        </div>
        <nav class="header-nav">
            <a href="{{ public_url('/') }}" class="nav-link">Beranda</a>
            <a href="{{ public_url('/informasi') }}" class="nav-link">Informasi</a>
            <a href="{{ public_url('/kuota-pendaftaran') }}" class="nav-link">Kuota Pendaftaran</a>
            <a href="{{ public_url('/peringkat') }}" class="nav-link">Peringkat</a>
            <a href="{{ public_url('/statistik') }}" class="nav-link">Statistik</a>
        </nav>
        
        <div style="display: flex; gap: 1rem; align-items: center;">
            <div class="admin-link" style="background: transparent; color: white; box-shadow: none;">
                👋 Halo, {{ Auth::user()->name }}
            </div>
            <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">
                @csrf
                <button type="submit" class="admin-link" style="background: #fee2e2; color: #b91c1c; border:none; cursor:pointer;">
                    <span>🚪</span>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <!-- Content -->
    <div class="page-container">
        <div class="main-card">
            <div style="margin-bottom: 2rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 1rem;">
                <h1 style="font-size: 1.5rem; font-weight: 800; color: #0f172a;">Form Pendaftaran Peserta Didik Baru</h1>
                <p style="color: #64748b; font-size: 0.875rem;">Isi formulir pendaftaran ini dengan lengkap dan benar.</p>
            </div>
            
            <div class="filament-form-wrapper">
                @livewire('frontend-registration-form')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>

    @livewireScripts
    @filamentScripts
</body>
</html>
