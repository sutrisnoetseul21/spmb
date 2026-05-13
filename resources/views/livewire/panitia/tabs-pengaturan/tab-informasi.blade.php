<div class="p-8 space-y-8" wire:key="tab-informasi">
    <div class="space-y-6">
        <h4 class="text-xs font-black text-blue-600 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2">
            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
            Pengaturan Halaman Informasi
        </h4>
        
        <div class="space-y-6">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Judul Halaman Informasi</label>
                <input type="text" wire:model="informasi_judul" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
            </div>

            <div class="bg-slate-50 p-6 rounded-3xl border border-slate-200 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest">Alur & Jadwal Pendaftaran</p>
                    <button wire:click="addJadwal" class="px-3 py-1.5 bg-blue-600 text-white rounded-xl font-black text-[9px] uppercase tracking-widest">Tambah Baris</button>
                </div>
                <div class="space-y-3">
                    @foreach($info_jadwal as $idx => $j)
                    <div class="grid grid-cols-1 md:grid-cols-7 gap-3" wire:key="jadwal-{{ $idx }}">
                        <div class="md:col-span-3">
                            <input type="text" wire:model="info_jadwal.{{ $idx }}.kegiatan" placeholder="Kegiatan" class="w-full px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs">
                        </div>
                        <div class="md:col-span-3">
                            <input type="text" wire:model="info_jadwal.{{ $idx }}.tanggal" placeholder="Tanggal Pelaksanaan" class="w-full px-4 py-2 bg-white border border-slate-200 rounded-xl font-bold text-xs">
                        </div>
                        <div class="md:col-span-1 flex items-center">
                            <button wire:click="removeJadwal({{ $idx }})" class="p-2 text-red-500 hover:bg-red-50 rounded-lg">×</button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-8 pt-4">
                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Persyaratan Umum</label>
                    <div wire:ignore>
                        <input id="persyaratan" type="hidden" value="{{ $info_persyaratan }}">
                        <trix-editor 
                            input="persyaratan" 
                            class="trix-content bg-white border-2 border-slate-200 rounded-2xl p-4 min-h-[150px] shadow-inner focus:border-blue-500 transition-all"
                            x-data 
                            x-on:trix-change="$wire.set('info_persyaratan', $event.target.value)"
                        ></trix-editor>
                    </div>
                    @error('info_persyaratan') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Jalur Pendaftaran</label>
                    <div wire:ignore>
                        <input id="jalur" type="hidden" value="{{ $info_jalur }}">
                        <trix-editor 
                            input="jalur" 
                            class="trix-content bg-white border-2 border-slate-200 rounded-2xl p-4 min-h-[150px] shadow-inner focus:border-blue-500 transition-all"
                            x-data 
                            x-on:trix-change="$wire.set('info_jalur', $event.target.value)"
                        ></trix-editor>
                    </div>
                    @error('info_jalur') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Prosedur Pendaftaran</label>
                    <div wire:ignore>
                        <input id="prosedur" type="hidden" value="{{ $info_prosedur }}">
                        <trix-editor 
                            input="prosedur" 
                            class="trix-content bg-white border-2 border-slate-200 rounded-2xl p-4 min-h-[150px] shadow-inner focus:border-blue-500 transition-all"
                            x-data 
                            x-on:trix-change="$wire.set('info_prosedur', $event.target.value)"
                        ></trix-editor>
                    </div>
                    @error('info_prosedur') <span class="text-[10px] text-rose-500 font-bold ml-1">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">📌 Catatan Penting</label>
                    <textarea wire:model="info_catatan" rows="5" class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all shadow-inner"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">📞 Nomor HP Pengaduan (WhatsApp)</label>
                    <input type="text" wire:model="info_no_hp_pengaduan" placeholder="Contoh: 628123456789" class="w-full px-4 py-3 bg-white border-2 border-slate-200 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all shadow-inner">
                    <p class="text-[9px] text-slate-400 font-bold italic ml-1">* Gunakan format internasional tanpa tanda + atau spasi (Misal: 628xxx)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-6 border-t border-slate-100">
        <button wire:click="saveInformasi" wire:loading.attr="disabled" class="w-full sm:w-auto px-10 py-4 bg-[#0f5bd7] text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] shadow-xl shadow-blue-200 active:scale-95 transition-all">
            <span wire:loading.remove wire:target="saveInformasi">Simpan Perubahan Informasi</span>
            <span wire:loading wire:target="saveInformasi">Menyimpan...</span>
        </button>
    </div>
</div>
