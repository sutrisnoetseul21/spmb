<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ get_setting('site_name', 'SPMB Sekolah') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/frontend-header.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
            background: #f8fafc;
            color: #1e293b;
        }

        /* ===== Soft Gradient Background ===== */
        .bg-gradient {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 50% at 50% -10%, color-mix(in srgb, var(--primary) 12%, transparent), transparent),
                radial-gradient(ellipse 50% 40% at 90% 60%, rgba(147, 197, 253, 0.15), transparent),
                radial-gradient(ellipse 50% 40% at 10% 80%, rgba(196, 181, 253, 0.12), transparent),
                #f8fafc;
        }

        /* Soft floating shapes */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.35;
            animation: float 25s ease-in-out infinite;
            z-index: 0;
        }
        .orb-1 {
            width: 500px; height: 500px;
            background: color-mix(in srgb, var(--primary) 25%, #c7d2fe);
            top: -15%; right: -10%;
            animation-delay: 0s;
        }
        .orb-2 {
            width: 400px; height: 400px;
            background: #bfdbfe;
            bottom: -10%; left: -5%;
            animation-delay: -8s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -30px) scale(1.03); }
            50% { transform: translate(-15px, 15px) scale(0.97); }
            75% { transform: translate(10px, 20px) scale(1.01); }
        }

        /* Dot pattern overlay */
        .dot-pattern {
            position: fixed;
            inset: 0;
            z-index: 1;
            background-image: radial-gradient(circle, rgba(0,0,0,0.04) 1px, transparent 1px);
            background-size: 24px 24px;
            mask-image: radial-gradient(ellipse 60% 60% at 50% 50%, black 30%, transparent 70%);
        }



        /* ===== New Hero Style (Based on Request) ===== */
        .hero-custom {
            position: relative;
            width: 100%;
            height: 50vh;
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 80px; /* Offset for fixed header */
            z-index: 10;
        }
        .hero-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.45);
            z-index: 1;
        }
        .hero-content-custom {
            position: relative;
            z-index: 10;
            max-width: 900px;
            padding: 2rem;
            padding-top: 150px;
        }
        .hero-welcome { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero-main-title { font-size: clamp(2rem, 6vw, 3.5rem); font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 8px rgba(0,0,0,0.5); line-height: 1.2; }
        .hero-year { font-size: 1.5rem; font-weight: 700; margin-bottom: 1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero-school-name { font-size: clamp(1.5rem, 5vw, 2.75rem); font-weight: 800; text-shadow: 0 2px 8px rgba(0,0,0,0.5); }
        
        .hero-btns-custom { display: flex; gap: 1rem; justify-content: center; margin-top: 2rem; flex-wrap: wrap; }
        .btn-custom { padding: 0.75rem 2rem; border-radius: 999px; font-weight: 700; text-decoration: none; transition: all 0.3s ease; }
        .btn-orange { background: #f59e0b; color: white; }
        .btn-orange:hover { background: #d97706; transform: translateY(-2px); }
        .btn-glass { background: rgba(255, 255, 255, 0.2); backdrop-filter: blur(5px); border: 1px solid rgba(255,255,255,0.3); color: white; }
        .btn-glass:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); }

        /* ===== Marquee Style (Running Text) ===== */
        .marquee-section {
            width: 100%;
            background: #0077b6;
            color: white;
            display: flex;
            align-items: center;
            height: 45px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }
        .marquee-label {
            background: #ffcc00;
            color: #000;
            padding: 0 20px 0 15px;
            height: 100%;
            display: flex;
            align-items: center;
            font-weight: 800;
            font-size: 0.8125rem;
            z-index: 2;
            clip-path: polygon(0 0, 90% 0, 100% 100%, 0% 100%);
            white-space: nowrap;
        }
        .marquee-content { flex: 1; overflow: hidden; }
        .marquee-text { display: inline-block; white-space: nowrap; animation: marquee 30s linear infinite; padding-left: 100%; font-weight: 600; }
        @keyframes marquee { 0% { transform: translateX(0); } 100% { transform: translateX(-100%); } }

        /* ===== Header Nav ===== */
        .header-nav { display: none; gap: 1.5rem; align-items: center; }
        @media (min-width: 768px) { .header-nav { display: flex; } }
        .nav-link { font-size: 0.875rem; font-weight: 700; color: rgba(255, 255, 255, 0.9); text-decoration: none; transition: color 0.2s ease; }
        .nav-link:hover { color: white; }

        /* ===== New Sections (Vanilla CSS) ===== */
        .section-container { position: relative; z-index: 10; max-width: 1200px; margin: 0 auto; padding: 4rem 1.5rem; }
        .section-header-custom { text-align: center; margin-bottom: 2.5rem; }
        .section-badge { display: inline-block; padding: 0.375rem 1rem; border-radius: 999px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem; }
        .badge-blue { background: #eff6ff; color: #1d4ed8; }
        .badge-emerald { background: #ecfdf5; color: #047857; }
        .badge-amber { background: #fffbeb; color: #b45309; }
        .badge-slate { background: #f1f5f9; color: #475569; }
        
        .section-title-custom { font-size: clamp(1.5rem, 4vw, 2.25rem); font-weight: 800; color: #0f172a; margin-bottom: 0.5rem; }
        .section-desc-custom { color: #64748b; font-size: 0.9375rem; }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 4rem; }
        .stat-card-custom { background: white; padding: 1.75rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: all 0.3s ease; }
        .stat-card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: var(--primary); }
        .stat-icon-box { width: 3rem; height: 3rem; border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1.25rem; }
        .stat-label-custom { font-size: 0.75rem; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; }
        .stat-value-custom { font-size: 2rem; font-weight: 800; color: #0f172a; }
        .stat-subtext-custom { font-size: 0.75rem; color: #94a3b8; margin-top: 0.25rem; }

        /* Paths Grid */
        .paths-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.25rem; margin-bottom: 4rem; }
        .path-card-custom { background: white; border-radius: 1.25rem; overflow: hidden; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); transition: all 0.3s ease; display: flex; flex-direction: column; }
        .path-card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .path-accent-line { height: 6px; width: 100%; }
        .path-body { padding: 1.5rem; }
        .path-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .path-icon-sm { width: 2.5rem; height: 2.5rem; border-radius: 0.625rem; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; }
        .path-status-badge { padding: 0.25rem 0.625rem; border-radius: 999px; font-size: 0.6875rem; font-weight: 800; }
        .path-name-custom { font-size: 1.125rem; font-weight: 800; color: #0f172a; margin-bottom: 1rem; }
        .progress-track { width: 100%; height: 0.625rem; background: #f1f5f9; border-radius: 999px; margin-bottom: 0.75rem; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 999px; transition: width 0.7s ease; }
        .path-meta { display: flex; justify-content: space-between; font-size: 0.75rem; color: #64748b; }
        .path-status-text { font-size: 0.75rem; font-weight: 800; margin-top: 0.75rem; }

        /* Timeline Grid */
        .timeline-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.25rem; margin-bottom: 4rem; }
        .timeline-card-custom { background: white; padding: 1.5rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center; transition: all 0.3s ease; }
        .timeline-card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .timeline-icon-box { width: 3.5rem; height: 3.5rem; border-radius: 1rem; border: 2px solid; display: flex; align-items: center; justify-content: center; font-size: 1.75rem; margin: 0 auto 1.25rem; }
        .timeline-step { display: inline-block; padding: 0.2rem 0.75rem; border-radius: 999px; font-size: 0.625rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem; }
        .timeline-title-custom { font-size: 1rem; font-weight: 800; color: #0f172a; margin-bottom: 0.5rem; }
        .timeline-date-custom { font-size: 0.8125rem; font-weight: 600; color: #64748b; }

        /* Menu Grid */
        .menu-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 1rem; margin-bottom: 4rem; }
        .menu-card-custom { background: white; padding: 1.25rem; border-radius: 1.25rem; border: 1px solid rgba(0,0,0,0.04); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); text-align: center; text-decoration: none; transition: all 0.3s ease; display: flex; flex-direction: column; align-items: center; }
        .menu-card-custom:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border-color: var(--primary); }
        .menu-icon-box { width: 3rem; height: 3rem; border-radius: 0.875rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 0.75rem; transition: transform 0.3s ease; }
        .menu-card-custom:hover .menu-icon-box { transform: scale(1.1); }
        .menu-label-custom { font-size: 0.875rem; font-weight: 800; color: #334155; }

        /* CTA Section */
        .cta-box-custom { background: linear-gradient(135deg, #1e293b, #0f172a); border-radius: 2rem; padding: 3rem 1.5rem; text-align: center; color: white; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); }
        .cta-title-custom { font-size: clamp(1.5rem, 5vw, 2.25rem); font-weight: 800; margin-bottom: 0.75rem; }
        .cta-desc-custom { color: #94a3b8; font-size: 1rem; max-width: 480px; margin: 0 auto 2rem; }
        .cta-btns-row { display: flex; flex-direction: column; gap: 1rem; justify-content: center; align-items: center; }
        @media (min-width: 640px) { .cta-btns-row { flex-direction: row; } }
        .cta-btn-main { background: #facc15; color: #0f172a; padding: 0.875rem 2rem; border-radius: 999px; font-weight: 800; text-decoration: none; box-shadow: 0 10px 15px -3px rgba(250, 204, 21, 0.2); transition: all 0.3s ease; }
        .cta-btn-main:hover { background: #eab308; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(250, 204, 21, 0.4); }
        .cta-btn-outline { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: white; padding: 0.875rem 2rem; border-radius: 999px; font-weight: 800; text-decoration: none; backdrop-filter: blur(8px); transition: all 0.3s ease; }
        .cta-btn-outline:hover { background: rgba(255,255,255,0.1); transform: translateY(-2px); }

        /* ===== Footer ===== */
        .footer { width: 100%; padding: 2.5rem; text-align: center; font-size: 0.875rem; color: #94a3b8; background: #1e293b; z-index: 10; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer p { margin-top: 0.5rem; opacity: 0.6; }
    </style>
</head>
<body>
    <!-- Background -->
    <div class="bg-gradient"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="dot-pattern"></div>

    <!-- Header -->
    @include('frontend.partials.header')

    <!-- 1. Hero Section -->
    @include('frontend.partials.hero')

    <!-- 2. Marquee Section (Running Text) -->
    @include('frontend.partials.marquee')

    <!-- 3. Statistik Ringkas (Live) -->
    @php
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;
        $totalDT = 0;
        $totalPendaftar = 0;
        $admissionPaths = collect();

        if ($activeYear) {
            $schoolQuery = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id));
            if ($currentSchool) $schoolQuery->where('id', $currentSchool->id);
            $schools = $schoolQuery->get();
            $totalDT = $schools->sum('daya_tampung');

            $pendaftarQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);
            if ($currentSchool) $pendaftarQuery->where('school_info_id', $currentSchool->id);
            $totalPendaftar = $pendaftarQuery->count();

            $pathQuery = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)->where('status', true);
            if ($currentSchool) $pathQuery->where('school_info_id', $currentSchool->id);
            $admissionPaths = $pathQuery->get();
        }
        $rasio = $totalDT > 0 ? round($totalPendaftar / $totalDT, 2) : 0;
        $sisaKursi = max($totalDT - $totalPendaftar, 0);
    @endphp

    <section class="section-container">
        <!-- Section: Statistik Ringkas -->
        <div class="section-header-custom">
            <span class="section-badge badge-blue">📊 Data Real-Time</span>
            <h2 class="section-title-custom">Statistik Pendaftaran</h2>
            <p class="section-desc-custom">Data diperbarui secara otomatis setiap kali ada pendaftar baru</p>
        </div>

        <div class="stats-grid">
            <!-- Total DT -->
            <div class="stat-card-custom">
                <div class="stat-icon-box" style="background: #fff7ed; color: #f59e0b;">🏫</div>
                <p class="stat-label-custom">Daya Tampung</p>
                <p class="stat-value-custom">{{ number_format($totalDT) }}</p>
                <p class="stat-subtext-custom">Kursi tersedia</p>
            </div>
            <!-- Total Pendaftar -->
            <div class="stat-card-custom">
                <div class="stat-icon-box" style="background: #eff6ff; color: #3b82f6;">👥</div>
                <p class="stat-label-custom">Total Pendaftar</p>
                <p class="stat-value-custom" style="color: #2563eb;">{{ number_format($totalPendaftar) }}</p>
                <p class="stat-subtext-custom">Peserta terverifikasi</p>
            </div>
            <!-- Sisa Kursi -->
            <div class="stat-card-custom">
                <div class="stat-icon-box" style="background: #ecfdf5; color: #10b981;">💺</div>
                <p class="stat-label-custom">Sisa Kursi</p>
                <p class="stat-value-custom" style="color: {{ $sisaKursi > 0 ? '#059669' : '#dc2626' }};">{{ number_format($sisaKursi) }}</p>
                <p class="stat-subtext-custom">Masih tersedia</p>
            </div>
            <!-- Rasio -->
            <div class="stat-card-custom">
                <div class="stat-icon-box" style="background: #faf5ff; color: #a855f7;">📈</div>
                <p class="stat-label-custom">Rasio Persaingan</p>
                <p class="stat-value-custom" style="color: #7c3aed;">{{ $rasio }} : 1</p>
                <p class="stat-subtext-custom">Pendaftar per kursi</p>
            </div>
        </div>

        <!-- Section: Daya Tampung Per Jalur -->
        @if($admissionPaths->count() > 0)
        <div class="section-header-custom">
            <span class="section-badge badge-emerald">🎯 Jalur Pendaftaran</span>
            <h2 class="section-title-custom">Daya Tampung Per Jalur</h2>
            <p class="section-desc-custom">Pantau ketersediaan kursi pada setiap jalur pendaftaran</p>
        </div>

        <div class="paths-grid">
            @php
                $jalurStyles = [
                    ['from' => '#3b82f6', 'to' => '#2563eb', 'bg' => '#eff6ff', 'text' => '#1d4ed8', 'icon' => '📍'],
                    ['from' => '#ef4444', 'to' => '#dc2626', 'bg' => '#fef2f2', 'text' => '#b91c1c', 'icon' => '🤝'],
                    ['from' => '#10b981', 'to' => '#059669', 'bg' => '#ecfdf5', 'text' => '#047857', 'icon' => '🏆'],
                    ['from' => '#f59e0b', 'to' => '#d97706', 'bg' => '#fffbeb', 'text' => '#b45309', 'icon' => '🚚'],
                    ['from' => '#8b5cf6', 'to' => '#7c3aed', 'bg' => '#f5f3ff', 'text' => '#6d28d9', 'icon' => '📌'],
                ];
            @endphp
            @foreach($admissionPaths as $i => $path)
                @php
                    $style = $jalurStyles[$i % count($jalurStyles)];
                    $pendaftarJalur = \App\Models\Student::where('admission_path_id', $path->id)
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])->count();
                    $persen = $path->kuota > 0 ? min(round(($pendaftarJalur / $path->kuota) * 100), 100) : 0;
                    $sisaJalur = max($path->kuota - $pendaftarJalur, 0);
                @endphp
                <div class="path-card-custom">
                    <div class="path-accent-line" style="background: linear-gradient(90deg, {{ $style['from'] }}, {{ $style['to'] }});"></div>
                    <div class="path-body">
                        <div class="path-top">
                            <div class="path-icon-sm" style="background: {{ $style['bg'] }}; color: {{ $style['text'] }};">{{ $style['icon'] }}</div>
                            <span class="path-status-badge" style="background: {{ $style['bg'] }}; color: {{ $style['text'] }};">{{ $persen }}% terisi</span>
                        </div>
                        <h3 class="path-name-custom">{{ $path->nama }}</h3>
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $persen }}%; background: linear-gradient(90deg, {{ $style['from'] }}, {{ $style['to'] }});"></div>
                        </div>
                        <div class="path-meta">
                            <span><strong>{{ $pendaftarJalur }}</strong> pendaftar</span>
                            <span>dari <strong>{{ $path->kuota }}</strong> kursi</span>
                        </div>
                        @if($sisaJalur > 0)
                            <p class="path-status-text" style="color: #059669;">✅ Sisa {{ $sisaJalur }} kursi</p>
                        @else
                            <p class="path-status-text" style="color: #dc2626;">⛔ Kuota penuh</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <!-- Section: Jadwal Penting -->
        @php
            $ppdbSchedule = null;
            if ($activeYear) {
                $ppdbSchedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)
                    ->whereNull('school_info_id')->first();
            }
            $jadwalItems = [];
            if ($ppdbSchedule) {
                if ($ppdbSchedule->tgl_pendaftaran_1) {
                    $jadwalItems[] = [
                        'icon' => '📝', 'color' => 'blue',
                        'title' => 'Pendaftaran Online',
                        'date' => $ppdbSchedule->tgl_pendaftaran_1->translatedFormat('d M Y') . ($ppdbSchedule->tgl_pendaftaran_3 ? ' - ' . $ppdbSchedule->tgl_pendaftaran_3->translatedFormat('d M Y') : ''),
                    ];
                }
                if ($ppdbSchedule->tgl_analisis_mulai) {
                    $jadwalItems[] = [
                        'icon' => '🔍', 'color' => 'amber',
                        'title' => 'Verifikasi Berkas',
                        'date' => $ppdbSchedule->tgl_analisis_mulai->translatedFormat('d M Y') . ($ppdbSchedule->tgl_analisis_selesai ? ' - ' . $ppdbSchedule->tgl_analisis_selesai->translatedFormat('d M Y') : ''),
                    ];
                }
                if ($ppdbSchedule->tgl_pengumuman) {
                    $jadwalItems[] = [
                        'icon' => '📢', 'color' => 'emerald',
                        'title' => 'Pengumuman Hasil',
                        'date' => $ppdbSchedule->tgl_pengumuman->translatedFormat('d M Y'),
                    ];
                }
                if ($ppdbSchedule->tgl_daftar_ulang_1) {
                    $jadwalItems[] = [
                        'icon' => '✅', 'color' => 'purple',
                        'title' => 'Daftar Ulang',
                        'date' => $ppdbSchedule->tgl_daftar_ulang_1->translatedFormat('d M Y') . ($ppdbSchedule->tgl_daftar_ulang_2 ? ' - ' . $ppdbSchedule->tgl_daftar_ulang_2->translatedFormat('d M Y') : ''),
                    ];
                }
            }
        @endphp

        <!-- Section: Jadwal Penting -->
        @if(count($jadwalItems) > 0)
        <div class="section-header-custom">
            <span class="section-badge badge-amber">📅 Timeline</span>
            <h2 class="section-title-custom">Jadwal Penting SPMB</h2>
            <p class="section-desc-custom">Catat dan jangan lewatkan setiap tahapan pendaftaran</p>
        </div>

        <div class="timeline-grid">
            @php
                $timelineStyles = [
                    'blue' => ['bg' => '#eff6ff', 'text' => '#1d4ed8', 'border' => '#bfdbfe'],
                    'amber' => ['bg' => '#fffbeb', 'text' => '#b45309', 'border' => '#fde68a'],
                    'emerald' => ['bg' => '#ecfdf5', 'text' => '#047857', 'border' => '#a7f3d0'],
                    'purple' => ['bg' => '#f5f3ff', 'text' => '#6d28d9', 'border' => '#ddd6fe'],
                ];
            @endphp
            @foreach($jadwalItems as $idx => $item)
                @php $ts = $timelineStyles[$item['color']] ?? $timelineStyles['blue']; @endphp
                <div class="timeline-card-custom">
                    <div class="timeline-icon-box" style="background: {{ $ts['bg'] }}; color: {{ $ts['text'] }}; border-color: {{ $ts['border'] }};">
                        {{ $item['icon'] }}
                    </div>
                    <div class="timeline-step" style="background: {{ $ts['bg'] }}; color: {{ $ts['text'] }};">Tahap {{ $idx + 1 }}</div>
                    <h3 class="timeline-title-custom">{{ $item['title'] }}</h3>
                    <p class="timeline-date-custom">{{ $item['date'] }}</p>
                </div>
            @endforeach
        </div>
        @endif

        <!-- Section: Akses Cepat -->
        <div class="section-header-custom">
            <span class="section-badge badge-slate">🔗 Akses Cepat</span>
            <h2 class="section-title-custom">Menu Utama</h2>
        </div>

        <div class="menu-grid">
            <a href="{{ public_url('/informasi') }}" class="menu-card-custom">
                <div class="menu-icon-box" style="background: #eff6ff;">📋</div>
                <p class="menu-label-custom">Informasi</p>
            </a>
            <a href="{{ public_url('/rekapitulasi') }}" class="menu-card-custom">
                <div class="menu-icon-box" style="background: #ecfdf5;">📊</div>
                <p class="menu-label-custom">Statistik</p>
            </a>
            @if(get_setting('enable_peringkat', true))
            <a href="{{ public_url('/peringkat') }}" class="menu-card-custom">
                <div class="menu-icon-box" style="background: #fffbeb;">🏆</div>
                <p class="menu-label-custom">Peringkat</p>
            </a>
            @endif
            <a href="{{ public_url('/pengumuman') }}" class="menu-card-custom">
                <div class="menu-icon-box" style="background: #f5f3ff;">📢</div>
                <p class="menu-label-custom">Pengumuman</p>
            </a>
            <a href="{{ url('/login') }}" class="menu-card-custom">
                <div class="menu-icon-box" style="background: #fef2f2;">🔐</div>
                <p class="menu-label-custom">Login</p>
            </a>
        </div>

        <!-- CTA Section -->
        <div class="cta-box-custom">
            <h2 class="cta-title-custom">Siap Mendaftar?</h2>
            <p class="cta-desc-custom">Baca informasi lengkap, periksa kuota jalur, dan daftarkan diri Anda sekarang juga sebelum kuota terpenuhi.</p>
            <div class="cta-btns-row">
                <a href="{{ public_url('/informasi') }}" class="cta-btn-main">
                    📄 Baca Informasi
                </a>
                <a href="{{ public_url('/peringkat') }}" class="cta-btn-outline">
                    🏆 Cek Peringkat
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
        <p style="margin-top: 0.5rem; opacity: 0.6;">Website Resmi Penerimaan Peserta Didik Baru</p>
    </footer>
</body>
</html>
