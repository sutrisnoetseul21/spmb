<div x-cloak x-show="activeTab === 'akademik'" x-transition.opacity.duration.250ms class="space-y-8">
    <div class="flex flex-col gap-4 rounded-[1.6rem] border border-emerald-100 bg-emerald-50/60 p-5 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <div class="text-[10px] font-black uppercase tracking-[0.22em] text-emerald-400">Section 06</div>
            <h3 class="mt-2 text-2xl font-black tracking-tight text-emerald-950">Akademik & Nilai</h3>
        </div>
        <div class="rounded-full border border-emerald-200 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-600">
            Skor Akhir: <span class="font-black text-emerald-900">{{ number_format($data['grade_data']['skor_akhir'] ?? 0, 2) }}</span>
        </div>
    </div>

    {{-- Nilai Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Rata-rata Rapor</label>
            <input type="number" step="0.01" wire:model.live.blur="data.grade_data.rata_rata_rapor" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Nilai TKA MTK</label>
            <input type="number" step="0.01" wire:model.live.blur="data.grade_data.nilai_tka_mtk" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Nilai TKA B.Indo</label>
            <input type="number" step="0.01" wire:model.live.blur="data.grade_data.nilai_tka_bindo" @disabled($readonly) class="{{ $ic }}">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Total TKA (Rata-rata)</label>
            <input type="number" step="0.01" wire:model="data.grade_data.nilai_tka" disabled class="{{ $ic }} bg-slate-100">
        </div>
        <div class="{{ $fs }}">
            <label class="{{ $lb }}">Skor Prestasi</label>
            <input type="number" step="0.01" wire:model="data.grade_data.skor_prestasi" disabled class="{{ $ic }}">
        </div>
        <div class="rounded-[1.5rem] bg-blue-600 p-4">
            <label class="mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-blue-100">Skor Akhir</label>
            <div class="text-2xl font-black text-white">{{ number_format($data['grade_data']['skor_akhir'] ?? 0, 2) }}</div>
        </div>
    </div>

    {{-- Prestasi List (View Only) --}}
    @if(!empty($data['achievements_data']))
    <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50/60 p-5">
        <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-widest mb-4">Data Prestasi ({{ count($data['achievements_data']) }})</h4>
        <div class="space-y-3">
            @foreach($data['achievements_data'] as $ach)
            <div class="flex items-center justify-between bg-white rounded-xl border border-slate-200 p-4">
                <div>
                    <p class="text-sm font-black text-slate-900">{{ $ach['nama_lomba'] ?? '-' }}</p>
                    <p class="text-[10px] font-bold text-slate-400 uppercase mt-0.5">{{ $ach['tingkat'] ?? '-' }} • {{ $ach['tahun'] ?? '-' }} • {{ $ach['peringkat'] ?? '-' }}</p>
                </div>
                <span class="text-sm font-black text-blue-600">+{{ $ach['skor'] ?? 0 }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="rounded-[1.5rem] border-2 border-dashed border-slate-200 p-8 text-center">
        <p class="text-sm font-bold text-slate-400">Tidak ada data prestasi.</p>
    </div>
    @endif

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('akademik')" class="{{ $sb }}">Simpan Akademik</button>
        </div>
    @endif
</div>
