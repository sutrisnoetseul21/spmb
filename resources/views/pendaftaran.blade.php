<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Pendaftar - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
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
            --header-from: #0077b6;
            --header-to: #00b4d8;
            --text: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --page: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--page);
            color: var(--text);
            min-height: 100vh;
        }

        .hero-shell {
            background: linear-gradient(135deg, var(--header-from) 0%, var(--header-to) 55%, #48cae4 100%);
            padding: 1.25rem 0 6.25rem;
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
            background: rgba(255,255,255,0.96);
            border-radius: 1rem;
            padding: 0.7rem 1rem;
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, 0.32);
        }

        .brand-logo {
            width: 2.75rem;
            height: 2.75rem;
            border-radius: 0.9rem;
            background: linear-gradient(135deg, var(--primary), #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: 0.95rem;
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
            background: rgba(255,255,255,0.95);
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b;
            box-shadow: 0 10px 24px -18px rgba(15, 23, 42, 0.28);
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
            background: rgba(254, 226, 226, 0.98);
            color: #b91c1c;
            font-weight: 800;
            border-radius: 0.75rem;
            padding: 0.7rem 1rem;
            cursor: pointer;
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
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 1.4rem;
            box-shadow: 0 18px 40px -30px rgba(15, 23, 42, 0.22);
        }

        .stat-card {
            padding: 1.25rem 1.4rem;
        }

        .stat-label {
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.7rem;
        }

        .stat-value {
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--text);
        }

        .layout-grid {
            display: block;
        }

        .form-card {
            overflow: hidden;
        }

        .form-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.4rem 1.6rem;
            border-bottom: 1px solid var(--line);
        }

        .form-card-title {
            font-size: 1.5rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }

        .form-card-desc {
            font-size: 0.92rem;
            color: var(--muted);
            line-height: 1.6;
        }

        .form-card-badge {
            white-space: nowrap;
            padding: 0.7rem 1rem;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 800;
        }

        .form-card-body {
            padding: 1.4rem;
        }

        .helper-card {
            margin-top: 1.25rem;
            padding: 1.15rem 1.25rem;
        }

        .helper-card h3 {
            font-size: 1rem;
            font-weight: 800;
            margin-bottom: 0.45rem;
        }

        .helper-card p {
            font-size: 0.88rem;
            color: var(--muted);
            line-height: 1.65;
        }

        .helper-list {
            margin-top: 1rem;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 0.85rem;
        }

        .helper-item {
            display: flex;
            gap: 0.7rem;
            align-items: flex-start;
            font-size: 0.88rem;
            color: #334155;
            line-height: 1.55;
            padding: 0.9rem 1rem;
            border-radius: 1rem;
            background: #f8fbff;
            border: 1px solid #e2e8f0;
        }

        .helper-item-dot {
            width: 1.6rem;
            height: 1.6rem;
            flex: 0 0 1.6rem;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0284c7;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.78rem;
            font-weight: 800;
        }

        .footer {
            text-align: center;
            padding: 2rem 1rem 0;
            color: #94a3b8;
            font-size: 0.8rem;
        }

        /* =============================================
           FILAMENT GRID FIX — Force multi-column layout
           ============================================= */

        /* Grid containers: read Filament's CSS custom properties */
        .filament-form-wrapper [style*="--cols-default"] {
            display: grid !important;
            grid-template-columns: repeat(var(--cols-default, 1), minmax(0, 1fr)) !important;
            gap: 1rem !important;
        }

        /* Column spans for individual fields */
        .filament-form-wrapper [style*="--col-span-default"] {
            grid-column: span var(--col-span-default, 1) / span var(--col-span-default, 1) !important;
        }

        /* Ensure component containers are full width grid */
        .filament-form-wrapper .fi-fo-component-ctn {
            display: grid !important;
            gap: 1rem !important;
            width: 100% !important;
        }

        /* Section cards */
        .filament-form-wrapper .fi-section {
            border: 1px solid #dbe5f0 !important;
            border-radius: 1rem !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 6px 16px -8px rgba(0,0,0,0.06) !important;
            overflow: hidden;
            background: #fff !important;
            width: 100% !important;
        }

        /* Section header — light blue tint like admin */
        .filament-form-wrapper .fi-section-header {
            padding: 0.85rem 1.25rem !important;
            border-bottom: 1px solid #e2e8f0 !important;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%) !important;
        }

        .filament-form-wrapper .fi-section-header-heading {
            font-size: 0.95rem !important;
            font-weight: 800 !important;
            color: #0c4a6e !important;
        }

        .filament-form-wrapper .fi-section-header-description {
            color: #0369a1 !important;
            font-size: 0.8rem !important;
        }

        .filament-form-wrapper .fi-section-header svg {
            color: #0284c7 !important;
            width: 1.25rem !important;
            height: 1.25rem !important;
        }

        /* Section content */
        .filament-form-wrapper .fi-section-content-ctn {
            padding: 1.25rem !important;
        }

        /* Fieldsets */
        .filament-form-wrapper .fi-fo-fieldset {
            border-radius: 0.75rem !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #fafcff !important;
            padding: 1rem !important;
        }

        .filament-form-wrapper .fi-fo-fieldset > legend {
            font-weight: 800 !important;
            font-size: 0.85rem !important;
            color: #334155 !important;
            padding: 0 0.5rem !important;
        }

        /* Repeater items */
        .filament-form-wrapper .fi-fo-repeater-item {
            border-radius: 0.75rem !important;
            border: 1.5px solid #e2e8f0 !important;
            background: #fff !important;
        }

        /* Input fields */
        .filament-form-wrapper .fi-input-wrp {
            border-radius: 0.5rem !important;
            border: 1.5px solid #cbd5e1 !important;
            background: #fff !important;
            transition: border-color 0.15s, box-shadow 0.15s !important;
        }

        .filament-form-wrapper .fi-input-wrp:focus-within {
            border-color: #0284c7 !important;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1) !important;
        }

        .filament-form-wrapper input.fi-input,
        .filament-form-wrapper .fi-select-input,
        .filament-form-wrapper textarea.fi-textarea {
            border-radius: 0.5rem !important;
            font-size: 0.875rem !important;
        }

        /* Labels */
        .filament-form-wrapper .fi-fo-field-wrp-label label,
        .filament-form-wrapper .fi-fo-field-wrp-label span {
            font-weight: 700 !important;
            font-size: 0.82rem !important;
            color: #1e293b !important;
        }

        /* Helper text */
        .filament-form-wrapper .fi-fo-field-wrp-helper-text {
            font-size: 0.75rem !important;
            color: var(--muted) !important;
        }

        /* Buttons */
        .filament-form-wrapper .fi-btn {
            border-radius: 0.5rem !important;
            font-weight: 700 !important;
        }

        /* Responsive: stack on mobile */
        @media (max-width: 640px) {
            .filament-form-wrapper [style*="--cols-default"] {
                grid-template-columns: 1fr !important;
            }
            .filament-form-wrapper [style*="--col-span-default"] {
                grid-column: span 1 !important;
            }
        }

        @media (max-width: 980px) {
            .helper-list {
                grid-template-columns: 1fr;
            }
        }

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

            .form-card-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .form-card-body {
                padding: 1rem;
            }

            .helper-card {
                padding: 1rem;
            }

            .filament-form-wrapper .fi-section-header,
            .filament-form-wrapper .fi-section-content {
                padding: 1rem !important;
            }
        }
    </style>
</head>
<body>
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
                <h1>Input Pendaftar Baru</h1>
                <p>Masukkan data calon peserta didik secara lengkap dengan tampilan yang konsisten dengan dashboard panitia dan lebih nyaman dipakai untuk input harian.</p>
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
                    <div class="stat-value">Input Manual Aktif</div>
                </div>
            </div>

            <div class="layout-grid">
                <section class="form-card">
                    <div class="form-card-head">
                        <div>
                            <div class="form-card-title">Form Data Calon Peserta Didik</div>
                            <div class="form-card-desc">Semua section ditampilkan sebagai panel yang rapi dan lebar agar proses input tidak terasa sempit atau seperti form lama.</div>
                        </div>
                        <div class="form-card-badge">Pendaftaran Baru</div>
                    </div>

                    <div class="form-card-body">
                        <div class="filament-form-wrapper">
                            @livewire('frontend-registration-form')
                        </div>
                    </div>
                </section>

                <div class="helper-card stat-card">
                    <h3>Catatan Input</h3>
                    <p>Isi data berdasarkan dokumen asli siswa. Gunakan panel di tiap section untuk memeriksa kelengkapan sebelum simpan.</p>

                    <div class="helper-list">
                        <div class="helper-item">
                            <div class="helper-item-dot">1</div>
                            <div>Pilih jalur pendaftaran dan sekolah asal terlebih dahulu agar data inti tidak tertinggal.</div>
                        </div>
                        <div class="helper-item">
                            <div class="helper-item-dot">2</div>
                            <div>Lengkapi identitas, alamat, dan data orang tua sesuai dokumen resmi yang dibawa.</div>
                        </div>
                        <div class="helper-item">
                            <div class="helper-item-dot">3</div>
                            <div>Periksa ulang nilai, dokumen, dan status sebelum menekan tombol simpan.</div>
                        </div>
                    </div>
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
