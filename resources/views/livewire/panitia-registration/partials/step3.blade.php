<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <!-- Section 2: Data Orang Tua / Wali -->
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Orang Tua / Wali</h3>
        <p class="text-slate-500 font-medium mt-1">Lengkapi data Ayah, Ibu, dan Wali (jika ada).</p>
    </div>

    <div class="space-y-12">
        {{-- Ayah --}}
        <section class="space-y-6">
            <h4 class="text-sm font-black text-blue-600 uppercase tracking-[0.2em] flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center">1</span>
                Data Ayah Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ayah <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ayah') border-red-500 bg-red-50 @enderror">
                    @error('parentForm.nama_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan Ayah</label>
                    <select wire:model="parentForm.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ayah') border-red-500 bg-red-50 @enderror">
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
        </section>

        {{-- Ibu --}}
        <section class="space-y-6 pt-8 border-t border-slate-100">
            <h4 class="text-sm font-black text-rose-600 uppercase tracking-[0.2em] flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center">2</span>
                Data Ibu Kandung
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ibu <span class="text-rose-500">*</span></label>
                    <input type="text" wire:model="parentForm.nama_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.nama_ibu') border-red-500 bg-red-50 @enderror">
                    @error('parentForm.nama_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan Ibu</label>
                    <select wire:model="parentForm.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parentForm.penghasilan_ibu') border-red-500 bg-red-50 @enderror">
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
        </section>

        {{-- Wali --}}
        <section class="space-y-6 pt-8 border-t border-slate-100">
            <div class="flex items-center justify-between">
                <h4 class="text-sm font-black text-slate-600 uppercase tracking-[0.2em] flex items-center gap-3">
                    <span class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">3</span>
                    Data Wali (Opsional)
                </h4>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="copyParentToWali('ayah')" class="text-[10px] font-black text-blue-600 bg-blue-50 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-all uppercase tracking-wider">Sama dengan Ayah</button>
                    <button type="button" wire:click="copyParentToWali('ibu')" class="text-[10px] font-black text-rose-600 bg-rose-50 px-3 py-1.5 rounded-lg hover:bg-rose-100 transition-all uppercase tracking-wider">Sama dengan Ibu</button>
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
        </section>
    </div>

    <!-- Section 1: Alamat & Domisili -->
    <div class="mt-12 pt-8 border-t border-slate-200 mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Alamat & Domisili</h3>
        <p class="text-slate-500 font-medium mt-1">Pastikan data alamat sesuai dengan Kartu Keluarga (KK).</p>
    </div>

    <div class="space-y-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <div class="md:col-span-8 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Alamat Jalan / Dusun</label>
                <input type="text" wire:model="addressForm.alamat_jalan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.alamat_jalan') border-red-500 bg-red-50 @enderror" placeholder="Contoh: Jl. Merdeka No. 123">
                @error('addressForm.alamat_jalan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RT</label>
                <input type="text" wire:model="addressForm.rt" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
            </div>
            <div class="md:col-span-2 space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">RW</label>
                <input type="text" wire:model="addressForm.rw" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Desa / Kelurahan</label>
                <input type="text" wire:model="addressForm.desa_kelurahan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.desa_kelurahan') border-red-500 bg-red-50 @enderror">
                @error('addressForm.desa_kelurahan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kecamatan</label>
                <input type="text" wire:model="addressForm.kecamatan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kecamatan') border-red-500 bg-red-50 @enderror">
                @error('addressForm.kecamatan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Kabupaten / Kota</label>
                <input type="text" wire:model="addressForm.kabupaten_kota" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('addressForm.kabupaten_kota') border-red-500 bg-red-50 @enderror">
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
                <option value="99) Lainnya">99) Lainnya</option>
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
