<!-- step4 -->
<div wire:key="step-4" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pendidikan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ayah') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="S1">S1</option>
                    </select>
                    @error('parent_data.pendidikan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ayah') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        <option value="<500k">< 500rb</option>
                        <option value="500k-1m">500rb-1jt</option>
                        <option value="1m-2m">1jt-2jt</option>
                        <option value=">2m">> 2jt</option>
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.pendidikan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ibu') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="S1">S1</option>
                    </select>
                    @error('parent_data.pendidikan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                    <select wire:model="parent_data.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ibu') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        <option value="<500k">< 500rb</option>
                        <option value="500k-1m">500rb-1jt</option>
                        <option value="1m-2m">1jt-2jt</option>
                        <option value=">2m">> 2jt</option>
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                    <input type="number" wire:model="parent_data.tahun_lahir_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                    <select wire:model="parent_data.pendidikan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA">SMA</option>
                        <option value="S1">S1</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                    <select wire:model="parent_data.penghasilan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih</option>
                        <option value="<500k">< 500rb</option>
                        <option value="500k-1m">500rb-1jt</option>
                        <option value="1m-2m">1jt-2jt</option>
                        <option value=">2m">> 2jt</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
