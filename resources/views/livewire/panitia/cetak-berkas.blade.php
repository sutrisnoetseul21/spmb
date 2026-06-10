<div class="relative min-h-[600px]">
    @if(!$hasPermission)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
            <div class="relative inline-block">
                <div class="w-32 h-32 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-amber-400 rounded-full border-4 border-white flex items-center justify-center text-slate-900 font-black animate-bounce">
                    !
                </div>
            </div>
            
            <div class="max-w-md mx-auto">
                <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Akses Tidak Diizinkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Cetak Berkas & Laporan</span>. 
                    Silakan hubungi Administrator untuk mendapatkan akses.
                </p>
            </div>
            
            <div class="pt-6 flex justify-center gap-4">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 1. Cetak Bukti Pendaftaran -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-blue-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-blue-50/50">
                <div class="w-12 h-12 rounded-2xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Bukti Pendaftaran</h3>
                    <p class="text-[10px] font-bold text-blue-500 uppercase tracking-widest">Cetak tanda terima per siswa</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Gunakan fitur ini untuk mencetak ulang bukti pendaftaran siswa yang sudah terdaftar dan terverifikasi.</p>
                
                <div class="relative" x-data="{ open: false }" @click.away="open = false">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Cari Nama / NISN / No Daftar</label>
                    <div class="relative">
                        <input 
                            type="text" 
                            wire:model.live.debounce.300ms="searchStudent"
                            @focus="open = true"
                            class="w-full pl-4 pr-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all"
                            placeholder="Ketik minimal 3 karakter..."
                        >
                        @if($selectedStudentId)
                            <div class="absolute right-3 top-1/2 -translate-y-1/2">
                                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        @endif
                    </div>

                    @if(!empty($searchResults))
                        <div x-show="open" class="absolute z-50 w-full mt-2 bg-white rounded-2xl border border-slate-200 shadow-2xl max-h-60 overflow-y-auto">
                            @foreach($searchResults as $result)
                                <button 
                                    wire:click="selectStudent({{ $result['id'] }}, '{{ $result['nama_lengkap'] }}')"
                                    @click="open = false"
                                    class="w-full px-4 py-3 text-left hover:bg-blue-50 border-b border-slate-50 last:border-0 transition-colors"
                                >
                                    <div class="text-xs font-black text-slate-900">{{ $result['nama_lengkap'] }}</div>
                                    <div class="text-[10px] font-bold text-slate-400 uppercase">{{ $result['no_pendaftaran'] }} • {{ $result['nisn'] }}</div>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(session()->has('error_pendaftaran'))
                    <p class="text-[10px] font-bold text-red-500 italic">{{ session('error_pendaftaran') }}</p>
                @endif
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printPendaftaran"
                    class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Buka Preview Cetak
                </button>
            </div>
        </div>

        <!-- 2. Cetak Laporan Harian -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-emerald-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-emerald-50/50">
                <div class="w-12 h-12 rounded-2xl bg-emerald-600 flex items-center justify-center text-white shadow-lg shadow-emerald-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Laporan Harian</h3>
                    <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest">Daftar pendaftar per tanggal</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Cetak rekap pendaftaran harian untuk diarsipkan sebagai laporan fisik pendaftaran sekolah.</p>
                
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Pilih Tanggal Laporan</label>
                    <select 
                        wire:model="reportDate"
                        class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 rounded-2xl font-bold text-sm transition-all"
                    >
                        @forelse($availableDates as $date)
                            <option value="{{ $date }}">{{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('d F Y') }}</option>
                        @empty
                            <option value="">Tidak ada data tanggal</option>
                        @endforelse
                    </select>
                </div>

                @if(session()->has('error_harian'))
                    <p class="text-[10px] font-bold text-red-500 italic">{{ session('error_harian') }}</p>
                @endif
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printLaporanHarian"
                    class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-emerald-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Laporan Harian
                </button>
            </div>
        </div>

        <!-- 3. Cetak Rekapitulasi Total -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-amber-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-amber-50/50">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 flex items-center justify-center text-white shadow-lg shadow-amber-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Rekapitulasi Total</h3>
                    <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest">Summary statistik pendaftaran</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Mencetak ringkasan total pendaftar dari semua jalur untuk kebutuhan pelaporan pimpinan sekolah.</p>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printRekapTotal"
                    class="w-full py-3.5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-amber-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Rekap Total
                </button>
            </div>
        </div>        <!-- 4. Cetak Pengumuman Seleksi -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-rose-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-rose-50/50">
                <div class="w-12 h-12 rounded-2xl bg-rose-600 flex items-center justify-center text-white shadow-lg shadow-rose-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Hasil Seleksi Resmi</h3>
                    <p class="text-[10px] font-bold text-rose-600 uppercase tracking-widest">Cetak pengumuman kelulusan</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Cetak daftar siswa yang telah diputuskan Diterima atau Ditolak. Fitur ini terkunci jika verifikasi belum selesai.</p>
                
                @if(session()->has('error_pengumuman'))
                    <div class="p-3 bg-red-50 border border-red-100 text-red-700 rounded-xl flex items-center gap-2 animate-pulse">
                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <span class="text-[9px] font-bold">{{ session('error_pengumuman') }}</span>
                    </div>
                @endif

                @if($this->pendingCount > 0)
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl">
                        <div class="flex items-center gap-2 text-amber-700 mb-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <span class="text-[9px] font-black uppercase tracking-wider">Verifikasi Belum Selesai</span>
                        </div>
                        <p class="text-[9px] text-amber-600 font-bold">Masih ada <span class="bg-amber-200 px-1 rounded">{{ $this->pendingCount }}</span> siswa yang perlu diputuskan statusnya.</p>
                    </div>
                @endif
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printPengumuman"
                    class="w-full py-4 bg-slate-900 hover:bg-slate-800 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-slate-200 active:scale-95 transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    {{ $this->pendingCount > 0 ? 'disabled' : '' }}
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Hasil Seleksi Resmi
                </button>
            </div>
        </div>

        <!-- 5. Cetak Daftar Siswa Per Sekolah Asal -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-indigo-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-indigo-50/50">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center text-white shadow-lg shadow-indigo-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Siswa Per Sekolah Asal</h3>
                    <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest">Rekapitulasi berdasarkan SD/MI</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Mencetak daftar pendaftar yang dikelompokkan berdasarkan sekolah asal (SD/MI) untuk pemetaan wilayah asal siswa.</p>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printSiswaPerSekolah"
                    class="w-full py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-indigo-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Daftar Sekolah
                </button>
            </div>
        </div>
        <!-- 6. Cetak Rekap Pindah Jalur -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-fuchsia-300 transition-all duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center gap-4 bg-fuchsia-50/50">
                <div class="w-12 h-12 rounded-2xl bg-fuchsia-600 flex items-center justify-center text-white shadow-lg shadow-fuchsia-200 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900">Rekap Pindah Jalur</h3>
                    <p class="text-[10px] font-bold text-fuchsia-600 uppercase tracking-widest">Daftar riwayat pindah jalur</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Mencetak rekapitulasi daftar siswa yang mengalami perpindahan jalur pendaftaran sebagai lampiran berita acara dan laporan panitia.</p>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printPindahJalur"
                    class="w-full py-3.5 bg-fuchsia-600 hover:bg-fuchsia-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-fuchsia-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Laporan Pindah Jalur
                </button>
            </div>
        </div>
        <!-- 7. Cetak Rekap Cabut Berkas -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-red-500 transition-all duration-300">
            <div class="p-6 border-b border-red-600 flex items-center gap-4 bg-red-600 text-white">
                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-red-600 shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-white">Rekap Cabut Berkas</h3>
                    <p class="text-[10px] font-bold text-red-100 uppercase tracking-widest">Daftar siswa mundur</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Mencetak rekapitulasi data pendaftar yang telah mencabut berkas (mengundurkan diri) berserta alasan pencabutannya.</p>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="printCabutBerkasReport"
                    class="w-full py-3.5 bg-red-600 hover:bg-red-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-red-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Laporan Cabut Berkas
                </button>
            </div>
        </div>
        <!-- 8. Download Excel Lengkap -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden flex flex-col group hover:border-green-300 transition-all duration-300">
            <div class="p-6 border-b border-green-600 flex items-center gap-4 bg-green-600 text-white">
                <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-green-600 shadow-lg group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <h3 class="text-lg font-black text-white">Download Excel Lengkap</h3>
                    <p class="text-[10px] font-bold text-green-100 uppercase tracking-widest">6 Sheet Laporan SPMB</p>
                </div>
            </div>
            <div class="p-6 flex-1 space-y-4">
                <p class="text-xs font-medium text-slate-500 leading-relaxed">Mengunduh seluruh laporan pendaftaran, hasil seleksi, dan data calon siswa dalam format Excel (.xlsx) dengan pemisahan multi-sheet.</p>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200">
                <button 
                    wire:click="downloadExcelLengkap"
                    class="w-full py-3.5 bg-green-600 hover:bg-green-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-green-200 active:scale-95 transition-all flex items-center justify-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                    Download Excel Lengkap
                </button>
            </div>
        </div>
    </div>
    @endif
</div>
