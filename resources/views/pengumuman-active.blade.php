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
                       class="pdf-link flex items-center justify-center gap-3 px-8 py-5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-sm font-extrabold rounded-2xl hover:shadow-xl hover:shadow-blue-500/20 hover:-translate-y-0.5 transition-all active:scale-95 {{ !get_setting('file_sk_pengumuman') ? 'opacity-50 cursor-not-allowed' : '' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Lihat Surat Keputusan
                    </a>
                    
                    <a href="{{ get_setting('file_daftar_siswa') ? asset('storage/' . get_setting('file_daftar_siswa')) : '#' }}" 
                       target="_blank" 
                       class="pdf-link flex items-center justify-center gap-3 px-8 py-5 bg-white text-blue-600 border border-blue-100 text-sm font-extrabold rounded-2xl hover:shadow-xl hover:-translate-y-0.5 transition-all active:scale-95 {{ !get_setting('file_daftar_siswa') ? 'opacity-50 cursor-not-allowed' : '' }}">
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

    <!-- PDF Viewer Modal -->
    <div id="pdfModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 md:p-8 bg-slate-900/80 backdrop-blur-sm opacity-0 transition-opacity duration-300">
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl flex flex-col overflow-hidden scale-95 transition-transform duration-300 border border-white/20" id="pdfModalContent">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 bg-slate-50/80 backdrop-blur-md">
                <h3 class="font-bold text-slate-800 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    Dokumen Pengumuman
                </h3>
                <div class="flex items-center gap-3">
                    <a href="#" id="pdfDownloadBtn" target="_blank" download class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center gap-2 hover:-translate-y-0.5 active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download PDF
                    </a>
                    <button id="closePdfModal" class="p-2.5 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all active:scale-95 group">
                        <svg class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="flex-1 bg-slate-200/50 p-2 md:p-3 relative">
                <!-- Loading indicator -->
                <div id="pdfLoading" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-50 z-10">
                    <div class="w-12 h-12 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin mb-4"></div>
                    <p class="text-sm font-bold text-slate-400 animate-pulse tracking-widest uppercase">Memuat Dokumen...</p>
                </div>
                <iframe id="pdfFrame" class="w-full h-full rounded-2xl shadow-inner border border-slate-200 bg-white" src=""></iframe>
            </div>
        </div>
    </div>

    <footer class="max-w-4xl mx-auto px-6 py-12 text-center">
        <div class="h-px bg-slate-200/50 w-full mb-8"></div>
        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-[0.3em]">
            &copy; {{ date('Y') }} {{ (isset($currentSchool) && $currentSchool) ? $currentSchool->nama_sekolah : 'Portal SPMB' }} • Digital Excellence
        </p>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Modern Portal Loaded');

            // PDF Viewer Logic
            const pdfLinks = document.querySelectorAll('.pdf-link');
            const pdfModal = document.getElementById('pdfModal');
            const pdfModalContent = document.getElementById('pdfModalContent');
            const closePdfModal = document.getElementById('closePdfModal');
            const pdfFrame = document.getElementById('pdfFrame');
            const pdfDownloadBtn = document.getElementById('pdfDownloadBtn');
            const pdfLoading = document.getElementById('pdfLoading');

            // Detect if mobile (screen width < 768px or touch device)
            const isMobile = window.matchMedia("(max-width: 767px)").matches || 
                             ('ontouchstart' in window) || 
                             (navigator.maxTouchPoints > 0);

            pdfLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    const href = link.getAttribute('href');
                    if (!href || href === '#') return;

                    // If it's a PC, prevent default and show modal
                    if (!isMobile) {
                        e.preventDefault();
                        
                        pdfFrame.src = href;
                        pdfDownloadBtn.href = href;
                        
                        pdfModal.classList.remove('hidden');
                        pdfModal.classList.add('flex');
                        
                        pdfLoading.style.display = 'flex';
                        
                        // Trigger reflow
                        void pdfModal.offsetWidth; 
                        
                        // Animate in
                        pdfModal.classList.remove('opacity-0');
                        pdfModalContent.classList.remove('scale-95');
                    }
                });
            });

            // Hide loading when iframe loads
            if (pdfFrame) {
                pdfFrame.addEventListener('load', () => {
                    pdfLoading.style.display = 'none';
                });
            }

            const closeModal = () => {
                pdfModal.classList.add('opacity-0');
                pdfModalContent.classList.add('scale-95');
                
                setTimeout(() => {
                    pdfModal.classList.remove('flex');
                    pdfModal.classList.add('hidden');
                    pdfFrame.src = ''; 
                }, 300);
            };

            if (closePdfModal) closePdfModal.addEventListener('click', closeModal);
            if (pdfModal) {
                pdfModal.addEventListener('click', (e) => {
                    if (e.target === pdfModal) closeModal();
                });
            }
        });
    </script>
</body>
</html>
