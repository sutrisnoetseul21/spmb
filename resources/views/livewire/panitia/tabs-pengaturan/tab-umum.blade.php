<div class="p-8 space-y-8" wire:key="tab-umum">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="md:col-span-3">
            <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Konfigurasi Identitas Aplikasi
            </h4>
        </div>
        <div class="md:col-span-3">
            <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Nama Aplikasi / Branding</label>
            <input type="text" wire:model="site_name" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all" placeholder="Contoh: PORTAL SPMB">
        </div>
        <div class="md:col-span-3">
            <div class="p-6 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <div class="relative group">
                        <div class="w-32 h-32 bg-white rounded-2xl border-2 border-slate-200 flex items-center justify-center overflow-hidden shadow-inner">
                            @if ($site_logo)
                                <img src="{{ $site_logo->temporaryUrl() }}" class="w-full h-full object-contain p-2">
                            @elseif ($current_logo)
                                <img src="{{ asset('storage/' . $current_logo) }}" class="w-full h-full object-contain p-2">
                            @endif
                        </div>
                        <div class="absolute -bottom-2 -right-2 p-2 bg-blue-600 text-white rounded-xl shadow-lg opacity-0 group-hover:opacity-100 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><circle cx="12" cy="13" r="3"></circle></svg>
                        </div>
                    </div>
                    <div class="flex-1 space-y-3">
                        <h5 class="text-sm font-black text-slate-700 uppercase tracking-wide">Logo Aplikasi</h5>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest leading-relaxed">Format: PNG, JPG (Maks 2MB).<br>Direkomendasikan ukuran persegi (1:1) dengan latar transparan.</p>
                        <input type="file" wire:model="site_logo" class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    </div>
                </div>
            </div>
        </div>
        <div class="md:col-span-3 pt-6 border-t border-slate-100">
            <button wire:click="saveUmum" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>
