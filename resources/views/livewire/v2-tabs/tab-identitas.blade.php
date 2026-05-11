<div x-cloak x-show="activeTab === 'identitas'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="flex flex-col gap-4 rounded-[1.6rem] border border-indigo-100 bg-indigo-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-indigo-400">Section 02</div>
            <h3 class="mt-2 text-2xl font-black tracking-tight text-indigo-950">Identitas Diri</h3>
        </div>
        <div class="rounded-full border border-indigo-200 bg-white px-4 py-2.5 text-sm font-semibold text-indigo-600">
            NISN: <span class="font-black text-indigo-900">{{ $data['nisn'] ?? '-' }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="md:col-span-2 {{ $fs }}">
            <label class="{{ $lb }}">Nama Lengkap</label>
            <input type="text" wire:model="data.nama_lengkap" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">NISN</label>
            <input type="text" wire:model="data.nisn" @disabled($readonly) maxlength="10" class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">NIK</label>
            <input type="text" wire:model="data.nik" @disabled($readonly) maxlength="16" class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No. KK</label>
            <input type="text" wire:model="data.no_kk" @disabled($readonly) maxlength="16" class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No. Registrasi Akta</label>
            <input type="text" wire:model="data.no_reg_akta" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Jenis Kelamin</label>
            <select wire:model="data.jenis_kelamin" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Agama</label>
            <select wire:model="data.agama" @disabled($readonly) class="{{ $ic }}">
                <option value="">Pilih Agama</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Budha">Budha</option>
                <option value="Khonghucu">Khonghucu</option>
            </select>
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tempat Lahir</label>
            <input type="text" wire:model="data.tempat_lahir" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tanggal Lahir</label>
            <input type="date" wire:model="data.tanggal_lahir" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Jumlah Saudara Kandung</label>
            <input type="number" wire:model="data.jumlah_saudara_kandung" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Anak Ke-</label>
            <input type="number" wire:model="data.anak_ke" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">No. HP / WhatsApp</label>
            <input type="text" wire:model="data.no_hp" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Email</label>
            <input type="email" wire:model="data.email" @disabled($readonly) class="{{ $ic }}">
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('identitas')" class="{{ $sb }}">Simpan Identitas</button>
        </div>
    @endif
</div>
