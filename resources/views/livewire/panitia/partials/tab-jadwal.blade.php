<div class="p-8 space-y-8" wire:key="tab-jadwal">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Group 1: Pendaftaran -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
            <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-amber-600 rounded-full"></span>
                Tahap Pendaftaran (4 Hari)
            </h4>
            <div class="grid grid-cols-4 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                    <input type="date" wire:model="tgl_pendaftaran_1" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                    <input type="date" wire:model="tgl_pendaftaran_2" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-3</label>
                    <input type="date" wire:model="tgl_pendaftaran_3" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-4</label>
                    <input type="date" wire:model="tgl_pendaftaran_4" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-amber-500 rounded-2xl font-bold text-xs transition-all">
                </div>
            </div>
        </div>

        <!-- Group 1.5: Ukur Jarak -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Jadwal Ukur Jarak (2 Hari)
            </h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                    <input type="date" wire:model="tgl_ukur_jarak_1" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                    <input type="date" wire:model="tgl_ukur_jarak_2" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-xs transition-all">
                </div>
            </div>
        </div>

        <!-- Group 2: Analisis & Pengumuman -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
            <h4 class="text-xs font-black text-emerald-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-emerald-600 rounded-full"></span>
                Verifikasi & Pengumuman
            </h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Mulai Analisis</label>
                    <input type="date" wire:model="tgl_analisis_mulai" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-xs transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Selesai Analisis</label>
                    <input type="date" wire:model="tgl_analisis_selesai" class="w-full px-3 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-xs transition-all">
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Tanggal Pengumuman Lolos</label>
                <input type="date" wire:model="tgl_pengumuman" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-emerald-500 rounded-2xl font-bold text-sm transition-all">
            </div>
        </div>

        <!-- Group 3: Daftar Ulang -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
            <h4 class="text-xs font-black text-purple-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-purple-600 rounded-full"></span>
                Tahap Daftar Ulang (2 Hari)
            </h4>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-1</label>
                    <input type="date" wire:model="tgl_daftar_ulang_1" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-purple-500 rounded-2xl font-bold text-sm transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Hari Ke-2</label>
                    <input type="date" wire:model="tgl_daftar_ulang_2" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-purple-500 rounded-2xl font-bold text-sm transition-all">
                </div>
            </div>
        </div>

        <!-- Group 4: Awal Masuk Sekolah -->
        <div class="p-6 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6">
            <h4 class="text-xs font-black text-slate-600 uppercase tracking-widest flex items-center gap-2">
                <span class="w-2 h-2 bg-slate-600 rounded-full"></span>
                Awal Masuk Sekolah
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Awal Tahun Pelajaran</label>
                    <input type="date" wire:model="tgl_awal_tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-slate-500 rounded-2xl font-bold text-sm transition-all">
                </div>
                <div class="flex items-end pb-3">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative">
                            <input type="checkbox" wire:model="is_aktif_jadwal" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-100 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </div>
                        <span class="text-[10px] font-black text-slate-600 uppercase tracking-widest group-hover:text-blue-600 transition-colors">Jadwal Aktif</span>
                    </label>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Keterangan / Catatan</label>
                <textarea wire:model="keterangan_jadwal" rows="2" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Catatan tambahan..."></textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end pt-4 border-t border-slate-50">
        <button wire:click="saveSchedule" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            Simpan Perubahan Jadwal
        </button>
    </div>
</div>
