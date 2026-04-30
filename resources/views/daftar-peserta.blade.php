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

        .participant-table-host {
            width: 100%;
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
           CUSTOM LIVEWIRE TABLE
           ============================================= */

        .participant-table-shell {
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 40px -20px rgba(15, 23, 42, 0.1);
            overflow: hidden;
        }

        .participant-toolbar {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1.25rem;
            padding: 1.5rem 1.5rem 1.15rem;
            border-bottom: 1px solid #e8eef7;
            background:
                linear-gradient(180deg, rgba(248, 250, 252, 0.85), rgba(255, 255, 255, 1));
        }

        .participant-toolbar-copy {
            display: grid;
            gap: 0.25rem;
        }

        .participant-toolbar-eyebrow {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #2563eb;
        }

        .participant-toolbar-copy h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
        }

        .participant-toolbar-copy p {
            font-size: 0.9rem;
            color: #64748b;
            line-height: 1.6;
        }

        .participant-toolbar-actions {
            width: min(100%, 28rem);
        }

        .participant-search {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            width: 100%;
            border-radius: 1rem;
            border: 1.5px solid #d6e3f2;
            background: #f8fbff;
            padding: 0.85rem 1rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .participant-search:focus-within {
            border-color: #3b82f6;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.09);
        }

        .participant-search svg {
            width: 1.1rem;
            height: 1.1rem;
            color: #94a3b8;
            flex: 0 0 auto;
        }

        .participant-search input {
            width: 100%;
            border: none;
            outline: none;
            background: transparent;
            color: #0f172a;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .participant-search input::placeholder {
            color: #94a3b8;
            font-weight: 500;
        }

        .participant-table-wrap {
            overflow-x: auto;
        }

        .participant-table {
            width: 100%;
            min-width: 980px;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
        }

        .participant-table thead th {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: #ffffff;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            text-align: center;
            padding: 0;
        }

        .participant-table thead th:last-child,
        .participant-table tbody td:last-child {
            border-right: none;
        }

        .sort-button {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: none;
            background: transparent;
            color: inherit;
            cursor: pointer;
            padding: 0.9rem 1rem;
            font: inherit;
            text-transform: inherit;
            letter-spacing: inherit;
        }

        .sort-indicator {
            opacity: 0.68;
            font-size: 0.78rem;
            line-height: 1;
        }

        .sort-indicator.is-active {
            opacity: 1;
        }

        .participant-table tbody td {
            padding: 0.95rem 1rem;
            border-bottom: 1px solid #eef4fb;
            color: #334155;
            font-size: 0.92rem;
            text-align: center;
            vertical-align: middle;
            background: #ffffff;
        }

        .participant-table tbody tr:hover td {
            background: #f8fbff;
        }

        .participant-table tbody tr:last-child td {
            border-bottom: none;
        }

        .participant-table .cell-no {
            color: #2563eb;
            font-weight: 800;
        }

        .participant-table .cell-name {
            color: #0f172a;
            font-weight: 700;
        }

        .cell-ellipsis {
            display: inline-block;
            max-width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
        }

        .participant-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 8.25rem;
            border-radius: 999px;
            padding: 0.45rem 1rem;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .participant-badge--path {
            color: #0284c7;
            background: #e0f2fe;
            border-color: #7dd3fc;
            box-shadow: 0 10px 18px -16px rgba(2, 132, 199, 0.6);
        }

        .participant-badge--draft {
            color: #475569;
            background: #e2e8f0;
            border-color: #cbd5e1;
        }

        .participant-badge--verified {
            color: #d97706;
            background: #fef3c7;
            border-color: #fbbf24;
        }

        .participant-badge--accepted {
            color: #15803d;
            background: #dcfce7;
            border-color: #86efac;
        }

        .participant-badge--rejected {
            color: #dc2626;
            background: #fee2e2;
            border-color: #fca5a5;
        }

        .participant-badge--reserve {
            color: #1d4ed8;
            background: #dbeafe;
            border-color: #93c5fd;
        }

        .participant-badge--withdrawn {
            color: #7c2d12;
            background: #ffedd5;
            border-color: #fdba74;
        }

        .participant-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.55rem 1rem;
            border-radius: 0.75rem;
            border: 1px solid #cbd5e1;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            color: #334155;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            white-space: nowrap;
        }

        .participant-action:hover {
            border-color: #94a3b8;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.08);
        }

        .participant-empty {
            padding: 2.4rem 1rem;
            text-align: center;
        }

        .participant-empty-title {
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 0.35rem;
        }

        .participant-empty p {
            color: #64748b;
            font-size: 0.92rem;
        }

        .participant-footer {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: center;
            gap: 1rem;
            padding: 1rem 1.5rem 1.1rem;
            border-top: 1px solid #e8eef7;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        }

        .participant-footer-left {
            font-size: 0.94rem;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
        }

        .participant-footer-center {
            display: inline-flex;
            align-items: center;
            justify-self: center;
            gap: 0.7rem;
            padding: 0.35rem 0.45rem 0.35rem 0.9rem;
            border-radius: 999px;
            border: 1px solid #dbe7f5;
            background: #ffffff;
            box-shadow: 0 12px 22px -20px rgba(37, 99, 235, 0.45);
        }

        .participant-footer-center label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #475569;
            white-space: nowrap;
        }

        .participant-select {
            appearance: none;
            border: 1px solid #cbd5e1;
            background:
                linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            color: #0f172a;
            border-radius: 999px;
            padding: 0.55rem 2.35rem 0.55rem 0.9rem;
            font-size: 0.9rem;
            font-weight: 700;
            outline: none;
            background-image:
                linear-gradient(45deg, transparent 50%, #64748b 50%),
                linear-gradient(135deg, #64748b 50%, transparent 50%);
            background-position:
                calc(100% - 1rem) calc(50% - 0.12rem),
                calc(100% - 0.7rem) calc(50% - 0.12rem);
            background-size: 0.38rem 0.38rem, 0.38rem 0.38rem;
            background-repeat: no-repeat;
        }

        .participant-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .participant-footer-right {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.5rem;
            min-width: 0;
        }

        .pagination-button,
        .participant-page-indicator {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.4rem;
            height: 2.4rem;
            border-radius: 0.8rem;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.9rem;
            font-weight: 700;
            padding: 0 0.85rem;
        }

        .pagination-button {
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .pagination-button:hover:not(:disabled) {
            transform: translateY(-1px);
            border-color: #94a3b8;
            box-shadow: 0 8px 14px -12px rgba(15, 23, 42, 0.24);
        }

        .pagination-button.is-active {
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 12px 22px -16px rgba(37, 99, 235, 0.65);
        }

        .pagination-button:disabled {
            opacity: 0.45;
            cursor: not-allowed;
        }

        .participant-page-indicator {
            border-style: dashed;
            color: #64748b;
            background: #f8fafc;
            white-space: nowrap;
        }

        @media (max-width: 900px) {
            .participant-toolbar {
                align-items: stretch;
            }

            .participant-toolbar-actions {
                width: 100%;
            }

            .participant-footer {
                grid-template-columns: 1fr;
                justify-items: stretch;
            }

            .participant-footer-left,
            .participant-footer-center,
            .participant-footer-right {
                justify-self: stretch;
            }

            .participant-footer-left,
            .participant-footer-right {
                white-space: normal;
            }

            .participant-footer-center {
                justify-content: center;
            }

            .participant-footer-right {
                justify-content: center;
                flex-wrap: wrap;
            }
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

                <div class="participant-table-host">
                    @livewire('frontend-participant-list')
                </div>
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
            </footer>
        </div>
    </main>

    @livewireScripts
</body>
</html>
