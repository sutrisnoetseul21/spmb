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

        /* ===== Main Content (Original Cards) ===== */
        .main {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 1200px;
            padding: 4rem 2rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .section-title { font-size: 2rem; font-weight: 800; margin-bottom: 3rem; color: #1e293b; }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            width: 100%;
        }
        .card {
            background: white;
            padding: 2rem;
            border-radius: 1.25rem;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.03);
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1); border-color: var(--primary); }
        .card-icon { width: 3.5rem; height: 3.5rem; border-radius: 1rem; display: flex; align-items: center; justify-content: center; margin-bottom: 1.25rem; }
        .card-icon-informasi { background: #eff6ff; color: #3b82f6; }
        .card-icon-kuota { background: #fff7ed; color: #f97316; }
        .card-icon-peringkat { background: #f0fdf4; color: #22c55e; }
        .card-icon-statistik { background: #faf5ff; color: #a855f7; }
        .card-label { font-size: 1rem; font-weight: 700; color: #334155; }

        /* Google Button */
        .google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.875rem;
            width: 100%;
            max-width: 24rem;
            padding: 0.9375rem 1.75rem;
            margin-top: 3rem;
            background: white;
            color: #334155;
            border: 1.5px solid rgba(0,0,0,0.08);
            border-radius: 0.875rem;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .google-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .google-btn svg { width: 1.375rem; height: 1.375rem; }

        /* ===== Footer ===== */
        .footer { width: 100%; padding: 2.5rem; text-align: center; font-size: 0.875rem; color: #94a3b8; background: #1e293b; z-index: 10; }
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

    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <!-- Section: Statistik Ringkas -->
        <div class="text-center mb-10">
            <span class="inline-block px-4 py-1.5 bg-blue-50 text-blue-700 rounded-full text-xs font-bold uppercase tracking-widest mb-3">📊 Data Real-Time</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Statistik Pendaftaran</h2>
            <p class="text-slate-500 mt-2 text-sm">Data diperbarui secara otomatis setiap kali ada pendaftar baru</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-16">
            <!-- Total DT -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-2xl mb-4">🏫</div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Daya Tampung</p>
                <p class="text-3xl font-extrabold text-slate-800">{{ number_format($totalDT) }}</p>
                <p class="text-xs text-slate-400 mt-1">Kursi tersedia</p>
            </div>
            <!-- Total Pendaftar -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-2xl mb-4">👥</div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total Pendaftar</p>
                <p class="text-3xl font-extrabold text-blue-600">{{ number_format($totalPendaftar) }}</p>
                <p class="text-xs text-slate-400 mt-1">Peserta terverifikasi</p>
            </div>
            <!-- Sisa Kursi -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-2xl mb-4">💺</div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Sisa Kursi</p>
                <p class="text-3xl font-extrabold {{ $sisaKursi > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($sisaKursi) }}</p>
                <p class="text-xs text-slate-400 mt-1">Masih tersedia</p>
            </div>
            <!-- Rasio -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-2xl mb-4">📈</div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Rasio Persaingan</p>
                <p class="text-3xl font-extrabold text-purple-600">{{ $rasio }} : 1</p>
                <p class="text-xs text-slate-400 mt-1">Pendaftar per kursi</p>
            </div>
        </div>

        <!-- Section: Daya Tampung Per Jalur -->
        @if($admissionPaths->count() > 0)
        <div class="text-center mb-10">
            <span class="inline-block px-4 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold uppercase tracking-widest mb-3">🎯 Jalur Pendaftaran</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Daya Tampung Per Jalur</h2>
            <p class="text-slate-500 mt-2 text-sm">Pantau ketersediaan kursi pada setiap jalur pendaftaran</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-{{ min($admissionPaths->count(), 4) }} gap-5 mb-16">
            @php
                $jalurColors = [
                    ['from' => '#3b82f6', 'to' => '#2563eb', 'bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'icon' => '📍'],
                    ['from' => '#ef4444', 'to' => '#dc2626', 'bg' => 'bg-red-50', 'text' => 'text-red-700', 'icon' => '🤝'],
                    ['from' => '#10b981', 'to' => '#059669', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'icon' => '🏆'],
                    ['from' => '#f59e0b', 'to' => '#d97706', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'icon' => '🚚'],
                    ['from' => '#8b5cf6', 'to' => '#7c3aed', 'bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'icon' => '📌'],
                ];
            @endphp
            @foreach($admissionPaths as $i => $path)
                @php
                    $color = $jalurColors[$i % count($jalurColors)];
                    $pendaftarJalur = \App\Models\Student::where('admission_path_id', $path->id)
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])->count();
                    $persen = $path->kuota > 0 ? min(round(($pendaftarJalur / $path->kuota) * 100), 100) : 0;
                    $sisaJalur = max($path->kuota - $pendaftarJalur, 0);
                @endphp
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300">
                    <div class="h-1.5" style="background: linear-gradient(90deg, {{ $color['from'] }}, {{ $color['to'] }});"></div>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-10 h-10 {{ $color['bg'] }} rounded-lg flex items-center justify-center text-xl">{{ $color['icon'] }}</div>
                            <span class="text-xs font-bold {{ $color['text'] }} {{ $color['bg'] }} px-2.5 py-1 rounded-full">{{ $persen }}% terisi</span>
                        </div>
                        <h3 class="font-extrabold text-slate-800 text-lg mb-3">{{ $path->nama }}</h3>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 mb-3">
                            <div class="h-2.5 rounded-full transition-all duration-700" style="width: {{ $persen }}%; background: linear-gradient(90deg, {{ $color['from'] }}, {{ $color['to'] }});"></div>
                        </div>
                        <div class="flex justify-between text-xs text-slate-500">
                            <span><strong class="text-slate-700">{{ $pendaftarJalur }}</strong> pendaftar</span>
                            <span>dari <strong class="text-slate-700">{{ $path->kuota }}</strong> kursi</span>
                        </div>
                        @if($sisaJalur > 0)
                            <p class="text-xs text-emerald-600 font-bold mt-2">✅ Sisa {{ $sisaJalur }} kursi</p>
                        @else
                            <p class="text-xs text-red-600 font-bold mt-2">⛔ Kuota penuh</p>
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

        @if(count($jadwalItems) > 0)
        <div class="text-center mb-10">
            <span class="inline-block px-4 py-1.5 bg-amber-50 text-amber-700 rounded-full text-xs font-bold uppercase tracking-widest mb-3">📅 Timeline</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Jadwal Penting SPMB</h2>
            <p class="text-slate-500 mt-2 text-sm">Catat dan jangan lewatkan setiap tahapan pendaftaran</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-16">
            @foreach($jadwalItems as $idx => $item)
            @php
                $colorMap = [
                    'blue' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'border' => 'border-blue-200'],
                    'amber' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
                    'emerald' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
                    'purple' => ['bg' => 'bg-purple-50', 'text' => 'text-purple-700', 'border' => 'border-purple-200'],
                ];
                $c = $colorMap[$item['color']] ?? $colorMap['blue'];
            @endphp
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center">
                <div class="w-14 h-14 {{ $c['bg'] }} rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4 {{ $c['border'] }} border-2">
                    {{ $item['icon'] }}
                </div>
                <div class="inline-block px-3 py-1 {{ $c['bg'] }} {{ $c['text'] }} rounded-full text-[10px] font-bold uppercase tracking-wider mb-3">Tahap {{ $idx + 1 }}</div>
                <h3 class="font-extrabold text-slate-800 mb-2">{{ $item['title'] }}</h3>
                <p class="text-sm font-semibold text-slate-500">{{ $item['date'] }}</p>
            </div>
            @endforeach
        </div>
        @endif

        <!-- Section: Quick Links / Menu Utama -->
        <div class="text-center mb-10">
            <span class="inline-block px-4 py-1.5 bg-slate-100 text-slate-600 rounded-full text-xs font-bold uppercase tracking-widest mb-3">🔗 Akses Cepat</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800">Menu Utama</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-16">
            <a href="{{ public_url('/informasi') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">📋</div>
                <p class="font-bold text-slate-700 text-sm">Informasi</p>
            </a>
            <a href="{{ public_url('/rekapitulasi') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group">
                <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">📊</div>
                <p class="font-bold text-slate-700 text-sm">Statistik</p>
            </a>
            @if(get_setting('enable_peringkat', true))
            <a href="{{ public_url('/peringkat') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group">
                <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">🏆</div>
                <p class="font-bold text-slate-700 text-sm">Peringkat</p>
            </a>
            @endif
            <a href="{{ public_url('/pengumuman') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group">
                <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">📢</div>
                <p class="font-bold text-slate-700 text-sm">Pengumuman</p>
            </a>
            <a href="{{ url('/login') }}" class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 text-center group">
                <div class="w-12 h-12 bg-red-50 rounded-xl flex items-center justify-center text-xl mx-auto mb-3 group-hover:scale-110 transition-transform">🔐</div>
                <p class="font-bold text-slate-700 text-sm">Login</p>
            </a>
        </div>

        <!-- CTA Section -->
        <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-3xl p-10 sm:p-14 text-center text-white shadow-2xl">
            <h2 class="text-2xl sm:text-3xl font-extrabold mb-3">Siap Mendaftar?</h2>
            <p class="text-slate-300 mb-8 max-w-md mx-auto">Baca informasi lengkap, periksa kuota jalur, dan daftarkan diri Anda sekarang juga sebelum kuota terpenuhi.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ public_url('/informasi') }}" class="inline-flex items-center justify-center gap-2 bg-yellow-400 hover:bg-yellow-500 text-slate-900 px-8 py-3.5 rounded-full font-extrabold shadow-lg shadow-yellow-400/20 hover:scale-105 active:scale-95 transition-all">
                    📄 Baca Informasi
                </a>
                <a href="{{ public_url('/peringkat') }}" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-8 py-3.5 rounded-full font-extrabold backdrop-blur-md hover:scale-105 active:scale-95 transition-all">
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
