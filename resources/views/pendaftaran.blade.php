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
           WIZARD STEPPER + CLEAN WHITE FORM STYLING
           ============================================= */

        /* ── Tailwind JIT class polyfills for Filament grids ── */
        /* These classes are compiled inside Filament admin but NOT on frontend pages */

        .grid-cols-\[--cols-default\] {
            grid-template-columns: var(--cols-default) !important;
        }
        .col-\[--col-span-default\] {
            grid-column: var(--col-span-default) !important;
        }
        @media (min-width: 640px) {
            .sm\:grid-cols-\[--cols-sm\] { grid-template-columns: var(--cols-sm) !important; }
            .sm\:col-\[--col-span-sm\] { grid-column: var(--col-span-sm) !important; }
        }
        @media (min-width: 768px) {
            .md\:grid-cols-\[--cols-md\] { grid-template-columns: var(--cols-md) !important; }
            .md\:col-\[--col-span-md\] { grid-column: var(--col-span-md) !important; }
        }
        @media (min-width: 1024px) {
            .lg\:grid-cols-\[--cols-lg\] { grid-template-columns: var(--cols-lg) !important; }
            .lg\:col-\[--col-span-lg\] { grid-column: var(--col-span-lg) !important; }
        }
        @media (min-width: 1280px) {
            .xl\:grid-cols-\[--cols-xl\] { grid-template-columns: var(--cols-xl) !important; }
            .xl\:col-\[--col-span-xl\] { grid-column: var(--col-span-xl) !important; }
        }

        .fi-fo-component-ctn {
            display: grid !important;
            gap: 1.5rem !important;
            width: 100% !important;
        }

        /* ── WIZARD HEADER (Step Indicators) ── */
        .filament-form-wrapper .fi-fo-wizard {
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            ring: none !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header {
            background: #ffffff !important;
            border-radius: 1rem !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 4px 20px -8px rgba(0,0,0,0.06) !important;
            padding: 1.5rem 2rem !important;
            margin-bottom: 2rem !important;
            display: flex !important;
            justify-content: center !important;
            gap: 0 !important;
            overflow: visible !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step {
            flex: 1 !important;
            display: flex !important;
            justify-content: center !important;
            position: relative !important;
        }

        /* Connecting line between steps */
        .filament-form-wrapper .fi-fo-wizard-header-step:not(:last-child)::after {
            content: '' !important;
            position: absolute !important;
            top: 24px !important;
            left: calc(50% + 28px) !important;
            right: calc(-50% + 28px) !important;
            height: 2px !important;
            background: #e5e7eb !important;
            z-index: 0 !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step.fi-completed:not(:last-child)::after {
            background: #0d9488 !important;
        }

        /* Hide Filament's default arrow separator */
        .filament-form-wrapper .fi-fo-wizard-header-step-separator {
            display: none !important;
        }

        .filament-form-wrapper .fi-fo-wizard-header-step-button {
            flex-direction: column !important;
            align-items: center !important;
            gap: 0.5rem !important;
            padding: 0 !important;
            position: relative !important;
            z-index: 1 !important;
            background: transparent !important;
        }

        /* Step circles */
        .filament-form-wrapper .fi-fo-wizard-header-step-icon-ctn {
            width: 3rem !important;
            height: 3rem !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.3s ease !important;
            background: #ffffff !important;
        }

        /* Active step circle */
        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn {
            background: #0d9488 !important;
            border-color: #0d9488 !important;
            box-shadow: 0 0 0 4px rgba(13, 148, 136, 0.15) !important;
        }

        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn svg,
        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-icon-ctn .fi-fo-wizard-header-step-indicator {
            color: #ffffff !important;
        }

        /* Completed step circle */
        .fi-fo-wizard-header-step.fi-completed .fi-fo-wizard-header-step-icon-ctn {
            background: #0d9488 !important;
            border-color: #0d9488 !important;
        }

        /* Future step circle */
        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-icon-ctn {
            border: 2px solid #d1d5db !important;
            background: #ffffff !important;
        }

        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-icon-ctn svg {
            color: #9ca3af !important;
        }

        /* Step label */
        .filament-form-wrapper .fi-fo-wizard-header-step-label {
            font-size: 0.75rem !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.06em !important;
            text-align: center !important;
        }

        .fi-fo-wizard-header-step.fi-active .fi-fo-wizard-header-step-label {
            color: #0d9488 !important;
        }

        .fi-fo-wizard-header-step.fi-completed .fi-fo-wizard-header-step-label {
            color: #1f2937 !important;
        }

        .fi-fo-wizard-header-step:not(.fi-active):not(.fi-completed) .fi-fo-wizard-header-step-label {
            color: #9ca3af !important;
        }

        /* Step description */
        .filament-form-wrapper .fi-fo-wizard-header-step-description {
            font-size: 0.7rem !important;
            text-align: center !important;
            color: #9ca3af !important;
        }

        /* ── WIZARD CONTENT (Step body) ── */
        .filament-form-wrapper .fi-fo-wizard > div:not(ol):not([class*="flex"]):not(input) {
            background: #ffffff !important;
            border-radius: 1rem !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 4px 20px -8px rgba(0,0,0,0.06) !important;
            padding: 2rem !important;
            margin-bottom: 1.5rem !important;
        }

        /* ── WIZARD NAVIGATION BUTTONS ── */
        .filament-form-wrapper .fi-fo-wizard > .flex {
            margin-top: 0 !important;
            padding: 0 !important;
        }

        /* Previous button */
        .filament-form-wrapper .fi-fo-wizard .fi-btn[wire\\:loading\\.attr] ,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:first-child .fi-btn {
            background: #ffffff !important;
            color: #374151 !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.5rem !important;
            padding: 0.6rem 1.5rem !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
        }

        /* Next button */
        .filament-form-wrapper .fi-fo-wizard > .flex > span:last-child .fi-btn,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:nth-child(2) .fi-btn {
            background: #0d9488 !important;
            color: #ffffff !important;
            border: none !important;
            border-radius: 0.5rem !important;
            padding: 0.6rem 1.5rem !important;
            font-weight: 600 !important;
            font-size: 0.9rem !important;
            box-shadow: 0 4px 12px -4px rgba(13, 148, 136, 0.4) !important;
        }

        .filament-form-wrapper .fi-fo-wizard > .flex > span:last-child .fi-btn:hover,
        .filament-form-wrapper .fi-fo-wizard > .flex > span:nth-child(2) .fi-btn:hover {
            background: #0f766e !important;
        }

        /* ── INPUT FIELDS — Bottom border only (like reference) ── */
        .filament-form-wrapper .fi-input-wrp,
        .filament-form-wrapper .fi-select-wrp,
        .filament-form-wrapper .fi-textarea-wrp {
            border-radius: 0 !important;
            border: none !important;
            border-bottom: 1.5px solid #e5e7eb !important;
            background: #ffffff !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .filament-form-wrapper .fi-input-wrp:focus-within,
        .filament-form-wrapper .fi-select-wrp:focus-within,
        .filament-form-wrapper .fi-textarea-wrp:focus-within {
            border-bottom-color: #0d9488 !important;
            box-shadow: 0 1px 0 0 #0d9488 !important;
        }

        .filament-form-wrapper input.fi-input,
        .filament-form-wrapper select.fi-select-input,
        .filament-form-wrapper textarea.fi-textarea {
            border: none !important;
            border-radius: 0 !important;
            font-size: 0.95rem !important;
            padding: 0.65rem 0.25rem !important;
            color: #1f2937 !important;
            background: transparent !important;
            outline: none !important;
            box-shadow: none !important;
            width: 100% !important;
        }

        .filament-form-wrapper input.fi-input::placeholder,
        .filament-form-wrapper textarea.fi-textarea::placeholder {
            color: #c0c5cc !important;
            font-weight: 400 !important;
        }

        /* ── LABELS — Uppercase like reference ── */
        .filament-form-wrapper .fi-fo-field-wrp-label label,
        .filament-form-wrapper .fi-fo-field-wrp-label span {
            font-weight: 700 !important;
            font-size: 0.75rem !important;
            color: #4b5563 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            margin-bottom: 0.25rem !important;
            display: inline-block;
        }

        /* Helper text */
        .filament-form-wrapper .fi-fo-field-wrp-helper-text {
            font-size: 0.75rem !important;
            color: #9ca3af !important;
            margin-top: 0.35rem !important;
        }

        /* ── FIELDSETS ── */
        .filament-form-wrapper .fi-fo-fieldset {
            border-radius: 0.75rem !important;
            border: 1px solid #f3f4f6 !important;
            background: #fafafa !important;
            padding: 1.5rem !important;
            margin-top: 0.5rem !important;
        }

        .filament-form-wrapper .fi-fo-fieldset > legend {
            font-weight: 700 !important;
            font-size: 0.85rem !important;
            color: #374151 !important;
            text-transform: uppercase !important;
            letter-spacing: 0.04em !important;
            padding: 0 0.5rem !important;
            background: transparent !important;
        }

        /* Repeater items */
        .filament-form-wrapper .fi-fo-repeater-item {
            border-radius: 0.75rem !important;
            border: 1px solid #f3f4f6 !important;
            background: #ffffff !important;
            padding: 1rem !important;
            box-shadow: none !important;
        }

        /* General buttons */
        .filament-form-wrapper .fi-btn {
            border-radius: 0.5rem !important;
            font-weight: 600 !important;
            transition: all 0.2s !important;
        }

        /* Responsive: stack on mobile */
        @media (max-width: 768px) {
            .filament-form-wrapper [style*="--cols-default"] {
                grid-template-columns: 1fr !important;
            }
            .filament-form-wrapper [style*="--col-span-default"] {
                grid-column: span 1 !important;
            }
            .filament-form-wrapper .fi-fo-wizard-header {
                padding: 1rem !important;
            }
            .filament-form-wrapper .fi-fo-wizard-header-step-label {
                font-size: 0.65rem !important;
            }
            .filament-form-wrapper .fi-fo-wizard-header-step-description {
                display: none !important;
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
                        <div class="brand-title">{{ get_setting('site_name', 'SPMB') }}</div>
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
                <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; margin-bottom: 2rem;">
                    <div>
                        <h2 style="font-size: 1.75rem; font-weight: 800; color: #1e293b; margin-bottom: 0.35rem; letter-spacing: -0.02em;">Form Data Calon Peserta Didik</h2>
                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; max-width: 48rem;">Semua section ditampilkan sebagai panel yang rapi dan lebar agar proses input tidak terasa sempit atau seperti form lama.</p>
                    </div>
                    <div style="background: #eff6ff; color: #1d4ed8; padding: 0.6rem 1.15rem; border-radius: 999px; font-weight: 800; font-size: 0.85rem; white-space: nowrap; box-shadow: 0 4px 12px -6px rgba(29, 78, 216, 0.3);">
                        Pendaftaran Baru
                    </div>
                </div>

                <div class="filament-form-wrapper">
                    @livewire('frontend-registration-form')
                </div>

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
