<!-- step3 -->
<div wire:key="step-3" class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <!-- Section 2: Data Orang Tua -->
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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ayah <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ayah') border-red-500 @enderror">
                    @error('parentForm.nama_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan Ayah</label>
                    <select wire:model="parentForm.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ayah') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                    @error('parentForm.penghasilan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>
            {{-- Hidden Ayah fields --}}
            <div class="hidden">
                <input type="text" wire:model="parentForm.nik_ayah">
                <input type="number" wire:model="parentForm.tahun_lahir_ayah">
                <select wire:model="parentForm.pendidikan_ayah">
                    <option value="">Pilih</option>
                    @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
                <select wire:model="parentForm.pekerjaan_ayah">
                    <option value="">Pilih</option>
                    @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ibu <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ibu') border-red-500 @enderror">
                    @error('parentForm.nama_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan Ibu</label>
                    <select wire:model="parentForm.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ibu') border-red-500 @enderror">
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                    @error('parentForm.penghasilan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
            </div>
            {{-- Hidden Ibu fields --}}
            <div class="hidden">
                <input type="text" wire:model="parentForm.nik_ibu">
                <input type="number" wire:model="parentForm.tahun_lahir_ibu">
                <select wire:model="parentForm.pendidikan_ibu">
                    <option value="">Pilih</option>
                    @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
                <select wire:model="parentForm.pekerjaan_ibu">
                    <option value="">Pilih</option>
                    @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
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
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Wali</label>
                    <input type="text" wire:model="parentForm.nama_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan Wali</label>
                    <select wire:model="parentForm.penghasilan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        <option value="">Pilih</option>
                        @foreach(get_penghasilan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                    </select>
                </div>
            </div>
            {{-- Hidden Wali fields --}}
            <div class="hidden">
                <input type="text" wire:model="parentForm.nik_wali">
                <input type="number" wire:model="parentForm.tahun_lahir_wali">
                <select wire:model="parentForm.pendidikan_wali">
                    <option value="">Pilih</option>
                    @foreach(get_pendidikan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
                <select wire:model="parentForm.pekerjaan_wali">
                    <option value="">Pilih</option>
                    @foreach(get_pekerjaan_list() as $val) <option value="{{ $val }}">{{ $val }}</option> @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- Section 1: Alamat & Domisili -->
    <div class="mt-12 pt-8 border-t border-slate-200 mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Alamat & Domisili</h3>
        <p class="text-slate-500 font-medium mt-1">Pastikan data alamat sesuai dengan Kartu Keluarga (KK).</p>
    </div>

    <div class="space-y-6">
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Alamat Lengkap</label>
            <textarea wire:model="addressForm.alamat_jalan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.alamat_jalan') border-red-500 bg-red-50 @enderror" rows="3" placeholder="Jl. Raya No. 123..."></textarea>
            @error('addressForm.alamat_jalan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Dusun</label>
                <input type="text" wire:model="addressForm.dusun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RT</label>
                <input type="number" wire:model="addressForm.rt" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RW</label>
                <input type="number" wire:model="addressForm.rw" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Desa/Kelurahan</label>
                <input type="text" wire:model="addressForm.desa_kelurahan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.desa_kelurahan') border-red-500 @enderror">
                @error('addressForm.desa_kelurahan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kecamatan</label>
                <input type="text" wire:model="addressForm.kecamatan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kecamatan') border-red-500 @enderror">
                @error('addressForm.kecamatan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kabupaten/Kota</label>
                <input type="text" wire:model="addressForm.kabupaten_kota" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kabupaten_kota') border-red-500 @enderror">
                @error('addressForm.kabupaten_kota') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Hidden fields for address to maintain Livewire form bindings --}}
        <div class="hidden">
            <input type="text" wire:model="addressForm.kodepos">
            <select wire:model="addressForm.tempat_tinggal">
                <option value="">Pilih</option>
                <option value="01) Bersama orang tua">01) Bersama orang tua</option>
                <option value="02) Wali">02) Wali</option>
                <option value="03) Kos">03) Kos</option>
                <option value="04) Asrama">04) Asrama</option>
                <option value="05) Panti Asuhan">05) Panti Asuhan</option>
            </select>
            <select wire:model="addressForm.mode_transportasi">
                <option value="">Pilih</option>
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
