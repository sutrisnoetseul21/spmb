<div x-cloak x-show="activeTab === 'alamat'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="flex flex-col gap-4 rounded-[1.6rem] border border-violet-100 bg-violet-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-violet-400">Section 03</div>
            <h3 class="mt-2 text-2xl font-black tracking-tight text-violet-950">Alamat & Kontak</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2 {{ $fs }}">
            <label class="{{ $lb }}">Alamat Lengkap</label>
            <textarea wire:model="data.alamat_jalan" @disabled($readonly) class="{{ $ic }}" rows="2"></textarea>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Dusun</label>
            <input type="text" wire:model="data.dusun" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">RT</label>
            <input type="text" wire:model="data.rt" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">RW</label>
            <input type="text" wire:model="data.rw" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Desa / Kelurahan</label>
            <input type="text" wire:model="data.desa_kelurahan" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Kecamatan</label>
            <input type="text" wire:model="data.kecamatan" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Kabupaten / Kota</label>
            <input type="text" wire:model="data.kabupaten_kota" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Provinsi</label>
            <input type="text" wire:model="data.provinsi" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Kode POS</label>
            <input type="text" wire:model="data.kodepos" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tempat Tinggal</label>
            <select wire:model="data.tempat_tinggal" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih</option>
                <option value="01) Bersama orang tua">01) Bersama orang tua</option>
                <option value="02) Wali">02) Wali</option>
                <option value="03) Kos">03) Kos</option>
                <option value="04) Asrama">04) Asrama</option>
                <option value="05) Panti Asuhan">05) Panti Asuhan</option>
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Transportasi</label>
            <select wire:model="data.mode_transportasi" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih</option>
                <option value="Bersepeda">Bersepeda</option>
                <option value="Kendaraan Bermotor">Kendaraan Bermotor</option>
                <option value="Mobil">Mobil</option>
                <option value="Transportasi Umum">Transportasi Umum</option>
                <option value="Lainnya">Lainnya</option>
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No HP Orang Tua</label>
            <input type="text" wire:model="data.no_hp_ortu" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No. Telp Rumah</label>
            <input type="text" wire:model="data.no_telp_rumah" @disabled($readonly) class="{{ $ic }}">
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('alamat')" class="{{ $sb }}">Simpan Alamat</button>
        </div>
    @endif
</div>
