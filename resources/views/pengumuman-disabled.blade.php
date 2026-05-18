<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengumuman Hasil Seleksi - {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/frontend-header.css') }}">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .mesh-gradient {
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(232, 121, 249, 0.15) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(56, 189, 248, 0.15) 0px, transparent 50%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .gradient-text {
            background: linear-gradient(to right, #2563eb, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
        }
    </style>
</head>
<body class="mesh-gradient text-slate-900 min-h-screen selection:bg-blue-500/30 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('frontend.partials.header')

    <main class="max-w-4xl mx-auto px-6 py-24 md:py-32">
        {{-- Combined Card Section --}}
        <div class="glass rounded-[2rem] p-8 md:p-16 mb-12 shadow-2xl shadow-slate-500/5 text-center border border-white/50 relative overflow-hidden">
            <!-- Decorative background blurs -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-amber-100/40 rounded-full blur-3xl -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-blue-100/40 rounded-full blur-3xl -ml-20 -mb-20"></div>
            
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/80 backdrop-blur-sm border border-blue-100 rounded-full text-[10px] font-bold uppercase tracking-widest text-blue-600 shadow-sm mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    Update Realtime
                </div>
                
                <h1 class="text-3xl md:text-5xl font-black text-slate-900 leading-tight uppercase max-w-4xl mx-auto mb-4">
                    PENGUMUMAN HASIL SELEKSI PENERIMAAN SISWA BARU <br>
                    <span class="gradient-text">{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : get_setting('site_name', 'SPMB') }}</span>
                </h1>
                
                <p class="text-slate-600 text-sm md:text-base max-w-2xl mx-auto leading-relaxed mb-12">
                    Selamat datang di portal pengumuman resmi. Silakan pantau informasi terkait hasil seleksi penerimaan siswa baru sesuai dengan jadwal yang telah ditetapkan di bawah ini.
                </p>

                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-amber-400/20 blur-3xl rounded-full"></div>
                    <div class="relative w-20 h-20 mx-auto bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center text-4xl shadow-inner border border-amber-100">
                        🔒
                    </div>
                </div>
                
                <h2 class="text-2xl font-black text-slate-900 mb-6">Pengumuman Belum Dibuka</h2>
                
                @if(isset($tanggalPengumuman) && $tanggalPengumuman)
                <div class="inline-block bg-white/60 backdrop-blur-md border border-slate-200/50 rounded-2xl p-6 shadow-sm mb-10">
                    <div class="text-[10px] uppercase tracking-widest font-bold text-slate-500 mb-2">Pengumuman Pada Tanggal:</div>
                    <div class="text-xl font-black text-blue-600">
                        📆 {{ \Carbon\Carbon::parse($tanggalPengumuman)->translatedFormat('d F Y') }}
                    </div>
                </div>
                @endif

                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <a href="{{ public_url('/informasi') }}" class="px-8 py-4 bg-slate-900 text-white text-xs font-bold rounded-2xl hover:bg-slate-800 transition-all shadow-lg shadow-slate-900/20 hover:-translate-y-0.5">Lihat Jadwal Lengkap</a>
                    <a href="{{ public_url('/') }}" class="px-8 py-4 bg-white text-slate-700 text-xs font-bold rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all hover:-translate-y-0.5">Kembali Beranda</a>
                </div>
            </div>
        </div>

        {{-- Signature Section --}}
        <div class="mt-32 pt-16 border-t border-slate-200/50 flex flex-col md:flex-row justify-between items-end gap-12">
            <div class="max-w-xs text-center md:text-left">
                <div class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-4">Verifikasi Digital</div>
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white rounded-lg border border-slate-100 flex items-center justify-center text-xl shadow-sm">🛡️</div>
                    <div class="text-[10px] text-slate-500 leading-tight">
                        Dokumen ini diterbitkan secara elektronik oleh sistem SPMB Terpusat dan merupakan data resmi yang valid.
                    </div>
                </div>
            </div>

            <div class="text-center w-full md:w-64">
                <div class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-12">
                    {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->kelurahan ?? 'Kelurahan' : 'Kelurahan' }}, {{ now()->translatedFormat('d F Y') }}
                </div>
                <div class="relative inline-block mb-12">
                    <div class="absolute inset-0 bg-blue-500/5 blur-xl rounded-full"></div>
                    <div class="relative text-[10px] text-blue-600/30 font-serif italic">Digital Signature Verified</div>
                </div>
                <div class="text-sm font-black text-slate-900">
                    {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_ketua_panitia ?? '................................' : '................................' }}
                </div>
                <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-tighter">
                    NIP. {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nip_ketua_panitia ?? '....................' : '....................' }}
                </div>
            </div>
        </div>
    </main>

    <footer class="max-w-4xl mx-auto px-6 py-12 text-center">
        <div class="h-px bg-slate-200/50 w-full mb-8"></div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : 'Portal SPMB' }} • Digital Excellence
        </p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Modern Portal Loaded');
        });
    </script>
</body>
</html>
