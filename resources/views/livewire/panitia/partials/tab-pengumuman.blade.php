<div class="p-8 space-y-8 animate-in fade-in duration-500">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Pengaturan Pengumuman Lolos
        </h4>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        {{-- Left Column: Status & Info --}}
        <div class="space-y-6">
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-slate-100">📢</div>
                    <div>
                        <h5 class="text-lg font-black text-slate-800 uppercase tracking-tight">Akses Publik</h5>
                        <p class="text-xs font-bold text-slate-500 leading-relaxed">Aktifkan untuk membuka portal pengumuman bagi siswa.</p>
                    </div>
                </div>

                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                    <div class="space-y-1">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Status Saat Ini</span>
                        <span class="text-sm font-black {{ $enable_pengumuman ? 'text-emerald-600' : 'text-slate-400' }} uppercase tracking-wider">
                            {{ $enable_pengumuman ? 'Pintu Terbuka' : 'Pintu Tertutup' }}
                        </span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer scale-125">
                        <input type="checkbox" wire:model.live="enable_pengumuman" class="sr-only peer">
                        <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>

                @php
                    $pCount = \App\Models\Student::where('status_seleksi', 'verified')
                        ->when(auth()->user()->school_info_id, fn($q) => $q->where('school_info_id', auth()->user()->school_info_id))
                        ->count();
                @endphp

                @if($pCount > 0)
                    <div class="p-4 bg-rose-50 border border-rose-100 rounded-2xl flex gap-3">
                        <span class="text-xl">🛑</span>
                        <div>
                            <p class="text-[11px] font-black text-rose-800 uppercase tracking-tight">Seleksi Belum Selesai</p>
                            <p class="text-[10px] font-bold text-rose-600 leading-tight">
                                Masih ada <strong>{{ $pCount }}</strong> siswa yang belum diputuskan (Diterima/Ditolak). Fitur pengumuman akan terkunci hingga semua siswa selesai diproses.
                            </p>
                        </div>
                    </div>
                @endif

                <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex gap-3">
                    <span class="text-xl">⚠️</span>
                    <p class="text-[11px] font-bold text-amber-800 leading-relaxed">
                        Pastikan seluruh data verifikasi sudah final sebelum mengaktifkan fitur ini.
                    </p>
                </div>
            </div>
        </div>

        {{-- Right Column: File Uploads --}}
        <div class="space-y-6">
            <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 space-y-6">
                <h6 class="text-[10px] font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    Dokumen Pengumuman (PDF/Gambar)
                </h6>

                {{-- File SK --}}
                <div class="p-5 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">1. Surat Keputusan (SK)</span>
                        @if($current_file_sk)
                            <a href="{{ asset('storage/' . $current_file_sk) }}" target="_blank" class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[9px] font-black uppercase tracking-wider hover:bg-blue-100 transition-all">Lihat File</a>
                        @endif
                    </div>
                    <div class="relative">
                        <input type="file" wire:model="file_sk_pengumuman" class="block w-full text-[10px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                        <div wire:loading wire:target="file_sk_pengumuman" class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-600 border-t-transparent"></div>
                        </div>
                    </div>
                </div>

                {{-- File Daftar Siswa --}}
                <div class="p-5 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">2. Daftar Siswa Lolos</span>
                        @if($current_file_daftar)
                            <a href="{{ asset('storage/' . $current_file_daftar) }}" target="_blank" class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[9px] font-black uppercase tracking-wider hover:bg-blue-100 transition-all">Lihat File</a>
                        @endif
                    </div>
                    <div class="relative">
                        <input type="file" wire:model="file_daftar_siswa" class="block w-full text-[10px] text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[9px] file:font-black file:uppercase file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer">
                        <div wire:loading wire:target="file_daftar_siswa" class="absolute inset-y-0 right-0 flex items-center pr-3">
                            <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-600 border-t-transparent"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-4">
        <button wire:click="saveFeatureConfig" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all flex items-center justify-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            Simpan Konfigurasi Pengumuman
        </button>
    </div>
</div>
