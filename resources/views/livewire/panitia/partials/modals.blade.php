<div>
    <!-- Modal Path -->
    @if($showPathModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-lg font-black text-slate-900">{{ $pathId ? 'Edit Jalur' : 'Tambah Jalur Baru' }}</h3>
                    <button wire:click="$set('showPathModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Nama Jalur</label>
                        <input type="text" wire:model="path_nama" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Kuota (Siswa)</label>
                            <input type="number" wire:model="path_kuota" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Target (%)</label>
                            <div class="relative">
                                <input type="number" wire:model="path_kuota_persen" readonly class="w-full px-4 py-3 bg-slate-100 border-2 border-slate-200 text-slate-500 rounded-2xl font-bold text-sm cursor-not-allowed outline-none">
                                <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-400">%</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Urutan</label>
                            <input type="number" wire:model="path_urutan" min="1" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5">Dasar Seleksi Utama</label>
                            <select wire:model="path_dasar_seleksi" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm">
                                <option value="jarak">Jarak ke Sekolah</option>
                                <option value="nilai">Total Nilai TKA</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 pt-2">
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" wire:model="path_status" class="sr-only peer">
                            <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        </label>
                        <span class="text-xs font-black text-slate-700 uppercase tracking-widest">Status Jalur Aktif</span>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showPathModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="savePath" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 shadow-lg shadow-blue-200 active:scale-95 transition-all">Simpan Jalur</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Range (Distance/Score) -->
    @if($showRangeModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between {{ $rangeType == 'distance' ? 'bg-amber-50/50' : 'bg-indigo-50/50' }}">
                    <h3 class="text-lg font-black text-slate-900">
                        {{ $rangeId ? 'Edit' : 'Tambah' }} {{ $rangeType == 'distance' ? 'Range Jarak' : 'Range Nilai' }}
                    </h3>
                    <button wire:click="$set('showRangeModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama / Label Range</label>
                        <input type="text" wire:model="range_name" placeholder="{{ $rangeType == 'distance' ? 'Contoh: 0 - 500m' : 'Contoh: Sangat Baik' }}" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Minimal {{ $rangeType == 'distance' ? '(m)' : 'Nilai' }}</label>
                            <input type="number" wire:model="range_min" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Maksimal {{ $rangeType == 'distance' ? '(m)' : 'Nilai' }}</label>
                            <input type="number" wire:model="range_max" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showRangeModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="saveRange" class="flex-1 py-3.5 {{ $rangeType == 'distance' ? 'bg-amber-600 shadow-amber-100' : 'bg-indigo-600 shadow-indigo-100' }} text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg active:scale-95 transition-all">Simpan Range</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal School -->
    @if($showSchoolModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-lg font-black text-slate-900">{{ $schoolId ? 'Edit Sekolah' : 'Tambah Sekolah Baru' }}</h3>
                    <button wire:click="$set('showSchoolModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Sekolah</label>
                            <input type="text" wire:model="school_nama" placeholder="Contoh: SMP Negeri 1 Jakarta" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            @error('school_nama') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">NPSN</label>
                            <input type="number" wire:model="school_npsn" placeholder="8 digit angka" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            @error('school_npsn') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kecamatan</label>
                            <input type="text" wire:model="school_kecamatan" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            @error('school_kecamatan') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Kabupaten / Kota</label>
                            <input type="text" wire:model="school_kabupaten" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                            @error('school_kabupaten') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Alamat Lengkap</label>
                            <textarea wire:model="school_alamat" rows="2" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all" placeholder="Jl. Raya No..."></textarea>
                            @error('school_alamat') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showSchoolModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="saveSchoolOfOrigin" wire:loading.attr="disabled" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all flex items-center justify-center gap-2">
                        <span wire:loading wire:target="saveSchoolOfOrigin" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></span>
                        Simpan Sekolah
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
