<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    @if($isModeVerifikasi)
    {{-- ================================================================= --}}
    {{-- MODE VERIFIKASI: Layar penuh pengganti dashboard                   --}}
    {{-- Warna mengikuti primary_color dari Pengaturan SPMB                --}}
    {{-- ================================================================= --}}
    @php
        // Gradient & warna sesuai tema preset (sama dengan preview di Pengaturan Aplikasi)
        $appTheme = get_setting('app_theme', 'ocean-blue');
        $themeGradients = [
            'ocean-blue'    => ['from' => '#0077b6', 'mid' => '#0096c7', 'to' => '#48cae4', 'primary' => '#0077b6'],
            'forest-green'  => ['from' => '#065f46', 'mid' => '#10b981', 'to' => '#34d399', 'primary' => '#10b981'],
            'royal-purple'  => ['from' => '#4c1d95', 'mid' => '#7c3aed', 'to' => '#a78bfa', 'primary' => '#7c3aed'],
            'crimson-red'   => ['from' => '#7f1d1d', 'mid' => '#dc2626', 'to' => '#f87171', 'primary' => '#dc2626'],
            'midnight-dark' => ['from' => '#0f172a', 'mid' => '#1e293b', 'to' => '#334155', 'primary' => '#818cf8'],
        ];
        $tg = $themeGradients[$appTheme] ?? $themeGradients['ocean-blue'];
        $pc = $tg['primary'];
    @endphp
    <style>
        .mv-card {
            background: linear-gradient(135deg, {{ $tg['from'] }} 0%, {{ $tg['mid'] }} 55%, {{ $tg['to'] }} 100%);
            box-shadow: 0 25px 60px -12px {{ $pc }}55;
        }
        .mv-sub-card {
            background: {{ $pc }}12;
            border-color: {{ $pc }}33;
        }
        .mv-sub-icon {
            background: {{ $pc }}25;
            color: {{ $pc }};
        }
        .mv-sub-text { color: {{ $pc }}bb; }
        .mv-btn-primary { color: {{ $pc }}; }
        .mv-btn-primary:hover { background: #f8fafc; }
    </style>

    <div class="min-h-[70vh] flex items-center justify-center py-16 animate-in fade-in duration-700">
        <div class="w-full max-w-2xl mx-auto">
            {{-- Card Utama --}}
            <div class="mv-card relative rounded-[3rem] p-12 text-white overflow-hidden">
                {{-- Dekorasi latar --}}
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-72 h-72 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 -ml-10 -mb-10 w-48 h-48 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col items-center text-center">
                    {{-- Ikon Animasi --}}
                    <div class="relative mb-8">
                        {{-- Pulse rings --}}
                        <div class="absolute inset-0 rounded-full bg-white/20 animate-ping scale-110"></div>
                        <div class="absolute inset-0 rounded-full bg-white/10 animate-ping scale-125" style="animation-delay: 0.3s;"></div>
                        {{-- Ikon utama --}}
                        <div class="relative w-24 h-24 bg-white/20 backdrop-blur-md rounded-[2rem] flex items-center justify-center border-2 border-white/40 shadow-xl">
                            <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                            </svg>
                        </div>
                    </div>

                    {{-- Sapaan nama siswa --}}
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-white/70 mb-3">
                        Halo, {{ $student ? $student->nama_lengkap : ($googleData['name'] ?? 'Calon Siswa') }}
                    </p>

                    {{-- Judul Utama --}}
                    <h2 class="text-2xl md:text-3xl font-black leading-tight mb-5 tracking-tight text-white">
                        {{ $modeVerifikasiTitle ?: 'Pendaftaran Sedang dalam Tahap Verifikasi' }}
                    </h2>

                    {{-- Garis pemisah --}}
                    <div class="w-16 h-1 bg-white/30 rounded-full mb-5"></div>

                    {{-- Deskripsi --}}
                    <p class="text-white/85 font-semibold text-sm leading-relaxed max-w-md mb-8">
                        {{ $modeVerifikasiDesc ?: 'Sistem pendaftaran saat ini sedang dalam proses verifikasi berkas oleh panitia. Harap menunggu dan pantau kembali secara berkala.' }}
                    </p>

                    {{-- Status badge --}}
                    <div class="flex items-center gap-2 bg-white/15 backdrop-blur-sm border border-white/25 rounded-2xl px-5 py-3 mb-8">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white/70 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                        </span>
                        <span class="text-[10px] font-black uppercase tracking-[0.3em] text-white/90">Proses Verifikasi Sedang Berjalan</span>
                    </div>

                    {{-- Tombol aksi --}}
                    <div class="flex flex-col sm:flex-row items-center gap-3 w-full max-w-sm">
                        <a href="/informasi"
                           class="mv-btn-primary w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white rounded-2xl font-black text-[11px] uppercase tracking-widest transition-all shadow-lg hover:shadow-xl active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                            </svg>
                            Informasi Sekolah
                        </a>
                        <a href="{{ route('login-siswa') }}"
                           class="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/15 backdrop-blur-sm border border-white/30 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-white/20 transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/>
                            </svg>
                            Keluar Akun
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sub-card info --}}
            <div class="mv-sub-card mt-4 rounded-3xl p-5 flex items-center gap-4 border">
                <div class="mv-sub-icon w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="mv-sub-text text-[11px] font-bold leading-relaxed">
                    Dashboard akan kembali normal secara otomatis setelah panitia selesai melakukan verifikasi dan menonaktifkan mode ini.
                </p>
            </div>
        </div>
    </div>
    @else
    {{-- Dashboard Normal --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Sidebar Menu -->
            <div class="lg:col-span-3 space-y-2">
                <button wire:click="setMenu('home')" class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm {{ $activeMenu === 'home' ? 'bg-[#0077b6] text-white shadow-lg shadow-blue-500/30' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Beranda
                </button>
                <button wire:click="setMenu('data')" class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm {{ $activeMenu === 'data' ? 'bg-[#0077b6] text-white shadow-lg shadow-blue-500/30' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Cek Data
                </button>
                <button wire:click="setMenu('status')" class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm {{ $activeMenu === 'status' ? 'bg-[#0077b6] text-white shadow-lg shadow-blue-500/30' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Cek Status
                </button>
            </div>

            <!-- Content Area -->
            <div class="lg:col-span-9">
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden min-h-[400px]">
                    
                    @if($activeMenu === 'home')
                    <div class="p-8">
                        <div class="mb-8">
                            <h2 class="text-2xl font-black text-slate-900 mb-2">Selamat Datang, {{ $student ? $student->nama_lengkap : ($googleData['name'] ?? 'Calon Siswa') }}!</h2>
                            <p class="text-slate-500 font-medium italic">Selamat datang di Portal SPMB {{ $currentSchool->nama_sekolah ?? 'Sekolah' }} Tahun Pelajaran {{ $activeYear->nama ?? '-' }}.</p>
                        </div>

                        <!-- Info / CTA Section -->
                        <div class="mb-10">
                            @if(!$student)
                                @if(get_setting('enable_pendaftaran_mandiri', true))
                                    <!-- Pendaftaran Mandiri Buka -->
                                    <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-blue-400/30 rounded-full blur-2xl"></div>
                                        
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">
                                                    {{ get_setting('pendaftaran_mandiri_open_title') ?: ('Pendaftaran SPMB ' . ($currentSchool->nama_sekolah ?? '') . ' ' . ($activeYear->nama ?? '') . ' Mandiri Telah Dibuka!') }}
                                                </h3>
                                                <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4">
                                                    {{ get_setting('pendaftaran_mandiri_open_desc') ?: 'Ayo, jangan lewatkan kesempatan ini! Segera daftarkan diri Anda untuk menjadi bagian dari sekolah kami.' }}
                                                </p>
                                                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                    <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                        Info Syarat & Prosedur: <a href="/informasi" class="underline hover:text-white transition-colors">Klik Di Sini</a>
                                                    </p>
                                                </div>
                                            </div>
                                            <a href="{{ route('pendaftaran-siswa') }}" class="group inline-flex items-center gap-4 px-8 py-5 bg-white text-[#0077b6] rounded-3xl font-black text-base uppercase tracking-widest hover:bg-blue-50 hover:shadow-xl transition-all whitespace-nowrap">
                                                Daftar Sekarang
                                                <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <!-- Pendaftaran Mandiri Tutup -->
                                    <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-blue-400/30 rounded-full blur-2xl"></div>
                                        
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">
                                                    {{ get_setting('pendaftaran_mandiri_closed_title', 'Pendaftaran Mandiri Ditutup') }}
                                                </h3>
                                                <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4 max-w-2xl">
                                                    {{ get_setting('pendaftaran_mandiri_closed_desc', 'Mohon maaf, pendaftaran secara mandiri saat ini sedang dinonaktifkan. Pendaftaran hanya dilakukan oleh Panitia, silakan ke sekolah untuk melakukan pendaftaran.') }}
                                                </p>
                                                <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                    <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                        Hubungi Panitia: <a href="/informasi" class="underline hover:text-white transition-colors">Informasi Sekolah</a>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="inline-flex items-center gap-2 px-8 py-5 bg-white/10 backdrop-blur-md rounded-3xl text-white border border-white/25 whitespace-nowrap">
                                                <span class="text-xs font-black uppercase tracking-widest">Tidak Aktif</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @else
                                @if($student->status_seleksi === 'draft')
                                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">{{ get_setting('pendaftaran_mandiri_draft_title', 'Pendaftaran Anda Berhasil!') }}</h3>
                                                <p class="text-emerald-50 font-medium text-lg max-w-xl">{{ get_setting('pendaftaran_mandiri_draft_desc', 'Silakan serahkan Kode Pendaftaran di bawah ini kepada Panitia untuk proses verifikasi berkas.') }}</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($student->status_seleksi === 'verified' || ($student->status_seleksi === 'accepted' && !$isPengumumanEnabled))
                                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">{{ get_setting('pendaftaran_mandiri_verified_title', 'Selamat! Pendaftaran Terverifikasi') }}</h3>
                                                <p class="text-emerald-50 font-medium text-lg max-w-xl">
                                                    {{ get_setting('pendaftaran_mandiri_verified_desc', 'Pendaftaran Anda sudah diverifikasi oleh Panitia.') }}
                                                    @if($schedule && $schedule->tgl_pengumuman)
                                                        Silakan menunggu pengumuman hasil seleksi pada tanggal <strong>{{ $schedule->tgl_pengumuman->locale('id')->isoFormat('D MMMM Y') }}</strong>.
                                                    @else
                                                        Silakan menunggu pengumuman hasil seleksi sesuai jadwal yang telah ditentukan.
                                                    @endif
                                                </p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($student->status_seleksi === 'accepted' && $isPengumumanEnabled)
                                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">{{ get_setting('pendaftaran_mandiri_accepted_title', 'Selamat! Anda Diterima') }}</h3>
                                                <p class="text-emerald-50 font-medium text-lg max-w-xl">{{ get_setting('pendaftaran_mandiri_accepted_desc', 'Anda dinyatakan lulus seleksi. Silakan cek menu Status untuk informasi daftar ulang.') }}</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($student->status_seleksi === 'rejected')
                                    <div class="bg-gradient-to-br from-rose-500 to-red-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-rose-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">{{ get_setting('pendaftaran_mandiri_rejected_title', 'Status: Tidak Diterima') }}</h3>
                                                <p class="text-rose-50 font-medium text-lg max-w-xl leading-relaxed">{{ get_setting('pendaftaran_mandiri_rejected_desc', 'Mohon maaf, Anda dinyatakan tidak lulus seleksi kali ini.') }}</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-rose-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($student->status_seleksi === 'reserve')
                                    <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">Status: Cadangan</h3>
                                                <p class="text-blue-50 font-medium text-lg max-w-xl leading-relaxed">Anda masuk dalam daftar cadangan. Pantau terus informasi selanjutnya di dashboard.</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($student->status_seleksi === 'withdrawn')
                                    <div class="bg-gradient-to-br from-slate-500 to-slate-700 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-slate-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">{{ get_setting('pendaftaran_mandiri_withdrawn_title', 'Status: Berkas Dicabut') }}</h3>
                                                <p class="text-slate-200 font-medium text-lg max-w-xl leading-relaxed">{{ get_setting('pendaftaran_mandiri_withdrawn_desc', 'Anda telah mencabut berkas pendaftaran Anda.') }}</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-300 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 animate-in fade-in duration-500">
                                        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                            <div class="text-center md:text-left">
                                                <h3 class="text-3xl font-black mb-3 leading-tight">Status Pendaftaran</h3>
                                                <p class="text-emerald-50 font-medium text-lg max-w-xl leading-relaxed">Status Anda saat ini adalah: <strong>{{ strtoupper($student->status_seleksi) }}</strong>. Silakan cek menu Status untuk detailnya.</p>
                                            </div>
                                            <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[240px]">
                                                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                                                <div class="text-4xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        @if($student)
                        <div class="mb-6 flex items-center gap-4">
                            <div class="h-px flex-1 bg-slate-200"></div>
                            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Menu Utama</span>
                            <div class="h-px flex-1 bg-slate-200"></div>
                        </div>

                        <!-- 3 Menu Utama Besar -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Card 1: Cek Data -->
                            <button wire:click="setMenu('data')" class="group relative bg-white p-8 rounded-3xl border-2 border-slate-100 hover:border-[#0077b6] hover:shadow-2xl hover:shadow-blue-500/10 transition-all text-left overflow-hidden">
                                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-blue-50 rounded-full scale-0 group-hover:scale-100 transition-transform duration-500 ease-out -z-0"></div>
                                <div class="relative z-10">
                                    <div class="w-16 h-16 bg-blue-100 text-[#0077b6] rounded-2xl flex items-center justify-center mb-6 group-hover:bg-[#0077b6] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    </div>
                                    <h3 class="text-lg font-black text-slate-900 mb-2">Cek Data</h3>
                                    <p class="text-xs font-bold text-slate-500 leading-relaxed uppercase tracking-wider">Periksa kelengkapan biodata Anda</p>
                                </div>
                            </button>

                            <!-- Card 2: Daftar Siswa -->
                            <button wire:click="setMenu('daftar')" class="group relative bg-white p-8 rounded-3xl border-2 border-slate-100 hover:border-emerald-500 hover:shadow-2xl hover:shadow-emerald-500/10 transition-all text-left overflow-hidden">
                                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-emerald-50 rounded-full scale-0 group-hover:scale-100 transition-transform duration-500 ease-out -z-0"></div>
                                <div class="relative z-10">
                                    <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h3 class="text-lg font-black text-slate-900 mb-2">Daftar Siswa</h3>
                                    <p class="text-xs font-bold text-slate-500 leading-relaxed uppercase tracking-wider">Isi formulir pendaftaran baru</p>
                                </div>
                            </button>

                            <!-- Card 3: Cek Status -->
                            <button wire:click="setMenu('status')" class="group relative bg-white p-8 rounded-3xl border-2 border-slate-100 hover:border-amber-500 hover:shadow-2xl hover:shadow-amber-500/10 transition-all text-left overflow-hidden">
                                <div class="absolute top-0 right-0 -mr-4 -mt-4 w-24 h-24 bg-amber-50 rounded-full scale-0 group-hover:scale-100 transition-transform duration-500 ease-out -z-0"></div>
                                <div class="relative z-10">
                                    <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-amber-600 group-hover:text-white transition-colors duration-300">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <h3 class="text-lg font-black text-slate-900 mb-2">Cek Status</h3>
                                    <p class="text-xs font-bold text-slate-500 leading-relaxed uppercase tracking-wider">Pantau hasil verifikasi panitia</p>
                                </div>
                            </button>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($activeMenu === 'data')
                    <div class="p-8">
                        @if(!$student)
                            @if(get_setting('enable_pendaftaran_mandiri', true))
                                <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20">
                                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                        <div class="text-center md:text-left">
                                            <h3 class="text-3xl font-black mb-3 leading-tight">Anda Belum Terdaftar</h3>
                                            <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4">
                                                Silakan lakukan pendaftaran SPMB Mandiri {{ $currentSchool->nama_sekolah ?? '' }} <br> Tahun Pelajaran {{ $activeYear->nama ?? '' }} untuk melihat data Anda.
                                            </p>
                                            <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                    Info Syarat & Prosedur: <a href="/informasi" class="underline hover:text-white transition-colors">Klik Di Sini</a>
                                                </p>
                                            </div>
                                        </div>
                                        <a href="{{ route('pendaftaran-siswa') }}" class="group inline-flex items-center gap-4 px-8 py-5 bg-white text-[#0077b6] rounded-3xl font-black text-base uppercase tracking-widest hover:bg-blue-50 hover:shadow-xl transition-all whitespace-nowrap">
                                            Daftar Sekarang
                                            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 animate-in fade-in duration-500">
                                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                    <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-blue-400/30 rounded-full blur-2xl"></div>
                                    
                                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                        <div class="text-center md:text-left">
                                            <h3 class="text-3xl font-black mb-3 leading-tight">
                                                {{ get_setting('pendaftaran_mandiri_closed_title', 'Pendaftaran Mandiri Ditutup') }}
                                            </h3>
                                            <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4 max-w-2xl">
                                                {{ get_setting('pendaftaran_mandiri_closed_desc', 'Mohon maaf, pendaftaran secara mandiri saat ini sedang dinonaktifkan. Pendaftaran hanya dilakukan oleh Panitia, silakan ke sekolah untuk melakukan pendaftaran.') }}
                                            </p>
                                            <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                    Hubungi Panitia: <a href="/informasi" class="underline hover:text-white transition-colors">Informasi Sekolah</a>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="inline-flex items-center gap-2 px-8 py-5 bg-white/10 backdrop-blur-md rounded-3xl text-white border border-white/25 whitespace-nowrap">
                                            <span class="text-xs font-black uppercase tracking-widest">Tidak Aktif</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @else
                        <div class="mt-4">
                            @livewire('mandiri-registration-form-v2', ['student' => $student, 'readonly' => true])
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($activeMenu === 'status')
                    <div class="p-8">
                        <h2 class="text-xl font-black text-slate-900 mb-8">Status Verifikasi</h2>
                        
                        @if(!$student)
                            @if(get_setting('enable_pendaftaran_mandiri', true))
                                <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20">
                                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                        <div class="text-center md:text-left">
                                            <h3 class="text-3xl font-black mb-3 leading-tight">Anda Belum Terdaftar</h3>
                                            <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4">
                                                Silakan lakukan pendaftaran SPMB Mandiri {{ $currentSchool->nama_sekolah ?? '' }} <br> Tahun Pelajaran {{ $activeYear->nama ?? '' }} untuk memantau status Anda.
                                            </p>
                                            <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                    Info Syarat & Prosedur: <a href="/informasi" class="underline hover:text-white transition-colors">Klik Di Sini</a>
                                                </p>
                                            </div>
                                        </div>
                                        <a href="{{ route('pendaftaran-siswa') }}" class="group inline-flex items-center gap-4 px-8 py-5 bg-white text-[#0077b6] rounded-3xl font-black text-base uppercase tracking-widest hover:bg-blue-50 hover:shadow-xl transition-all whitespace-nowrap">
                                            Daftar Sekarang
                                            <svg class="w-6 h-6 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 animate-in fade-in duration-500">
                                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                    <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-32 h-32 bg-blue-400/30 rounded-full blur-2xl"></div>
                                    
                                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                                        <div class="text-center md:text-left">
                                            <h3 class="text-3xl font-black mb-3 leading-tight">
                                                {{ get_setting('pendaftaran_mandiri_closed_title', 'Pendaftaran Mandiri Ditutup') }}
                                            </h3>
                                            <p class="text-blue-50/90 font-bold text-sm leading-relaxed mb-4 max-w-2xl">
                                                {{ get_setting('pendaftaran_mandiri_closed_desc', 'Mohon maaf, pendaftaran secara mandiri saat ini sedang dinonaktifkan. Pendaftaran hanya dilakukan oleh Panitia, silakan ke sekolah untuk melakukan pendaftaran.') }}
                                            </p>
                                            <div class="bg-white/10 backdrop-blur-sm px-4 py-2 rounded-xl inline-block border border-white/20">
                                                <p class="text-[10px] font-black uppercase tracking-widest text-white/90 flex items-center gap-2">
                                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                                    Hubungi Panitia: <a href="/informasi" class="underline hover:text-white transition-colors">Informasi Sekolah</a>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="inline-flex items-center gap-2 px-8 py-5 bg-white/10 backdrop-blur-md rounded-3xl text-white border border-white/25 whitespace-nowrap">
                                            <span class="text-xs font-black uppercase tracking-widest">Tidak Aktif</span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @elseif($student->status_seleksi === 'draft')
                            <div class="flex items-center gap-4 p-6 bg-amber-50 rounded-2xl border border-amber-200">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-amber-600 border border-amber-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <div class="font-bold text-amber-900 uppercase tracking-widest text-xs">{{ get_setting('pendaftaran_mandiri_draft_title', 'Status: Menunggu Verifikasi Panitia') }}</div>
                                    @if(get_setting('pendaftaran_mandiri_draft_desc'))
                                        <p class="text-amber-700 text-[10px] font-bold mt-1">{{ get_setting('pendaftaran_mandiri_draft_desc') }}</p>
                                    @endif
                                </div>
                            </div>
                        @elseif($student->status_seleksi === 'verified' || ($student->status_seleksi === 'accepted' && !$isPengumumanEnabled))
                            <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2rem] p-10 text-white relative overflow-hidden shadow-xl shadow-emerald-500/20">
                                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                                <div class="relative z-10 flex flex-col items-center text-center">
                                    <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center mb-6 border border-white/30">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <h3 class="text-2xl font-black uppercase tracking-widest mb-2">{{ get_setting('pendaftaran_mandiri_verified_title', 'TERVERIFIKASI') }}</h3>
                                    <p class="text-emerald-50 font-extrabold text-sm leading-relaxed mb-6">
                                        {{ get_setting('pendaftaran_mandiri_verified_desc', 'Pendaftaran Anda sudah diverifikasi oleh Panitia. Silakan menunggu pengumuman hasil seleksi sesuai jadwal yang telah ditentukan.') }}
                                    </p>
                                    
                                    @if($schedule && $schedule->tgl_pengumuman)
                                        <div class="bg-white/10 backdrop-blur-sm p-6 rounded-2xl border border-white/20 w-full max-w-sm">
                                            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-100 mb-2">Jadwal Pengumuman Hasil:</p>
                                            <div class="text-xl font-black text-white">
                                                📆 {{ $schedule->tgl_pengumuman->locale('id')->isoFormat('D MMMM Y') }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @elseif($student->status_seleksi === 'accepted' && $isPengumumanEnabled)
                            <div class="p-8 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2rem] text-white shadow-xl shadow-emerald-200 relative overflow-hidden">
                                <!-- Decoration -->
                                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-white/20 rounded-full blur-3xl"></div>
                                <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 bg-emerald-400/30 rounded-full blur-2xl"></div>
                                
                                <div class="relative z-10 flex flex-col items-center text-center">
                                    <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center mb-6 border border-white/30">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <h3 class="text-2xl font-black uppercase tracking-widest mb-2">{{ get_setting('pendaftaran_mandiri_accepted_title', 'SELAMAT!') }}</h3>
                                    <p class="text-emerald-50 font-extrabold text-sm leading-relaxed mb-4">
                                        @if(get_setting('pendaftaran_mandiri_accepted_desc'))
                                            {{ get_setting('pendaftaran_mandiri_accepted_desc') }}
                                        @else
                                            Anda dinyatakan <span class="bg-white text-emerald-600 px-2 py-0.5 rounded">LULUS SELEKSI</span> di <strong>{{ $student->schoolInfo->nama_sekolah }}</strong> dan diterima sebagai siswa baru.
                                        @endif
                                    </p>
                                    <div class="w-full h-px bg-white/20 mb-6"></div>
                                    
                                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/20 w-full mb-6">
                                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-100 mb-3">Jadwal Daftar Ulang:</p>
                                        @php
                                            $tglMulai = $schedule->tgl_daftar_ulang_mulai ?? $schedule->tgl_daftar_ulang_1;
                                            $tglSelesai = $schedule->tgl_daftar_ulang_selesai ?? $schedule->tgl_daftar_ulang_2;
                                        @endphp
                                        @if($schedule && $tglMulai)
                                            <div class="flex items-center justify-center gap-4">
                                                <div class="text-center">
                                                    <div class="text-[9px] font-bold text-emerald-200 uppercase">Mulai</div>
                                                    <div class="text-base font-black">{{ $tglMulai->locale('id')->isoFormat('D MMMM Y') }}</div>
                                                </div>
                                                <div class="w-px h-8 bg-white/20"></div>
                                                <div class="text-center">
                                                    <div class="text-[9px] font-bold text-emerald-200 uppercase">Selesai</div>
                                                    <div class="text-base font-black">{{ $tglSelesai ? $tglSelesai->locale('id')->isoFormat('D MMMM Y') : '-' }}</div>
                                                </div>
                                            </div>
                                        @else
                                            <p class="text-sm font-black text-white">Menunggu informasi jadwal resmi.</p>
                                        @endif
                                    </div>

                                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-100">Silakan lakukan pendaftaran ulang sesuai jadwal di atas.</p>
                                </div>
                            </div>
                        @elseif($student->status_seleksi === 'rejected')
                            <div class="flex items-center gap-4 p-6 bg-rose-50 rounded-2xl border border-rose-200">
                                <div class="w-12 h-12 bg-rose-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-rose-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </div>
                                <div>
                                    <div class="font-black text-rose-900 uppercase tracking-widest text-xs">{{ get_setting('pendaftaran_mandiri_rejected_title', 'Status: Tidak Diterima') }}</div>
                                    <p class="text-rose-700 text-[10px] font-bold mt-1">{{ get_setting('pendaftaran_mandiri_rejected_desc', 'Mohon maaf, Anda dinyatakan tidak lulus seleksi kali ini.') }}</p>
                                </div>
                            </div>
                        @elseif($student->status_seleksi === 'reserve')
                            <div class="flex items-center gap-4 p-6 bg-blue-50 rounded-2xl border border-blue-200">
                                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div>
                                    <div class="font-black text-blue-900 uppercase tracking-widest text-xs">Status: Cadangan</div>
                                    <p class="text-blue-700 text-[10px] font-bold mt-1">Anda masuk dalam daftar cadangan. Pantau terus informasi selanjutnya.</p>
                                </div>
                            </div>
                        @elseif($student->status_seleksi === 'withdrawn')
                            <div class="flex items-center gap-4 p-6 bg-slate-50 rounded-2xl border border-slate-200">
                                <div class="w-12 h-12 bg-slate-400 rounded-xl flex items-center justify-center text-white shadow-lg shadow-slate-400/30">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </div>
                                <div>
                                    <div class="font-black text-slate-900 uppercase tracking-widest text-xs">{{ get_setting('pendaftaran_mandiri_withdrawn_title', 'Status: Berkas Dicabut') }}</div>
                                    <p class="text-slate-600 text-[10px] font-bold mt-1">{{ get_setting('pendaftaran_mandiri_withdrawn_desc', 'Anda telah mencabut berkas pendaftaran.') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
    @endif
</div>
