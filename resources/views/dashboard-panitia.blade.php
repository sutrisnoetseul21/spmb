<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Panitia - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
            --header-from: #0077b6;
            --header-to: #00b4d8;
            --text: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: var(--text);
            min-height: 100vh;
        }

        /* Header (Same as pendaftaran) */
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
        .user-badge {
            display: flex; align-items: center; gap: 0.375rem;
            font-size: 0.8rem; font-weight: 600; color: rgba(255,255,255,0.9);
        }
        .logout-btn {
            display: flex; align-items: center; gap: 0.375rem;
            padding: 0.4rem 1rem; border-radius: 0.5rem;
            font-size: 0.8rem; font-weight: 700; color: #b91c1c;
            background: #fee2e2; border: none; cursor: pointer; text-decoration: none;
            transition: all 0.2s;
        }
        .logout-btn:hover { background: #fecaca; transform: translateY(-1px); }

        /* Banner */
        .page-banner {
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 50%, #48cae4 100%);
            padding: 3rem 2rem 5rem;
            text-align: center;
        }
        .banner-content h1 { font-size: 2rem; font-weight: 800; color: white; margin-bottom: 0.5rem; }
        .banner-content p { font-size: 1rem; color: rgba(255,255,255,0.9); font-weight: 500; }

        /* Cards Container */
        .dashboard-container {
            max-width: 64rem;
            margin: -3rem auto 4rem;
            padding: 0 1rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        /* Menu Card */
        .menu-card {
            background: white;
            border-radius: 1.25rem;
            padding: 2rem;
            text-align: center;
            text-decoration: none;
            color: var(--text);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.01);
            border: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        
        .menu-card::before {
            content: '';
            position: absolute; top: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(90deg, var(--header-from), var(--header-to));
            transform: scaleX(0); transition: transform 0.3s ease;
            transform-origin: left;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            border-color: #cbd5e1;
        }
        .menu-card:hover::before { transform: scaleX(1); }

        .menu-icon-wrapper {
            width: 4.5rem; height: 4.5rem;
            border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .card-primary .menu-icon-wrapper { background: #e0f2fe; color: #0284c7; }
        .card-success .menu-icon-wrapper { background: #dcfce7; color: #16a34a; }
        
        .menu-card:hover .menu-icon-wrapper { transform: scale(1.1); }

        .menu-icon-wrapper svg { width: 2.25rem; height: 2.25rem; }

        .menu-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 0.5rem; color: #0f172a; }
        .menu-desc { font-size: 0.9rem; color: #64748b; line-height: 1.5; }

        .footer { text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.8rem; }
    </style>
</head>
<body>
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
            <div class="user-badge">
                <span>👋</span>
                <span>Halo, {{ Auth::user()->name }}</span>
            </div>
            <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Keluar</button>
            </form>
        </div>
    </header>

    <div class="page-banner">
        <div class="banner-content">
            <h1>Beranda Panitia</h1>
            <p>Selamat datang di sistem manajemen pendaftaran peserta didik baru.</p>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- Card 1: Input Peserta -->
        <a href="{{ public_url('/pendaftaran') }}" class="menu-card card-primary">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
            </div>
            <h2 class="menu-title">Input Peserta Baru</h2>
            <p class="menu-desc">Buka formulir pendaftaran untuk menginput data peserta didik secara manual ke dalam sistem.</p>
        </a>

        <!-- Card 2: Daftar Peserta -->
        <a href="{{ public_url('/daftar-peserta') }}" class="menu-card card-success">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Daftar Peserta</h2>
            <p class="menu-desc">Lihat, kelola, dan pantau status daftar seluruh peserta didik yang telah terdaftar di sekolah ini.</p>
        </a>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
