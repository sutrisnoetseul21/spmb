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
                <button wire:click="setMenu('daftar')" class="w-full flex items-center gap-3 px-5 py-4 rounded-2xl transition-all font-bold text-sm {{ $activeMenu === 'daftar' ? 'bg-[#0077b6] text-white shadow-lg shadow-blue-500/30' : 'bg-white text-slate-600 hover:bg-slate-100' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Daftar Siswa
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
                            <p class="text-slate-500 font-medium italic">Silakan pilih menu di bawah ini untuk mengelola pendaftaran Anda.</p>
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

                        <!-- Current Status Quick View (Only if registered) -->
                        @if($student)
                        <div class="mt-8 p-6 bg-gradient-to-r from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] text-white flex items-center justify-between shadow-xl shadow-blue-500/20">
                            <div class="flex items-center gap-4">
                                <div class="w-2 h-2 rounded-full bg-white animate-pulse"></div>
                                <span class="text-xs font-black uppercase tracking-widest text-white/80">Status Saat Ini:</span>
                                <span class="text-xs font-black uppercase tracking-widest bg-white/20 px-4 py-1.5 rounded-full border border-white/30 backdrop-blur-sm">
                                    {{ [
                                        'draft' => 'Draft / Belum Verifikasi',
                                        'verified' => 'Terverifikasi',
                                        'accepted' => 'Diterima',
                                        'rejected' => 'Ditolak',
                                        'reserve' => 'Cadangan',
                                        'withdrawn' => 'Dicabut'
                                    ][$student->status_seleksi] ?? $student->status_seleksi }}
                                </span>
                            </div>
                            <button wire:click="setMenu('status')" class="text-[10px] font-black uppercase tracking-[0.2em] text-white hover:text-blue-50 transition-colors">Detail Status &rarr;</button>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($activeMenu === 'data')
                    <div class="p-8">
                        @if(!$student)
                        <div class="bg-amber-50 border border-amber-200 p-8 rounded-3xl text-center">
                            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 17c-.77 1.333.192 3 1.732 3z"/></svg>
                            </div>
                            <h3 class="text-lg font-black text-amber-900 mb-2">Anda Belum Mendaftar</h3>
                            <p class="text-amber-800 text-sm font-medium mb-6">Silakan pilih menu <b>Daftar Siswa</b> untuk mulai mengisi formulir pendaftaran.</p>
                            <button wire:click="setMenu('daftar')" class="px-6 py-3 bg-amber-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-amber-700 transition-all">Mulai Daftar Sekarang</button>
                        </div>
                        @else
                        <div class="mt-4">
                            @livewire('mandiri-registration-form-v2', ['student' => $student, 'readonly' => true])
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($activeMenu === 'daftar')
                    <div class="p-8">
                        <h2 class="text-xl font-black text-slate-900 mb-8">Pendaftaran Baru</h2>
                        @if($student)
                        <div class="bg-blue-50 border border-blue-200 p-8 rounded-3xl text-center">
                            <div class="w-16 h-16 bg-blue-100 text-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-black text-blue-900 mb-2">Anda Sudah Mendaftar</h3>
                            <p class="text-blue-800 text-sm font-medium mb-6">Data Anda sudah ada di sistem kami. Silakan menuju menu <b>Cek Data</b> untuk melihat detail pendaftaran.</p>
                            <button wire:click="setMenu('data')" class="px-6 py-3 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition-all">Lihat Data Saya</button>
                        </div>
                        @else
                        <div class="text-center py-12">
                            <h3 class="text-lg font-black text-slate-900 mb-2">Siap untuk Bergabung?</h3>
                            <p class="text-slate-500 text-sm mb-8">Pastikan data yang Anda masukkan adalah data yang valid dan benar.</p>
                            <a href="{{ route('pendaftaran-siswa') }}" class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-[#0077b6] to-[#00b4d8] text-white rounded-2xl font-black text-sm uppercase tracking-widest hover:shadow-xl hover:shadow-blue-500/40 transition-all">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                Isi Formulir Pendaftaran
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif

                    @if($activeMenu === 'status')
                    <div class="p-8">
                        <h2 class="text-xl font-black text-slate-900 mb-8">Status Verifikasi</h2>
                        
                        @if(!$student)
                            <div class="flex items-center gap-4 p-6 bg-slate-50 rounded-2xl border border-slate-200">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-slate-400 border border-slate-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 17c-.77 1.333.192 3 1.732 3z"/></svg>
                                </div>
                                <div class="font-bold text-slate-600 italic">Anda belum mendaftar. Silakan lakukan pendaftaran terlebih dahulu.</div>
                            </div>
                        @elseif($student->status_seleksi === 'draft')
                            <div class="flex items-center gap-4 p-6 bg-amber-50 rounded-2xl border border-amber-200">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-amber-600 border border-amber-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="font-bold text-amber-900 uppercase tracking-widest text-xs">Status: Menunggu Verifikasi Panitia</div>
                            </div>
                        @elseif($student->status_seleksi === 'verified')
                            <div class="flex items-center gap-4 p-6 bg-emerald-50 rounded-2xl border border-emerald-200">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-emerald-600 border border-emerald-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <div class="font-bold text-emerald-900 uppercase tracking-widest text-xs">Status: Pendaftaran Sudah Terverifikasi</div>
                            </div>
                        @elseif($student->status_seleksi === 'accepted')
                            <div class="p-8 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2rem] text-white shadow-xl shadow-emerald-200 relative overflow-hidden">
                                <!-- Decoration -->
                                <div class="absolute top-0 right-0 -mr-8 -mt-8 w-32 h-32 bg-white/20 rounded-full blur-3xl"></div>
                                <div class="absolute bottom-0 left-0 -ml-8 -mb-8 w-24 h-24 bg-emerald-400/30 rounded-full blur-2xl"></div>
                                
                                <div class="relative z-10 flex flex-col items-center text-center">
                                    <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-3xl flex items-center justify-center mb-6 border border-white/30">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <h3 class="text-2xl font-black uppercase tracking-widest mb-2">SELAMAT!</h3>
                                    <p class="text-emerald-50 font-extrabold text-sm leading-relaxed mb-4">
                                        Anda dinyatakan <span class="bg-white text-emerald-600 px-2 py-0.5 rounded">LULUS SELEKSI</span> di <strong>{{ $student->schoolInfo->nama_sekolah }}</strong> dan diterima sebagai siswa baru.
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
                                    <div class="font-black text-rose-900 uppercase tracking-widest text-xs">Status: Tidak Diterima</div>
                                    <p class="text-rose-700 text-[10px] font-bold mt-1">Mohon maaf, Anda dinyatakan tidak lulus seleksi kali ini.</p>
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
                                    <div class="font-black text-slate-900 uppercase tracking-widest text-xs">Status: Berkas Dicabut</div>
                                    <p class="text-slate-600 text-[10px] font-bold mt-1">Anda telah mencabut berkas pendaftaran.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
