<div x-cloak x-show="activeTab === 'periodik'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="rounded-[1.6rem] border border-cyan-100 bg-cyan-50/60 p-5">
        <div class="text-[10px] font-black uppercase tracking-[0.22em] text-cyan-400">Section 05</div>
        <h3 class="mt-2 text-2xl font-black tracking-tight text-cyan-950">Data Periodik</h3>
        <p class="mt-1 text-sm text-cyan-600/80 font-medium">Data kesehatan dan jarak tempat tinggal siswa.</p>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Tinggi Badan (cm)</label>
            <input type="number" wire:model="data.tinggi_badan" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: 160">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Berat Badan (kg)</label>
            <input type="number" wire:model="data.berat_badan" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: 50">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Lingkar Kepala (cm)</label>
            <input type="number" wire:model="data.lingkar_kepala" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: 55">
        </div>
    </div>

    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Jarak ke Sekolah (meter)</label>
            <input type="number" wire:model="data.jarak_sekolah_meter" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: 1500">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Waktu Tempuh (menit)</label>
            <input type="number" wire:model="data.waktu_tempuh_menit" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: 15">
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('periodik')" class="{{ $sb }}">Simpan Periodik</button>
        </div>
    @endif
</div>
