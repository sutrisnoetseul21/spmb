<div class="p-8 sm:p-12 text-center max-w-4xl mx-auto">
    <div class="mb-10">
        @if($student)
            @php
                $isPengumumanEnabled = get_setting('enable_pengumuman', false);
            @endphp
            @if($student->status_seleksi === 'draft')
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Pendaftaran Anda Berhasil!</h3>
                            <p class="text-emerald-50 font-medium text-base max-w-xl leading-relaxed">Silakan serahkan Kode Pendaftaran di samping kepada Panitia untuk proses verifikasi berkas.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @elseif($student->status_seleksi === 'verified' || ($student->status_seleksi === 'accepted' && !$isPengumumanEnabled))
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Selamat! Pendaftaran Terverifikasi</h3>
                            <p class="text-emerald-50 font-medium text-base max-w-xl leading-relaxed">
                                Pendaftaran Anda sudah diverifikasi oleh Panitia. 
                                @if($schedule && $schedule->tgl_pengumuman)
                                    Silakan menunggu pengumuman hasil seleksi pada tanggal <strong>{{ $schedule->tgl_pengumuman->locale('id')->isoFormat('D MMMM Y') }}</strong>.
                                @else
                                    Silakan menunggu pengumuman hasil seleksi sesuai jadwal yang telah ditentukan.
                                @endif
                            </p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @elseif($student->status_seleksi === 'accepted' && $isPengumumanEnabled)
                <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-emerald-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Selamat! Anda Diterima</h3>
                            <p class="text-emerald-50 font-medium text-base max-w-xl leading-relaxed">Anda dinyatakan lulus seleksi. Silakan cek dashboard untuk informasi daftar ulang.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-emerald-100 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @elseif($student->status_seleksi === 'rejected')
                <div class="bg-gradient-to-br from-rose-500 to-red-600 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-rose-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Status: Tidak Diterima</h3>
                            <p class="text-rose-50 font-medium text-base max-w-xl leading-relaxed">Mohon maaf, Anda dinyatakan tidak lulus seleksi kali ini.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-rose-100 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @elseif($student->status_seleksi === 'reserve')
                <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Status: Cadangan</h3>
                            <p class="text-blue-50 font-medium text-base max-w-xl leading-relaxed">Anda masuk dalam daftar cadangan. Pantau terus informasi selanjutnya di dashboard.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-100 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @elseif($student->status_seleksi === 'withdrawn')
                <div class="bg-gradient-to-br from-slate-500 to-slate-700 rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-slate-500/20 text-left animate-in fade-in duration-500">
                    <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                        <div class="text-center md:text-left">
                            <h3 class="text-3xl font-black mb-3 leading-tight">Status: Berkas Dicabut</h3>
                            <p class="text-slate-200 font-medium text-base max-w-xl leading-relaxed">Anda telah mencabut berkas pendaftaran Anda.</p>
                        </div>
                        <div class="bg-white/10 backdrop-blur-md border-2 border-white/30 rounded-[2rem] p-6 text-center min-w-[200px] w-full md:w-auto">
                            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-300 mb-2">Kode Pendaftaran:</p>
                            <div class="text-3xl font-black tracking-tighter">{{ $student->no_pendaftaran }}</div>
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- Fallback jika student tidak ada tapi session login/terdaftar -->
            <div class="bg-gradient-to-br from-[#0077b6] to-[#00b4d8] rounded-[2.5rem] p-10 text-white relative overflow-hidden shadow-2xl shadow-blue-500/20 text-left animate-in fade-in duration-500">
                <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div class="text-center md:text-left">
                        <h3 class="text-3xl font-black mb-3 leading-tight">Anda Sudah Terdaftar</h3>
                        <p class="text-blue-55 font-medium text-base max-w-xl leading-relaxed">Anda telah berhasil melakukan pendaftaran di sistem kami.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
