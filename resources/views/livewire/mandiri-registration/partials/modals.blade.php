<!-- modals -->
@if($showQuickSchoolModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                <h3 class="text-sm font-black text-slate-900 tracking-tight uppercase">Tambahkan Sekolah jika tidak ada di Pilihan Sekolah</h3>
                <button wire:click="$set('showQuickSchoolModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-8 space-y-5">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Sekolah</label>
                    <input type="text" wire:model="new_school_nama" placeholder="Contoh: SD Negeri 1..." class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    @error('new_school_nama') <p class="text-[10px] font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NPSN (Opsional)</label>
                    <input type="number" wire:model="new_school_npsn" placeholder="Kosongkan jika tidak tahu" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    @error('new_school_npsn') <p class="text-[10px] font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                <button wire:click="$set('showQuickSchoolModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                <button wire:click="saveQuickSchool" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">Simpan & Pilih</button>
            </div>
        </div>
    </div>
@endif
