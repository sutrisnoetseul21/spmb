<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-6 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Alamat & Kontak</h3>
            <p class="text-slate-500 font-medium mt-1">Periksa dan edit data alamat peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Alamat & Domisili</h3>
        <p class="text-slate-500 font-medium mt-1">Pastikan data alamat sesuai dengan Kartu Keluarga (KK).</p>
    </div>

    <div class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Alamat Jalan / Dusun</label>
                <input type="text" wire:model="addressForm.alamat_jalan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.alamat_jalan') border-red-500 bg-red-50 @enderror" placeholder="Contoh: Jl. Merdeka No. 123" @disabled(!$isEditing)>
                @error('addressForm.alamat_jalan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RT</label>
                <input type="text" wire:model="addressForm.rt" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RW</label>
                <input type="text" wire:model="addressForm.rw" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Desa / Kelurahan</label>
                <input type="text" wire:model="addressForm.desa_kelurahan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.desa_kelurahan') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                @error('addressForm.desa_kelurahan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kecamatan</label>
                <input type="text" wire:model="addressForm.kecamatan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kecamatan') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                @error('addressForm.kecamatan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kabupaten / Kota</label>
                <input type="text" wire:model="addressForm.kabupaten_kota" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kabupaten_kota') border-red-500 bg-red-50 @enderror" @disabled(!$isEditing)>
                @error('addressForm.kabupaten_kota') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kode Pos</label>
                <input type="text" wire:model="addressForm.kodepos" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Tempat Tinggal</label>
                <select wire:model="addressForm.tempat_tinggal" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                    <option value="01) Bersama orang tua">01) Bersama orang tua</option>
                    <option value="02) Wali">02) Wali</option>
                    <option value="03) Kos">03) Kos</option>
                    <option value="04) Asrama">04) Asrama</option>
                    <option value="05) Panti Asuhan">05) Panti Asuhan</option>
                    <option value="99) Lainnya">99) Lainnya</option>
                </select>
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Mode Transportasi</label>
                <select wire:model="addressForm.mode_transportasi" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                    <option value="Jalan kaki">Jalan kaki</option>
                    <option value="Kendaraan pribadi">Kendaraan pribadi</option>
                    <option value="Kendaraan umum/Angkot/Pete-pete">Kendaraan umum/Angkot/Pete-pete</option>
                    <option value="Jemputan sekolah">Jemputan sekolah</option>
                    <option value="Kereta api">Kereta api</option>
                    <option value="Ojek">Ojek</option>
                    <option value="Andong/Bendi/Sado/Dokar/Delman/Becak">Andong/Bendi/Sado/Dokar/Delman/Becak</option>
                    <option value="Perahu penyeberangan/Rakit/Getek">Perahu penyeberangan/Rakit/Getek</option>
                    <option value="Bersepeda">Bersepeda</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
        </div>
    </div>
</div>
