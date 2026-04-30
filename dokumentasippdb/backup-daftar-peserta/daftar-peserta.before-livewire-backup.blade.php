<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Peserta - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @filamentStyles

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
            --header-from: #0f5bd7;
            --header-to: #14b8a6;
            --text: #0f172a;
            --muted: #64748b;
            --line: #dbe7f5;
            --line-strong: #bfd3ec;
            --page: #eef6ff;
            --card-shadow: 0 24px 60px -34px rgba(15, 23, 42, 0.32);
            --card-white: #ffffff;
            
            /* Filament Color Fallbacks for Badges (RGB formats) */
            --primary-50: 239, 246, 255;
            --primary-400: 96, 165, 250;
            --primary-600: 37, 99, 235;

            --success-50: 220, 252, 231;
            --success-400: 74, 222, 128;
            --success-600: 22, 163, 74;

            --warning-50: 254, 243, 199;
            --warning-400: 251, 191, 36;
            --warning-600: 217, 119, 6;

            --danger-50: 254, 226, 226;
            --danger-400: 248, 113, 113;
            --danger-600: 220, 38, 38;

            --info-50: 224, 242, 254;
            --info-400: 56, 189, 248;
            --info-600: 2, 132, 199;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(59, 130, 246, 0.12), transparent 26rem),
                radial-gradient(circle at top right, rgba(20, 184, 166, 0.12), transparent 22rem),
                linear-gradient(180deg, #f4f9ff 0%, var(--page) 46%, #edf4ff 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .hero-shell {
            background:
                radial-gradient(circle at 20% 20%, rgba(255, 255, 255, 0.18), transparent 20rem),
                radial-gradient(circle at 80% 0%, rgba(125, 211, 252, 0.3), transparent 18rem),
                linear-gradient(135deg, var(--header-from) 0%, #1497de 42%, var(--header-to) 100%);
            padding: 1.25rem 0 6.6rem;
            position: relative;
            overflow: hidden;
        }

        .hero-shell::after {
            content: "";
            position: absolute;
            inset: auto -10% -5.5rem;
            height: 10rem;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.2) 30%, #eef6ff 100%);
            pointer-events: none;
        }

        .hero-inner,
        .content-inner {
            width: min(1180px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .brand-card {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            background: rgba(255,255,255,0.98);
            border-radius: 1rem;
            padding: 0.7rem 1rem;
            border: 1px solid rgba(255,255,255,0.72);
            box-shadow: 0 18px 34px -24px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(12px);
        }

        .brand-logo {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 0.95rem;
            box-shadow: 0 16px 28px -18px rgba(37, 99, 235, 0.7);
        }

        .brand-meta {
            display: grid;
            gap: 0.12rem;
        }

        .brand-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--text);
            line-height: 1;
        }

        .brand-subtitle {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
            letter-spacing: 0.01em;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.85rem;
        }

        .user-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.98);
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b;
            border: 1px solid rgba(255,255,255,0.68);
            box-shadow: 0 16px 32px -22px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(10px);
        }

        .top-link,
        .logout-link {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            color: #fff;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .logout-form button {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: none;
            background: rgba(255, 239, 239, 0.98);
            color: #b91c1c;
            font-weight: 800;
            border-radius: 0.75rem;
            padding: 0.7rem 1rem;
            cursor: pointer;
            box-shadow: 0 16px 28px -22px rgba(185, 28, 28, 0.46);
        }

        .hero-copy {
            text-align: center;
            color: #fff;
        }

        .hero-copy h1 {
            font-size: clamp(2rem, 5vw, 3.1rem);
            font-weight: 800;
            margin-bottom: 0.65rem;
            letter-spacing: -0.03em;
        }

        .hero-copy p {
            max-width: 50rem;
            margin: 0 auto;
            font-size: 1.02rem;
            font-weight: 500;
            color: rgba(255,255,255,0.92);
            line-height: 1.7;
        }

        .content-wrap {
            margin-top: -3.6rem;
            padding-bottom: 3rem;
            position: relative;
            z-index: 1;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .stat-card,
        .form-card,
        .side-card {
            background: rgba(255, 255, 255, 0.98);
            border: 1.5px solid var(--line);
            border-radius: 1.4rem;
            box-shadow: var(--card-shadow);
        }

        .stat-card {
            padding: 1.25rem 1.4rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto;
            height: 0.34rem;
            background: linear-gradient(90deg, #2563eb 0%, #22c55e 50%, #14b8a6 100%);
        }

        .stat-label {
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #5b6f87;
            text-transform: uppercase;
            margin-bottom: 0.7rem;
        }

        .stat-value {
            font-size: 1.04rem;
            font-weight: 800;
            color: var(--text);
        }

        .layout-grid {
            display: block;
        }

        .form-card {
            overflow: hidden;
            border: 1.5px solid rgba(203, 221, 240, 0.92);
        }

        .footer {
            text-align: center;
            padding: 2rem 1rem 0;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-shell {
                padding-bottom: 5.5rem;
            }

            .topbar {
                flex-direction: column;
                align-items: stretch;
                margin-bottom: 2.25rem;
            }

            .topbar-actions {
                justify-content: space-between;
                flex-wrap: wrap;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* =============================================
           FILAMENT TABLE PREMIUM STYLING (Modernized)
           ============================================= */

        /* Container & Header */
        .filament-table-wrapper {
            background: #ffffff !important;
            border-radius: 1.5rem !important;
            border: 1px solid #e2e8f0 !important;
            box-shadow: 0 20px 40px -20px rgba(15, 23, 42, 0.1) !important;
            overflow: hidden !important;
        }

        .fi-ta-ctn {
            border: none !important;
            box-shadow: none !important;
        }

        .fi-ta-header-ctn {
            padding: 1.5rem 1.75rem !important;
            border-bottom: 1px solid #f1f5f9 !important;
            background: #ffffff !important;
        }

        /* Search Bar */
        .fi-ta-search-input-wrp {
            border-radius: 1rem !important;
            border: 2px solid #e2e8f0 !important;
            background: #f8fafc !important;
            box-shadow: none !important;
            padding-inline: 1rem !important;
            transition: all 0.2s ease !important;
        }

        .fi-ta-search-input-wrp:focus-within {
            border-color: #3b82f6 !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
        }

        .fi-ta-search-input {
            border: none !important;
            box-shadow: none !important;
            font-weight: 600 !important;
            padding: 0.85rem 0.5rem !important;
            font-size: 0.95rem !important;
            color: #0f172a !important;
            background: transparent !important;
        }
        
        .fi-ta-search-input::placeholder {
            color: #94a3b8 !important;
            font-weight: 500 !important;
        }

        /* Table Structure */
        .fi-ta-table {
            border-collapse: separate !important;
            border-spacing: 0 !important;
            width: 100% !important;
        }

        /* Table Head - Solid to avoid repeating gradient, lower height */
        .fi-ta-header-cell, .fi-ta-actions-header-cell {
            background: #0ea5e9 !important; /* Warna biru muda solid profesional */
            color: #ffffff !important;
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.05em !important;
            padding: 0.8rem 1.25rem !important; /* Dikurangi tingginya */
            border: none !important;
            text-align: center !important; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
        }

        .fi-ta-header-cell > span {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }

        .fi-ta-header-cell-label {
            color: #ffffff !important;
            text-align: center !important;
        }

        /* Table Body */
        .fi-ta-record {
            transition: all 0.2s ease !important;
        }

        .fi-ta-record:hover td {
            background-color: #f8fafc !important;
        }

        .fi-ta-cell {
            padding: 0 !important;
            border-bottom: 1px solid #f1f5f9 !important;
            color: #334155 !important;
            font-size: 0.9rem !important;
            vertical-align: middle !important;
        }

        .fi-ta-cell .fi-ta-col-wrp {
            padding: 1rem 1.25rem !important;
        }

        .fi-ta-cell .fi-ta-col-wrp,
        .fi-ta-cell .fi-ta-col-wrp > div,
        .fi-ta-cell .fi-ta-text {
            width: 100% !important;
        }

        .fi-ta-cell .fi-ta-col-wrp > div {
            align-items: center !important;
        }

        .fi-table-cell-no-pendaftaran .fi-ta-col-wrp,
        .fi-table-cell-nama-lengkap .fi-ta-col-wrp,
        .fi-table-cell-school-of-origin-nama .fi-ta-col-wrp,
        .fi-table-cell-admission-path-nama .fi-ta-col-wrp,
        .fi-table-cell-status-seleksi .fi-ta-col-wrp,
        .fi-table-cell-created-at .fi-ta-col-wrp {
            text-align: center !important;
        }

        .fi-table-header-cell-no-pendaftaran,
        .fi-table-cell-no-pendaftaran {
            width: 9.5rem !important;
        }

        .fi-table-header-cell-no-pendaftaran {
            min-width: 9.5rem !important;
        }

        .fi-table-cell-no-pendaftaran .fi-ta-col-wrp {
            font-weight: 800 !important;
            color: #3b82f6 !important;
        }

        .fi-table-cell-nama-lengkap .fi-ta-col-wrp {
            font-weight: 700 !important;
            color: #0f172a !important;
            font-size: 0.95rem !important;
        }

        .fi-ta-actions-cell > div {
            padding: 1rem 1.25rem !important;
        }

        /* Force Badges Styling with the injected CSS Variables */
        .fi-badge {
            border-radius: 9999px !important;
            padding: 0.45rem 1.15rem !important;
            font-weight: 800 !important;
            font-size: 0.72rem !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            border: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            
            /* Apply background from Filament's inline styles using our fallback variables */
            background-color: rgb(var(--c-50, 226, 232, 240)) !important;
            color: rgb(var(--c-600, 71, 85, 105)) !important;
            box-shadow: 0 2px 8px -2px rgba(var(--c-600, 0, 0, 0), 0.25) !important;
            border: 1px solid rgba(var(--c-400, 203, 213, 225), 0.5) !important;
        }

        /* Action Buttons - Make them look like real buttons */
        .fi-ta-actions {
            justify-content: center !important;
            gap: 0.75rem !important;
            width: 100% !important;
        }

        .fi-ta-action {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0.75rem !important;
            padding: 0.5rem 1.25rem !important;
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02) !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 0.5rem !important;
            white-space: nowrap !important;
        }

        .fi-ta-action:hover {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%) !important;
            border-color: #94a3b8 !important;
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05) !important;
        }

        .fi-ta-pagination {
            background: #f8fafc !important;
            padding: 0.9rem 1.5rem !important;
            border-top: 1px solid #e2e8f0 !important;
            overflow: visible !important;
        }

        .fi-pagination {
            align-items: center !important;
            column-gap: 1rem !important;
        }

        .fi-pagination-overview {
            padding: 0.25rem 0 !important;
            padding-inline-start: 0.25rem !important;
            display: block !important;
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
        }

        .fi-pagination-records-per-page-select {
            font-size: 0.95rem !important;
            font-weight: 600 !important;
        }
        
        @media (min-width: 640px) {
            .fi-pagination-records-per-page-select.fi-compact {
                display: none !important;
            }
        }

        .fi-pagination-records-per-page-select .fi-input-wrp {
            min-height: 2.5rem !important;
        }

        .fi-select-input {
            font-size: 0.95rem !important;
            font-weight: 600 !important;
            padding-right: 2rem !important;
        }
        
        .fi-ta-pagination-item-button {
            border-radius: 0.5rem !important;
            font-weight: 700 !important;
            border: 1px solid #cbd5e1 !important;
            background: #ffffff !important;
        }
        
        .fi-ta-pagination-item-button.fi-active {
            background: linear-gradient(135deg, #2563eb, #14b8a6) !important;
            color: #ffffff !important;
            border: none !important;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.3) !important;
        }
    </style>
</head>
<body class="antialiased">
    <div class="hero-shell">
        <div class="hero-inner">
            <div class="topbar">
                <div class="brand-card">
                    @if(get_setting('site_logo'))
                        <img src="{{ asset('storage/' . get_setting('site_logo')) }}" alt="Logo" style="height: 2.75rem; width: auto;">
                    @else
                        <div class="brand-logo">S</div>
                    @endif
                    <div class="brand-meta">
                        <div class="brand-title">SPMB</div>
                        <div class="brand-subtitle">{{ (isset($currentSchool) && $currentSchool) ? strtoupper($currentSchool->nama_sekolah) : 'PORTAL PENDAFTARAN' }}</div>
                    </div>
                </div>

                <div class="topbar-actions">
                    <div class="user-pill">Petugas: {{ Auth::user()->name }}</div>
                    <a href="{{ public_url('/dashboard-panitia') }}" class="top-link">Beranda</a>
                    <form method="POST" action="{{ public_url('/logout-panitia') }}" class="logout-form">
                        @csrf
                        <button type="submit">Keluar</button>
                    </form>
                </div>
            </div>

            <div class="hero-copy">
                <h1>Daftar Peserta Terdaftar</h1>
                <p>Kelola dan pantau seluruh data calon peserta didik secara real-time. Tampilan konsisten dengan form pendaftaran agar lebih nyaman digunakan.</p>
            </div>
        </div>
    </div>

    <main class="content-wrap">
        <div class="content-inner">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Sekolah</div>
                    <div class="stat-value">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Operator</div>
                    <div class="stat-value">{{ Auth::user()->name }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Mode</div>
                    <div class="stat-value">Daftar Pendaftar Aktif</div>
                </div>
            </div>

            <div class="layout-grid">
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <h2 style="font-size: 1.75rem; font-weight: 800; color: #1e293b; margin-bottom: 0.35rem; letter-spacing: -0.02em;">Data Calon Peserta Didik</h2>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; max-width: 48rem;">Semua pendaftar yang telah dimasukkan ke dalam sistem ditampilkan dalam tabel di bawah ini.</p>
                    </div>
                    <div style="background: linear-gradient(135deg, #e0ecff 0%, #dffcf5 100%); color: #1555cc; padding: 0.7rem 1.15rem; border-radius: 999px; font-weight: 800; font-size: 0.85rem; white-space: nowrap; box-shadow: 0 16px 30px -24px rgba(37, 99, 235, 0.48); border: 1px solid #cfe0ff;">
                        Daftar Peserta
                    </div>
                </div>

                <div class="filament-table-wrapper">
                    @livewire('frontend-participant-list')
                </div>
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
            </footer>
        </div>
    </main>

    @livewireScripts
    @filamentScripts
</body>
</html>
