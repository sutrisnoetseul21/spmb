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
            position: fixed; top: 0; left: 0; width: 100%; z-index: 50;
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 100%);
            box-shadow: 0 4px 20px rgba(0, 119, 182, 0.25);
        }
        .header-inner {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
            padding: 0.75rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
        }
        .header-brand {
            display: inline-flex; align-items: center; gap: 0.85rem;
            background: rgba(255,255,255,0.98); padding: 0.7rem 1rem; border-radius: 1rem;
            border: 1px solid rgba(255,255,255,0.72);
            box-shadow: 0 18px 34px -24px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(12px);
        }
        .header-meta {
            display: grid;
            gap: 0.12rem;
        }
        .header-logo-fallback {
            width: 2.75rem; height: 2.75rem;
            background: linear-gradient(135deg, var(--primary), #14b8a6);
            border-radius: 0.9rem; display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.95rem; color: white;
            box-shadow: 0 16px 28px -18px rgba(37, 99, 235, 0.7);
        }
        .header-title { font-weight: 800; font-size: 1.35rem; color: var(--text); line-height: 1; }
        .header-subtitle { font-size: 0.9rem; font-weight: 700; color: #334155; letter-spacing: 0.01em; }
        .header-actions { display: flex; gap: 0.85rem; align-items: center; }
        .user-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.98);
            font-size: 0.86rem; font-weight: 700; color: #1e293b;
            border: 1px solid rgba(255,255,255,0.68);
            box-shadow: 0 16px 32px -22px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(10px);
        }
        .logout-btn {
            display: inline-flex; align-items: center; gap: 0.45rem;
            padding: 0.7rem 1rem; border-radius: 0.75rem;
            font-size: 0.95rem; font-weight: 800; color: #b91c1c;
            background: rgba(255, 239, 239, 0.98); border: none; cursor: pointer; text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 16px 28px -22px rgba(185, 28, 28, 0.46);
        }
        .logout-btn:hover { background: #fecaca; transform: translateY(-1px); }

        /* Banner */
        .page-banner {
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 50%, #48cae4 100%);
            padding: 6.5rem 2rem 5rem;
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
        .card-warning .menu-icon-wrapper { background: #fef3c7; color: #d97706; }
        .card-danger .menu-icon-wrapper { background: #fee2e2; color: #dc2626; }
        .card-purple .menu-icon-wrapper { background: #f3e8ff; color: #9333ea; }
        .card-orange .menu-icon-wrapper { background: #ffedd5; color: #ea580c; }
        .card-teal .menu-icon-wrapper { background: #ccfbf1; color: #0d9488; }
        .card-indigo .menu-icon-wrapper { background: #e0e7ff; color: #4f46e5; }
        .card-pink .menu-icon-wrapper { background: #fce7f3; color: #db2777; }
        
        .menu-card:hover .menu-icon-wrapper { transform: scale(1.1); }

        .menu-icon-wrapper svg { width: 2.25rem; height: 2.25rem; }

        .menu-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 0.5rem; color: #0f172a; }
        .menu-desc { font-size: 0.9rem; color: #64748b; line-height: 1.5; }

        .footer { text-align: center; padding: 2rem; color: #94a3b8; font-size: 0.8rem; }

        @media (max-width: 768px) {
            .header-inner {
                width: calc(100% - 1.25rem);
                padding: 0.65rem 0;
                flex-direction: column;
                align-items: stretch;
            }

            .header-actions {
                justify-content: space-between;
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-inner">
            <div class="header-brand">
                @if(get_setting('site_logo'))
                    <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" style="height: 2.75rem; width: auto;">
                @else
                    <div class="header-logo-fallback">S</div>
                @endif
                <div class="header-meta">
                    <span class="header-title">{{ get_setting('site_name', 'SPMB') }}</span>
                    <span class="header-subtitle">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'PORTAL PENDAFTARAN' }}</span>
                </div>
            </div>

            <div class="header-actions">
                <div class="user-badge">Petugas: {{ Auth::user()->name }}</div>
                <form method="POST" action="{{ public_url('/logout-panitia') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Keluar</button>
                </form>
            </div>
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
            <p class="menu-desc">Formulir pendaftaran untuk menginput data peserta didik secara manual.</p>
        </a>

        <!-- Card 2: Daftar Peserta -->
        <a href="{{ public_url('/daftar-peserta') }}" class="menu-card card-success">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Daftar Peserta</h2>
            <p class="menu-desc">Kelola dan pantau seluruh peserta didik yang telah terdaftar di sekolah ini.</p>
        </a>

        <!-- Card: Informasi Sekolah (NEW) -->
        @if(auth()->user()->hasRole('superadmin'))
        <a href="{{ url('/informasi-sekolah') }}" class="menu-card card-teal">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z" />
                </svg>
            </div>
            <h2 class="menu-title">Informasi Sekolah</h2>
            <p class="menu-desc">Atur profil, visi misi, dan informasi detail mengenai sekolah Anda.</p>
        </a>
        @endif

        <!-- Card: Jadwal SPMB (NEW) -->
        <a href="{{ url('/admin/jadwal-ppdb') }}" class="menu-card card-indigo">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
            </div>
            <h2 class="menu-title">Jadwal SPMB</h2>
            <p class="menu-desc">Konfigurasi tanggal penting pendaftaran, verifikasi, hingga pengumuman.</p>
        </a>

        <!-- Card: Jalur Pendaftaran (NEW) -->
        <a href="{{ url('/admin/admission-paths') }}" class="menu-card card-purple">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75l3 3m0 0l3-3m-3 3v-7.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Jalur Pendaftaran</h2>
            <p class="menu-desc">Atur kuota dan kriteria seleksi untuk setiap jalur pendaftaran yang dibuka.</p>
        </a>

        <!-- Card: Asal Sekolah SD/MI (NEW) -->
        <a href="{{ url('/admin/school-of-origins') }}" class="menu-card card-orange">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147L20.25 4.5M4.26 10.147l6.75 6.75M4.26 10.147a2.124 2.124 0 002.87 3.07l.056-.039L10.5 13.5M20.25 4.5l-8.158 8.158m8.158-8.158a2.124 2.124 0 013.07 2.87l-.039.056L20.25 10.5m-8.158 8.158l8.158-8.158m-8.158 8.158a2.124 2.124 0 002.87 3.07l.056-.039L13.5 20.25m-8.158-8.158l8.158-8.158" />
                </svg>
            </div>
            <h2 class="menu-title">Asal Sekolah SD/MI</h2>
            <p class="menu-desc">Database referensi sekolah asal (SD/MI) untuk mempermudah input data.</p>
        </a>

        <!-- Card 3: Live Ranking -->
        <a href="{{ url('/admin/live-ranking') }}" class="menu-card card-warning">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
            </div>
            <h2 class="menu-title">Live Ranking</h2>
            <p class="menu-desc">Pantau peringkat pendaftar secara langsung berdasarkan kriteria seleksi.</p>
        </a>

        <!-- Card: Gabungan Rekapitulasi & Laporan Harian -->
        <a href="{{ url('/admin/laporan') }}" class="menu-card card-indigo">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                </svg>
            </div>
            <h2 class="menu-title">Rekap & Laporan</h2>
            <p class="menu-desc">Ringkasan total pendaftar dan laporan harian dalam satu halaman terpadu.</p>
        </a>

        <!-- Card: Perhitungan Nilai SHTKA (NEW) -->
        <a href="{{ url('/admin/perhitungan-nilai-prestasi') }}" class="menu-card card-pink">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 15.75V18m-3-3V18m-3-3V18m3-15l.375 3.375L12 9l-.375-2.625L12 3zM4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                </svg>
            </div>
            <h2 class="menu-title">Nilai SHTKA</h2>
            <p class="menu-desc">Atur bobot dan parameter perhitungan nilai seleksi (SHTKA).</p>
        </a>

        <!-- Card: Pengaturan Aplikasi (NEW) -->
        <a href="{{ url('/admin/pengaturan-aplikasi') }}" class="menu-card card-danger">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378.138.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Pengaturan Aplikasi</h2>
            <p class="menu-desc">Konfigurasi sistem, logo, warna tema, dan fitur aplikasi lainnya.</p>
        </a>

        <!-- Card: Pindah Jalur -->
        <a href="{{ url('/admin/pindah-jalur') }}" class="menu-card card-purple">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                </svg>
            </div>
            <h2 class="menu-title">Pindah Jalur</h2>
            <p class="menu-desc">Pindahkan peserta didik antar jalur pendaftaran jika diperlukan.</p>
        </a>

        <!-- Card: Cabut Berkas -->
        <a href="{{ url('/admin/pencabutan-berkas') }}" class="menu-card card-danger">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <h2 class="menu-title">Cabut Berkas</h2>
            <p class="menu-desc">Proses pembatalan pendaftaran dan penarikan berkas peserta.</p>
        </a>

        <!-- Card: Cetak Berkas -->
        <a href="{{ url('/admin/cetak-berkas') }}" class="menu-card card-orange">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
            </div>
            <h2 class="menu-title">Cetak Berkas</h2>
            <p class="menu-desc">Cetak bukti daftar, nomor ujian, dan dokumen lainnya.</p>
        </a>

        <!-- Card: Range Jarak -->
        <a href="{{ url('/admin/distance-ranges') }}" class="menu-card card-pink">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Range Jarak</h2>
            <p class="menu-desc">Analisis sebaran domisili peserta (Sistem Zonasi).</p>
        </a>

        <!-- Card: Range Nilai -->
        <a href="{{ url('/admin/score-ranges') }}" class="menu-card card-primary">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118.5 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                </svg>
            </div>
            <h2 class="menu-title">Range Nilai</h2>
            <p class="menu-desc">Analisis distribusi nilai peserta dan ambang batas kelulusan.</p>
        </a>
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
