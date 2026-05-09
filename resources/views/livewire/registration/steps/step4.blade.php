<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Orang Tua</h3>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data ayah, ibu, dan wali (jika ada).</p>
    </div>

    <div class="space-y-8">
        <!-- Ayah -->
        <div class="p-6 bg-blue-50/50 rounded-2xl border border-blue-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <svg class="w-20 h-20 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <h4 class="text-sm font-extrabold text-blue-600 uppercase tracking-widest mb-6 flex items-center gap-2">
                <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                Ayah Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ayah <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parent_data.nama_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.nama_ayah') border-red-500 @enderror">
                    @error('parent_data.nama_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ayah</label>
                    <input type="text" wire:model="parent_data.nik_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pendidikan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ayah') border-red-500 @enderror">
                        <option value="">Pilih Pendidikan</option>
                        <option value="01) Tidak sekolah">01) Tidak sekolah</option>
                        <option value="02) Putus SD">02) Putus SD</option>
                        <option value="03) SD Sederajat">03) SD Sederajat</option>
                        <option value="04) SMP Sederajat">04) SMP Sederajat</option>
                        <option value="05) SMA Sederajat">05) SMA Sederajat</option>
                        <option value="06) D1">06) D1</option>
                        <option value="07) D2">07) D2</option>
                        <option value="08) D3">08) D3</option>
                        <option value="09) D4/S1">09) D4/S1</option>
                        <option value="10) S2">10) S2</option>
                        <option value="11) S3">11) S3</option>
                    </select>
                    @error('parent_data.pendidikan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pekerjaan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pekerjaan_ayah') border-red-500 @enderror">
                        <option value="">Pilih Pekerjaan</option>
                        <option value="01) Tidak bekerja">01) Tidak bekerja</option>
                        <option value="02) Nelayan">02) Nelayan</option>
                        <option value="03) Petani">03) Petani</option>
                        <option value="04) Peternak">04) Peternak</option>
                        <option value="05) PNS/TNI/POLRI">05) PNS/TNI/POLRI</option>
                        <option value="06) Karyawan Swasta">06) Karyawan Swasta</option>
                        <option value="07) Pedagang Kecil">07) Pedagang Kecil</option>
                        <option value="08) Pedagang Besar">08) Pedagang Besar</option>
                        <option value="09) Wiraswasta">09) Wiraswasta</option>
                        <option value="10) Wirausaha">10) Wirausaha</option>
                        <option value="11) Buruh">11) Buruh</option>
                        <option value="12) Pensiunan">12) Pensiunan</option>
                    </select>
                    @error('parent_data.pekerjaan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ayah') border-red-500 @enderror">
                        <option value="">Pilih Penghasilan</option>
                        <option value="01) < Rp. 500.000">01) < Rp. 500.000</option>
                        <option value="02) Rp. 500.000-Rp.999.999">02) Rp. 500.000-Rp.999.999</option>
                        <option value="03) Rp. 1.000.000-Rp.1.999.999">03) Rp. 1.000.000-Rp.1.999.999</option>
                        <option value="04) Rp.2.000.000-Rp.4.999.999">04) Rp.2.000.000-Rp.4.999.999</option>
                        <option value="05) Rp.5.000.000-Rp.20.000.000">05) Rp.5.000.000-Rp.20.000.000</option>
                        <option value="06) > Rp.20.000.000">06) > Rp.20.000.000</option>
                        <option value="07) Tidak Berpenghasilan">07) Tidak Berpenghasilan</option>
                    </select>
                    @error('parent_data.penghasilan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Ibu -->
        <div class="p-6 bg-pink-50/50 rounded-2xl border border-pink-100 relative overflow-hidden">
            <div class="absolute top-0 right-0 p-4 opacity-10">
                <svg class="w-20 h-20 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
            </div>
            <h4 class="text-sm font-extrabold text-pink-600 uppercase tracking-widest mb-6 flex items-center gap-2">
                <span class="w-2 h-2 bg-pink-600 rounded-full"></span>
                Ibu Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ibu <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parent_data.nama_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.nama_ibu') border-red-500 @enderror">
                    @error('parent_data.nama_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ibu</label>
                    <input type="text" wire:model="parent_data.nik_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pendidikan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ibu') border-red-500 @enderror">
                        <option value="">Pilih Pendidikan</option>
                        <option value="01) Tidak sekolah">01) Tidak sekolah</option>
                        <option value="02) Putus SD">02) Putus SD</option>
                        <option value="03) SD Sederajat">03) SD Sederajat</option>
                        <option value="04) SMP Sederajat">04) SMP Sederajat</option>
                        <option value="05) SMA Sederajat">05) SMA Sederajat</option>
                        <option value="06) D1">06) D1</option>
                        <option value="07) D2">07) D2</option>
                        <option value="08) D3">08) D3</option>
                        <option value="09) D4/S1">09) D4/S1</option>
                        <option value="10) S2">10) S2</option>
                        <option value="11) S3">11) S3</option>
                    </select>
                    @error('parent_data.pendidikan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pekerjaan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pekerjaan_ibu') border-red-500 @enderror">
                        <option value="">Pilih Pekerjaan</option>
                        <option value="01) Tidak bekerja">01) Tidak bekerja</option>
                        <option value="02) Nelayan">02) Nelayan</option>
                        <option value="03) Petani">03) Petani</option>
                        <option value="04) Peternak">04) Peternak</option>
                        <option value="05) PNS/TNI/POLRI">05) PNS/TNI/POLRI</option>
                        <option value="06) Karyawan Swasta">06) Karyawan Swasta</option>
                        <option value="07) Pedagang Kecil">07) Pedagang Kecil</option>
                        <option value="08) Pedagang Besar">08) Pedagang Besar</option>
                        <option value="09) Wiraswasta">09) Wiraswasta</option>
                        <option value="10) Wirausaha">10) Wirausaha</option>
                        <option value="11) Buruh">11) Buruh</option>
                        <option value="12) Pensiunan">12) Pensiunan</option>
                    </select>
                    @error('parent_data.pekerjaan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ibu') border-red-500 @enderror">
                        <option value="">Pilih Penghasilan</option>
                        <option value="01) < Rp. 500.000">01) < Rp. 500.000</option>
                        <option value="02) Rp. 500.000-Rp.999.999">02) Rp. 500.000-Rp.999.999</option>
                        <option value="03) Rp. 1.000.000-Rp.1.999.999">03) Rp. 1.000.000-Rp.1.999.999</option>
                        <option value="04) Rp.2.000.000-Rp.4.999.999">04) Rp.2.000.000-Rp.4.999.999</option>
                        <option value="05) Rp.5.000.000-Rp.20.000.000">05) Rp.5.000.000-Rp.20.000.000</option>
                        <option value="06) > Rp.20.000.000">06) > Rp.20.000.000</option>
                        <option value="07) Tidak Berpenghasilan">07) Tidak Berpenghasilan</option>
                    </select>
                    @error('parent_data.penghasilan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <!-- Wali -->
        <div class="p-6 bg-slate-50 rounded-2xl border border-2 border-slate-300 border-dashed relative">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <h4 class="text-sm font-extrabold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                    Data Wali (Opsional)
                </h4>
                <div class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-2 border-slate-300 shadow-sm">
                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-tighter ml-2">Salin dari:</span>
                    <button type="button" wire:click="copyParentToWali('ayah')" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-extrabold hover:bg-blue-600 hover:text-white transition-all">AYAH</button>
                    <button type="button" wire:click="copyParentToWali('ibu')" class="px-3 py-1.5 bg-pink-50 text-pink-600 rounded-lg text-[10px] font-extrabold hover:bg-pink-600 hover:text-white transition-all">IBU</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Wali</label>
                    <input type="text" wire:model="parent_data.nama_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Wali</label>
                    <input type="text" wire:model="parent_data.nik_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                    <select wire:model="parent_data.pendidikan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih Pendidikan</option>
                        <option value="01) Tidak sekolah">01) Tidak sekolah</option>
                        <option value="02) Putus SD">02) Putus SD</option>
                        <option value="03) SD Sederajat">03) SD Sederajat</option>
                        <option value="04) SMP Sederajat">04) SMP Sederajat</option>
                        <option value="05) SMA Sederajat">05) SMA Sederajat</option>
                        <option value="06) D1">06) D1</option>
                        <option value="07) D2">07) D2</option>
                        <option value="08) D3">08) D3</option>
                        <option value="09) D4/S1">09) D4/S1</option>
                        <option value="10) S2">10) S2</option>
                        <option value="11) S3">11) S3</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pekerjaan</label>
                    <select wire:model="parent_data.pekerjaan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih Pekerjaan</option>
                        <option value="01) Tidak bekerja">01) Tidak bekerja</option>
                        <option value="02) Nelayan">02) Nelayan</option>
                        <option value="03) Petani">03) Petani</option>
                        <option value="04) Peternak">04) Peternak</option>
                        <option value="05) PNS/TNI/POLRI">05) PNS/TNI/POLRI</option>
                        <option value="06) Karyawan Swasta">06) Karyawan Swasta</option>
                        <option value="07) Pedagang Kecil">07) Pedagang Kecil</option>
                        <option value="08) Pedagang Besar">08) Pedagang Besar</option>
                        <option value="09) Wiraswasta">09) Wiraswasta</option>
                        <option value="10) Wirausaha">10) Wirausaha</option>
                        <option value="11) Buruh">11) Buruh</option>
                        <option value="12) Pensiunan">12) Pensiunan</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                    <select wire:model="parent_data.penghasilan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih Penghasilan</option>
                        <option value="01) < Rp. 500.000">01) < Rp. 500.000</option>
                        <option value="02) Rp. 500.000-Rp.999.999">02) Rp. 500.000-Rp.999.999</option>
                        <option value="03) Rp. 1.000.000-Rp.1.999.999">03) Rp. 1.000.000-Rp.1.999.999</option>
                        <option value="04) Rp.2.000.000-Rp.4.999.999">04) Rp.2.000.000-Rp.4.999.999</option>
                        <option value="05) Rp.5.000.000-Rp.20.000.000">05) Rp.5.000.000-Rp.20.000.000</option>
                        <option value="06) > Rp.20.000.000">06) > Rp.20.000.000</option>
                        <option value="07) Tidak Berpenghasilan">07) Tidak Berpenghasilan</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
