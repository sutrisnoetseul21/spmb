<div class="p-8 space-y-8 animate-in fade-in duration-500" wire:key="tab-baru">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Pengaturan Fitur Tambahan
        </h4>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Fitur Peringkat -->
        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">🏆</div>
                    <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Halaman Peringkat Publik</h5>
                </div>
                <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                    Jika diaktifkan, calon peserta dapat melihat posisi peringkat mereka secara realtime di halaman depan.
                </p>
            </div>
            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="enable_peringkat" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>

        <!-- Halaman Data Pendaftar Publik -->
        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">📋</div>
                    <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Halaman Data Pendaftar Publik</h5>
                </div>
                <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                    Jika diaktifkan, masyarakat/umum dapat melihat daftar nama pendaftar secara realtime di halaman depan.
                </p>
            </div>
            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="enable_data_pendaftar" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>


        <!-- Pendaftaran Panitia -->
        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">👨‍🏫</div>
                    <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Pendaftaran Panitia</h5>
                </div>
                <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                    Jika dinonaktifkan, panitia tidak bisa menginput data siswa baru di luar jadwal yang ditentukan.
                </p>
            </div>
            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="enable_pendaftaran_panitia" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>

        <!-- Ukur Jarak -->
        <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-xl shadow-sm">📏</div>
                    <h5 class="text-sm font-black text-slate-800 uppercase tracking-tight">Fitur Ukur Jarak</h5>
                </div>
                <p class="text-[11px] font-bold text-slate-500 leading-relaxed mb-6">
                    Gunakan ini untuk menutup akses input pengukuran jarak oleh panitia jika masa pengukuran telah usai.
                </p>
            </div>
            <div class="flex items-center justify-between bg-white px-4 py-3 rounded-2xl border border-slate-100 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Status Fitur</span>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" wire:model="enable_ukur_jarak" class="sr-only peer">
                    <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                </label>
            </div>
        </div>

    </div>

    <div class="flex justify-end pt-8 border-t border-slate-100">
        <button wire:click="saveFeatureConfig" class="px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-lg active:scale-95 transition-all">Simpan Pengaturan Fitur</button>
    </div>
</div>
