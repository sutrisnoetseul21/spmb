<div class="p-8 space-y-8 animate-in fade-in duration-500">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Pengaturan Pengumuman Lolos
        </h4>
    </div>

    <div class="max-w-2xl">
        <div class="bg-slate-50 p-8 rounded-3xl border border-slate-200 space-y-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-slate-100">📢</div>
                <div>
                    <h5 class="text-lg font-black text-slate-800 uppercase tracking-tight">Status Halaman Pengumuman</h5>
                    <p class="text-xs font-bold text-slate-500">Aktifkan untuk mengizinkan siswa mengecek hasil seleksi secara mandiri.</p>
                </div>
            </div>

            <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
                <div class="space-y-1">
                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Akses Pengumuman</span>
                    <span class="text-sm font-black {{ $enable_pengumuman ? 'text-emerald-600' : 'text-slate-400' }} uppercase tracking-wider">
                        {{ $enable_pengumuman ? 'Pintu Pengumuman Terbuka' : 'Pintu Pengumuman Tertutup' }}
                    </span>
                </div>
                <label class="relative inline-flex items-center cursor-pointer scale-125">
                    <input type="checkbox" wire:model="enable_pengumuman" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>

            <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex gap-3">
                <span class="text-xl">⚠️</span>
                <p class="text-[11px] font-bold text-amber-800 leading-relaxed">
                    Peringatan: Pastikan proses analisis data dan verifikasi akhir sudah selesai 100% sebelum mengaktifkan fitur ini untuk publik.
                </p>
            </div>

            <div class="pt-4 space-y-6">
                <h6 class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Upload Dokumen Pengumuman</h6>
                
                {{-- File SK --}}
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Surat Keputusan (SK)</span>
                            @if($current_file_sk)
                                <a href="{{ asset('storage/' . $current_file_sk) }}" target="_blank" class="text-xs font-black text-blue-600 hover:underline flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Lihat SK Saat Ini
                                </a>
                            @else
                                <span class="text-xs font-bold text-slate-400 italic">Belum ada file SK</span>
                            @endif
                        </div>
                        <div wire:loading wire:target="file_sk_pengumuman">
                            <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-600 border-t-transparent"></div>
                        </div>
                    </div>
                    <input type="file" wire:model="file_sk_pengumuman" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>

                {{-- File Daftar Siswa --}}
                <div class="p-6 bg-white rounded-2xl border border-slate-100 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="space-y-1">
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Daftar Siswa Lolos (Lampiran)</span>
                            @if($current_file_daftar)
                                <a href="{{ asset('storage/' . $current_file_daftar) }}" target="_blank" class="text-xs font-black text-blue-600 hover:underline flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    Lihat Daftar Saat Ini
                                </a>
                            @else
                                <span class="text-xs font-bold text-slate-400 italic">Belum ada file daftar siswa</span>
                            @endif
                        </div>
                        <div wire:loading wire:target="file_daftar_siswa">
                            <div class="animate-spin rounded-full h-4 w-4 border-2 border-blue-600 border-t-transparent"></div>
                        </div>
                    </div>
                    <input type="file" wire:model="file_daftar_siswa" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-8">
            <button wire:click="saveFeatureConfig" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                Update Status Pengumuman
            </button>
        </div>
    </div>
</div>
