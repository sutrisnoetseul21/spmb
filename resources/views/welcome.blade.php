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
            background: var(--body-bg, #f8fafc);
            color: var(--text-primary, #1e293b);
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
            height: 75vh;
            min-height: 550px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            margin-top: 5px; /* Offset for fixed header */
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
            padding-top: 120px;
        }
        .hero-welcome { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.5); }
        .hero-main-title { font-size: clamp(1.75rem, 5vw, 2.75rem); font-weight: 800; margin-bottom: 0.5rem; text-shadow: 0 2px 8px rgba(0,0,0,0.5); line-height: 1.2; }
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
            background: var(--marquee-bg, #0077b6);
            color: white;
            display: flex;
            align-items: center;
            height: 45px;
            overflow: hidden;
            position: relative;
            z-index: 10;
        }
        .marquee-label {
            background: var(--marquee-label-bg, #ffcc00);
            color: var(--marquee-label-color, #000);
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

        /* ===== Footer ===== */
        .footer { width: 100%; padding: 2.5rem; text-align: center; font-size: 0.875rem; color: #94a3b8; background: #1e293b; z-index: 10; border-top: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body class="theme-{{ get_setting('app_theme', 'ocean-blue') }}">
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

    <!-- 2.5 CTA Section -->
    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 pt-10">
        <div class="bg-gradient-to-br from-[#0077b6] to-[#0f5bd7] rounded-3xl p-8 sm:p-12 text-center text-white shadow-2xl shadow-blue-500/15 relative overflow-hidden">
            <!-- Decorative light -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 blur-[100px] -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-sky-300/15 blur-[100px] -ml-32 -mb-32"></div>
            
            <div class="relative z-10">
                <h2 class="text-2xl sm:text-3xl font-extrabold mb-3">Siap Mendaftar?</h2>
                <p class="text-blue-100 mb-8 max-w-2xl mx-auto text-sm sm:text-base">Baca informasi lengkap, periksa kuota jalur, dan daftarkan diri Anda sekarang juga sebelum kuota terpenuhi. Bagi Anda yang sudah mendaftar silakan login langsung untuk memeriksa status pendaftaran.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login-siswa') }}" class="inline-flex items-center justify-center gap-3 bg-yellow-400 hover:bg-yellow-500 text-slate-900 px-10 py-4 rounded-full font-black shadow-xl shadow-yellow-400/20 hover:scale-105 active:scale-95 transition-all">
                        <span class="text-xl">🔐</span> DAFTAR / LOGIN
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Statistik Ringkas (Live) -->
    @php
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;
        $totalDT = 0;
        $totalPendaftar = 0;
        $admissionPaths = collect();
        $scheduledDates = [];

        if ($activeYear) {
            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)->whereNull('school_info_id')->first();
            if ($schedule) {
                if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
                if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
                if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
                if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
            }

            $pathQueryDt = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
                ->where('status', true);
            if ($currentSchool) $pathQueryDt->where('school_info_id', $currentSchool->id);
            $totalDT = $pathQueryDt->sum('kuota');

            $pendaftarQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));
            if ($currentSchool) $pendaftarQuery->where('school_info_id', $currentSchool->id);
            $totalPendaftar = $pendaftarQuery->count();

            $pathQuery = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)->where('status', true);
            if ($currentSchool) $pathQuery->where('school_info_id', $currentSchool->id);
            $admissionPaths = $pathQuery->get();
        }
        $rasio = $totalDT > 0 ? round($totalPendaftar / $totalDT, 2) : 0;
        $sisaKursi = max($totalDT - $totalPendaftar, 0);
    @endphp

    <section class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-10">

        <!-- ========== CONSOLIDATED DASHBOARD ========== -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-12">

            <!-- LEFT: Statistik Pendaftaran (Donut + Numbers) -->
            <div class="lg:col-span-2 bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    <h3 class="text-xs font-black text-blue-600 uppercase tracking-widest">Statistik Pendaftaran</h3>
                </div>

                @php $persenTotal = $totalDT > 0 ? round(($totalPendaftar / $totalDT) * 100) : 0; @endphp

                <!-- Donut Chart (SVG) -->
                <div class="flex items-center justify-center mb-6">
                    <div class="relative w-44 h-44">
                        <svg viewBox="0 0 36 36" class="w-full h-full -rotate-90">
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="#f1f5f9" stroke-width="3"/>
                            <circle cx="18" cy="18" r="15.915" fill="none" stroke="url(#donutGrad)" stroke-width="3" stroke-dasharray="{{ $persenTotal }}, 100" stroke-linecap="round"/>
                            <defs><linearGradient id="donutGrad" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#0077b6"/><stop offset="100%" stop-color="#0f5bd7"/></linearGradient></defs>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-extrabold text-slate-800">{{ $persenTotal }}%</span>
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Terisi</span>
                        </div>
                    </div>
                </div>

                <!-- Mini Stats Grid -->
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-slate-50 rounded-2xl p-3 text-center">
                        <p class="text-xl font-extrabold text-slate-800">{{ number_format($totalDT) }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Daya Tampung</p>
                    </div>
                    <div class="bg-blue-50 rounded-2xl p-3 text-center">
                        <p class="text-xl font-extrabold text-blue-600">{{ number_format($totalPendaftar) }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pendaftar</p>
                    </div>
                    <div class="bg-emerald-50 rounded-2xl p-3 text-center">
                        <p class="text-xl font-extrabold {{ $sisaKursi > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ number_format($sisaKursi) }}</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Kursi</p>
                    </div>
                    <div class="bg-purple-50 rounded-2xl p-3 text-center">
                        <p class="text-xl font-extrabold text-purple-600">{{ $rasio }}:1</p>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rasio</p>
                    </div>
                </div>
            </div>

            <!-- RIGHT: Jalur Pendaftaran (Progress Bars) -->
            <div class="lg:col-span-3 bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                    <h3 class="text-xs font-black text-emerald-600 uppercase tracking-widest">Kuota Per Jalur</h3>
                </div>

                @if($admissionPaths->count() > 0)
                @php
                    $jalurColors = [
                        ['from' => '#3b82f6', 'to' => '#2563eb', 'dot' => 'bg-blue-500'],
                        ['from' => '#ef4444', 'to' => '#dc2626', 'dot' => 'bg-red-500'],
                        ['from' => '#10b981', 'to' => '#059669', 'dot' => 'bg-emerald-500'],
                        ['from' => '#f59e0b', 'to' => '#d97706', 'dot' => 'bg-amber-500'],
                        ['from' => '#8b5cf6', 'to' => '#7c3aed', 'dot' => 'bg-purple-500'],
                    ];
                @endphp
                <div class="space-y-5">
                    @foreach($admissionPaths as $i => $path)
                    @php
                        $color = $jalurColors[$i % count($jalurColors)];
                        $pendaftarJalur = \App\Models\Student::where('admission_path_id', $path->id)
                            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                            ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates))
                            ->count();
                        $persen = $path->kuota > 0 ? min(round(($pendaftarJalur / $path->kuota) * 100), 100) : 0;
                        $sisaJalur = max($path->kuota - $pendaftarJalur, 0);
                    @endphp
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 {{ $color['dot'] }} rounded-full"></span>
                                <span class="text-sm font-bold text-slate-700">{{ $path->nama }}</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-xs font-bold text-slate-500">{{ $pendaftarJalur }}/{{ $path->kuota }}</span>
                                <span class="text-xs font-black {{ $sisaJalur > 0 ? 'text-emerald-600' : 'text-red-600' }}">{{ $persen }}%</span>
                            </div>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3">
                            <div class="h-3 rounded-full transition-all duration-1000 ease-out" style="width: {{ $persen }}%; background: linear-gradient(90deg, {{ $color['from'] }}, {{ $color['to'] }});"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-slate-400 italic">Belum ada jalur pendaftaran aktif.</p>
                @endif

                <!-- Quick Links inline -->
                <div class="flex items-center gap-3 mt-8 pt-6 border-t border-slate-100">
                    <a href="{{ public_url('/informasi') }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-2xl text-xs font-bold transition-all">📋 Informasi</a>
                    <a href="{{ public_url('/rekapitulasi') }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-2xl text-xs font-bold transition-all">📊 Statistik</a>
                    <a href="{{ public_url('/pengumuman') }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-purple-50 hover:bg-purple-100 text-purple-700 rounded-2xl text-xs font-bold transition-all">📢 Pengumuman</a>
                </div>
            </div>
        </div>

        <!-- JADWAL: Horizontal Timeline -->
        @php
            $ppdbSchedule = null;
            if ($activeYear) {
                $ppdbSchedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)
                    ->whereNull('school_info_id')->first();
            }
            $jadwalItems = [];
            if ($ppdbSchedule) {
                if ($ppdbSchedule->tgl_pendaftaran_1) {
                    $endDate = $ppdbSchedule->tgl_pendaftaran_4 ?? $ppdbSchedule->tgl_pendaftaran_3 ?? $ppdbSchedule->tgl_pendaftaran_1;
                    $jadwalItems[] = ['icon' => '📝', 'color' => '#3b82f6', 'title' => 'Pendaftaran', 'date' => $ppdbSchedule->tgl_pendaftaran_1->translatedFormat('d M') . ' - ' . $endDate->translatedFormat('d M Y')];
                }
                if ($ppdbSchedule->tgl_analisis_mulai) {
                    $jadwalItems[] = ['icon' => '🔍', 'color' => '#f59e0b', 'title' => 'Verifikasi', 'date' => $ppdbSchedule->tgl_analisis_mulai->translatedFormat('d M') . ($ppdbSchedule->tgl_analisis_selesai ? ' - ' . $ppdbSchedule->tgl_analisis_selesai->translatedFormat('d M Y') : '')];
                }
                if ($ppdbSchedule->tgl_pengumuman) {
                    $jadwalItems[] = ['icon' => '📢', 'color' => '#10b981', 'title' => 'Pengumuman', 'date' => $ppdbSchedule->tgl_pengumuman->translatedFormat('d M Y')];
                }
                if ($ppdbSchedule->tgl_daftar_ulang_1) {
                    $jadwalItems[] = ['icon' => '✅', 'color' => '#8b5cf6', 'title' => 'Daftar Ulang', 'date' => $ppdbSchedule->tgl_daftar_ulang_1->translatedFormat('d M') . ($ppdbSchedule->tgl_daftar_ulang_2 ? ' - ' . $ppdbSchedule->tgl_daftar_ulang_2->translatedFormat('d M Y') : '')];
                }
            }
        @endphp

        @if(count($jadwalItems) > 0)
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sm:p-12">
            <div class="flex items-center gap-2 mb-10">
                <span class="w-2.5 h-2.5 bg-amber-500 rounded-full"></span>
                <h3 class="text-sm font-black text-amber-600 uppercase tracking-widest">Timeline Pendaftaran</h3>
            </div>

            <!-- Horizontal Stepper -->
            <div class="flex items-start justify-between relative">
                <!-- Connecting line -->
                <div class="absolute top-7 left-[10%] right-[10%] h-1 bg-slate-100"></div>

                @foreach($jadwalItems as $idx => $item)
                <div class="relative z-10 flex flex-col items-center text-center flex-1 px-1">
                    <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl mb-4 shadow-sm border-2 border-white transition-transform hover:scale-110" style="background: {{ $item['color'] }}15;">
                        {{ $item['icon'] }}
                    </div>
                    <span class="text-sm sm:text-base font-black text-slate-800 mb-1.5 tracking-tight">{{ $item['title'] }}</span>
                    <span class="text-xs sm:text-sm font-bold text-slate-500 leading-tight">{{ $item['date'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </section>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
        <p style="margin-top: 0.5rem; opacity: 0.6;">Website Resmi Penerimaan Peserta Didik Baru</p>
    </footer>
</body>
</html>
