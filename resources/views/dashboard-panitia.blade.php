<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Panitia - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/panitia-header.css') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: {{ get_setting('primary_color', '#6366f1') }};
            --text: #0f172a;
        }
        
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--body-bg, #f8fafc);
            color: var(--text-primary, #0f172a);
            min-height: 100vh;
        }

        /* Banner */
        .page-banner {
            background: linear-gradient(135deg, var(--banner-from, #0077b6) 0%, var(--banner-mid, #00b4d8) 50%, var(--banner-to, #48cae4) 100%);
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
            background: linear-gradient(90deg, var(--header-from, #0077b6), var(--header-to, #00b4d8));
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
    </style>
</head>
<body class="theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('panitia.partials.header')

    <div class="page-banner">
        <div class="banner-content">
            <h1>Beranda Panitia</h1>
            <p>Selamat datang di sistem manajemen pendaftaran peserta didik baru.</p>
        </div>
    </div>

    <div class="dashboard-container">
        <!-- BARIS 1 -->
        <!-- 1. Input Siswa Baru -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['registrasi']) && Auth::user()->dashboard_permissions['registrasi']))
        <a href="{{ public_url('/pendaftaran') }}" class="menu-card card-primary">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z" />
                </svg>
            </div>
            <h2 class="menu-title">Registrasi Siswa Baru</h2>
            <p class="menu-desc">Formulir pendaftaran untuk menginput data peserta didik baru secara manual.</p>
        </a>
        @endif

        <!-- 2. Daftar Peserta -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['daftar_peserta']) && Auth::user()->dashboard_permissions['daftar_peserta']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
        <a href="{{ public_url('/daftar-peserta') }}" class="menu-card card-success">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Daftar Peserta</h2>
            <p class="menu-desc">Kelola dan pantau seluruh peserta didik yang telah terdaftar di sekolah ini.</p>
        </a>
        @endif

        <!-- 3. Pindah Jalur -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['pindah_jalur']) && Auth::user()->dashboard_permissions['pindah_jalur']))
        <a href="{{ public_url('/pindah-jalur') }}" class="menu-card card-purple">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                </svg>
            </div>
            <h2 class="menu-title">Pindah Jalur</h2>
            <p class="menu-desc">Pindahkan peserta didik antar jalur pendaftaran jika diperlukan.</p>
        </a>
        @endif

        <!-- BARIS 2 -->
        <!-- 4. Cabut Berkas -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['cabut_berkas']) && Auth::user()->dashboard_permissions['cabut_berkas']))
        <a href="{{ public_url('/cabut-berkas') }}" class="menu-card card-danger">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <h2 class="menu-title">Cabut Berkas</h2>
            <p class="menu-desc">Proses pembatalan pendaftaran dan penarikan berkas peserta.</p>
        </a>
        @endif

        <!-- 5. Berkas Siswa -->
        {{-- @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['berkas_siswa']) && Auth::user()->dashboard_permissions['berkas_siswa']))
        <a href="{{ public_url('/pendaftaran/berkas') }}" class="menu-card card-pink">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.31c-.191 0-.372-.076-.507-.21l-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.75" />
                </svg>
            </div>
            <h2 class="menu-title">Berkas Siswa</h2>
            <p class="menu-desc">Kelola dan verifikasi dokumen persyaratan yang diunggah oleh peserta didik.</p>
        </a>
        @endif --}}

        <!-- 6. Verifikasi dan Pengumuman -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['verifikasi']) && Auth::user()->dashboard_permissions['verifikasi']))
        <a href="{{ public_url('/verifikasi-pengumuman') }}" class="menu-card card-primary">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h2 class="menu-title">Verifikasi & Pengumuman</h2>
            <p class="menu-desc">Pusat verifikasi berkas pendaftaran dan pengelolaan pengumuman hasil seleksi siswa.</p>
        </a>
        @endif

        <!-- 6.5 Ukur Jarak -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['ukur_jarak']) && Auth::user()->dashboard_permissions['ukur_jarak']))
        <a href="{{ public_url('/ukur-jarak') }}" class="menu-card card-emerald">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Ukur Jarak</h2>
            <p class="menu-desc">Fasilitas perhitungan dan pencatatan jarak domisili pendaftar ke sekolah.</p>
        </a>
        @endif

        <!-- 7. Rekap & Laporan -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['rekap_laporan']) && Auth::user()->dashboard_permissions['rekap_laporan']))
        <a href="{{ public_url('/rekap-laporan') }}" class="menu-card card-indigo">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                </svg>
            </div>
            <h2 class="menu-title">Rekap & Laporan</h2>
            <p class="menu-desc">Ringkasan total pendaftar dan laporan harian dalam satu halaman terpadu.</p>
        </a>
        @endif

        <!-- 8. Live Ranking -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['live_ranking']) && Auth::user()->dashboard_permissions['live_ranking']))
        <a href="{{ public_url('/live-ranking') }}" class="menu-card card-warning">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
            </div>
            <h2 class="menu-title">Live Ranking</h2>
            <p class="menu-desc">Pantau peringkat pendaftar secara langsung berdasarkan kriteria seleksi.</p>
        </a>
        @endif

        <!-- BARIS 3 -->
        <!-- 9. Cetak Berkas -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']) || (isset(Auth::user()->dashboard_permissions['cetak_berkas']) && Auth::user()->dashboard_permissions['cetak_berkas']))
        <a href="{{ public_url('/cetak-berkas') }}" class="menu-card card-orange">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
                </svg>
            </div>
            <h2 class="menu-title">Cetak Berkas</h2>
            <p class="menu-desc">Cetak bukti daftar, nomor ujian, dan dokumen lainnya.</p>
        </a>
        @endif

        <!-- 10. Pengaturan SPMB -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <a href="{{ public_url('/pengaturan-spmb') }}" class="menu-card card-teal">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774a1.125 1.125 0 01.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.894.15c.542.09.94.56.94 1.11v1.094c0 .55-.398 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738a1.125 1.125 0 01-.12 1.45l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.397.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527a1.125 1.125 0 01-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.505-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.11v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.774-.773a1.125 1.125 0 011.449-.12l.738.527c.35.25.806.272 1.204.107.397-.165.71-.505.78-.929l.15-.894z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Pengaturan SPMB</h2>
            <p class="menu-desc">Pusat kendali jalur pendaftaran, jadwal/timeline, kriteria seleksi, dan profil sekolah.</p>
        </a>
        @endif

        <!-- 11. Pengaturan Aplikasi -->
        @if(Auth::user()->hasAnyRole(['superadmin', 'admin_sekolah']))
        <a href="{{ public_url('/pengaturan-aplikasi') }}" class="menu-card card-indigo">
            <div class="menu-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <h2 class="menu-title">Pengaturan Aplikasi</h2>
            <p class="menu-desc">Kelola identitas aplikasi, branding, dan konfigurasi umum sistem.</p>
        </a>
        @endif
    </div>

    <footer class="footer">
        &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'Sistem Penerimaan Murid Baru') }}
    </footer>
</body>
</html>
