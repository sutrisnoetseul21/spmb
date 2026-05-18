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
        .search-banner {
            background: linear-gradient(135deg, #0077b6, #00b4d8);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            text-align: center;
            margin-bottom: 2.5rem;
            color: white;
            box-shadow: 0 4px 15px rgba(0,119,182,0.15);
        }
        .search-banner h1 {
            font-size: 1.875rem;
            font-weight: 800;
            margin-bottom: 0.375rem;
            letter-spacing: -0.02em;
        }
        .search-banner h2 {
            font-size: 1.5rem;
            font-weight: 700;
            opacity: 0.95;
            margin-bottom: 0.375rem;
        }
        .search-banner p {
            font-size: 0.9375rem;
            font-weight: 700;
            opacity: 0.85;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body class="mesh-gradient text-slate-900 min-h-screen selection:bg-blue-500/30 theme-{{ get_setting('app_theme', 'ocean-blue') }}">
    @include('frontend.partials.header')

    <main class="max-w-4xl mx-auto px-6 pt-[5rem] pb-24">
        <div class="search-banner">
            <h1>PENGUMUMAN HASIL SELEKSI</h1>
            <h2>{{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : 'SMP NEGERI 3 KEDUNGREJA' }}</h2>
            <p>PORTAL RESMI PENGUMUMAN SELEKSI PENERIMAAN SISWA BARU</p>
        </div>

        {{-- Combined Card Section --}}
        <div class="glass rounded-[2rem] p-8 md:p-16 mb-12 shadow-2xl shadow-blue-500/10 text-center border border-white/50 relative overflow-hidden">
            <!-- Decorative background blurs -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-100/50 rounded-full blur-3xl -mr-20 -mt-20"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-indigo-100/50 rounded-full blur-3xl -ml-20 -mb-20"></div>
            
            <div class="relative z-10">
                <p class="text-slate-600 text-sm md:text-base max-w-2xl mx-auto leading-relaxed mb-12">
                    Selamat! Kami ucapkan kepada seluruh siswa-siswi yang telah dinyatakan <strong class="text-emerald-600">DITERIMA</strong>. Silakan unduh dokumen Surat Keputusan Kepala Sekolah beserta lampiran Daftar Siswa di bawah ini untuk mengecek nama-nama yang lolos seleksi.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
                    <a href="{{ get_setting('file_sk_pengumuman') ? asset('storage/' . get_setting('file_sk_pengumuman')) : '#' }}" 
                       target="_blank" 
                       class="flex items-center justify-center gap-3 px-8 py-5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-extrabold rounded-2xl hover:shadow-xl hover:shadow-blue-500/20 hover:-translate-y-0.5 transition-all active:scale-95 {{ !get_setting('file_sk_pengumuman') ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Lihat Surat Keputusan
                    </a>
                    
                    <a href="{{ get_setting('file_daftar_siswa') ? asset('storage/' . get_setting('file_daftar_siswa')) : '#' }}" 
                       target="_blank" 
                       class="flex items-center justify-center gap-3 px-8 py-5 bg-white text-blue-600 border border-blue-100 text-sm font-extrabold rounded-2xl hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95 {{ !get_setting('file_daftar_siswa') ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        Lihat Daftar Siswa Diterima
                    </a>
                </div>

                @php
                    $tglMulai = $schedule?->tgl_daftar_ulang_mulai ?? $schedule?->tgl_daftar_ulang_1;
                    $tglSelesai = $schedule?->tgl_daftar_ulang_selesai ?? $schedule?->tgl_daftar_ulang_2;
                @endphp
                
                @if($schedule && $tglMulai)
                <div class="inline-block bg-white/60 backdrop-blur-md border border-blue-100/50 shadow-sm rounded-2xl p-6 text-left w-full max-w-lg mx-auto">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl shrink-0">
                            📅
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 mb-1">Informasi Daftar Ulang</h4>
                            <p class="text-[11px] text-slate-500 mb-4 leading-relaxed">
                                Bagi siswa yang dinyatakan <strong class="text-emerald-600">DITERIMA</strong>, diwajibkan untuk melakukan daftar ulang ke sekolah tujuan sesuai dengan jadwal berikut:
                            </p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Mulai</div>
                                    <div class="font-black text-slate-900 text-sm">{{ \Carbon\Carbon::parse($tglMulai)->locale('id')->isoFormat('D MMMM Y') }}</div>
                                </div>
                                <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-sm">
                                    <div class="text-[9px] font-bold text-slate-400 uppercase tracking-widest mb-1">Berakhir</div>
                                    <div class="font-black text-slate-900 text-sm">{{ $tglSelesai ? \Carbon\Carbon::parse($tglSelesai)->locale('id')->isoFormat('D MMMM Y') : '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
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
