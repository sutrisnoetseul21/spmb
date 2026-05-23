<div class="p-8 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="max-w-4xl">
        <div class="mb-8">
            <h3 class="text-2xl font-black text-slate-900 tracking-tight">Pengaturan Penomoran</h3>
            <p class="text-slate-500 font-medium mt-1">Atur perilaku otomatisasi dan format penomoran pendaftaran.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Registraion Number Config: PANITIA -->
            <div class="p-8 bg-slate-50 rounded-3xl border-2 border-slate-200 space-y-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.05] transition-opacity">
                    <svg class="w-24 h-24 text-slate-900" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest">Penomoran Panitia</h4>
                        <p class="text-[10px] text-slate-500 font-bold mt-1">Generate No. Pendaftaran untuk input via Panitia.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model.live="reg_no_auto" class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-[#0f5bd7] shadow-inner"></div>
                    </label>
                </div>

                <div class="space-y-4 pt-4 border-t border-slate-200">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prefix Panitia per Jalur</label>
                    @foreach($paths as $path)
                        <div class="bg-white p-3 rounded-2xl border border-slate-200 flex flex-col gap-2">
                            <span class="text-xs font-bold text-slate-700 ml-1">{{ $path->nama }}</span>
                            <div class="flex items-center gap-3">
                                <input type="text" wire:model="path_prefixes.{{ $path->id }}.panitia" placeholder="Contoh: REG-" 
                                        class="w-full px-3 py-2 bg-slate-50 border-2 border-slate-100 focus:border-blue-500 rounded-xl font-black text-sm transition-all">
                                <div class="px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl whitespace-nowrap">
                                    <span class="text-[10px] font-black text-blue-800">{{ $path_prefixes[$path->id]['panitia'] ?? '...' }}{{ $reg_no_auto ? '001' : 'XXX' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Registraion Number Config: MANDIRI -->
            <div class="p-8 bg-indigo-50/30 rounded-3xl border-2 border-indigo-100 space-y-6 relative overflow-hidden group">
                <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.05] transition-opacity">
                    <svg class="w-24 h-24 text-indigo-900" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-1-13h2v6h-2zm0 8h2v2h-2z"/></svg>
                </div>
                
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-sm font-black text-indigo-900 uppercase tracking-widest">Penomoran Mandiri</h4>
                        <p class="text-[10px] text-slate-500 font-bold mt-1">Generate No. Pendaftaran untuk pendaftaran online.</p>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model.live="reg_no_auto_mandiri" class="sr-only peer">
                        <div class="w-12 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600 shadow-inner"></div>
                    </label>
                </div>

                <div class="space-y-4 pt-4 border-t border-indigo-100">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prefix Mandiri per Jalur</label>
                    @foreach($paths as $path)
                        <div class="bg-white p-3 rounded-2xl border border-indigo-100 flex flex-col gap-2">
                            <span class="text-xs font-bold text-indigo-900 ml-1">{{ $path->nama }}</span>
                            <div class="flex items-center gap-3">
                                <input type="text" wire:model="path_prefixes.{{ $path->id }}.mandiri" placeholder="Contoh: ONLINE-" 
                                        class="w-full px-3 py-2 bg-indigo-50 border-2 border-indigo-100 focus:border-indigo-500 rounded-xl font-black text-sm transition-all">
                                <div class="px-3 py-2 bg-indigo-100 border border-indigo-200 rounded-xl whitespace-nowrap">
                                    <span class="text-[10px] font-black text-indigo-800">{{ $path_prefixes[$path->id]['mandiri'] ?? '...' }}{{ $reg_no_auto_mandiri ? '001' : 'XXX' }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="flex justify-end mt-10">
            <button wire:click="saveSystemConfig" class="group flex items-center gap-3 px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                Simpan Konfigurasi Penomoran
            </button>
        </div>
    </div>
</div>
