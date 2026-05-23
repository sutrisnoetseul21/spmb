<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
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
