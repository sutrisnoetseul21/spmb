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

    {{-- Prestasi List (Editable) --}}
    <div class="rounded-[1.5rem] border border-slate-200 bg-slate-50/60 p-5">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h4 class="text-xs font-extrabold text-slate-500 uppercase tracking-widest">Daftar Prestasi</h4>
                <p class="text-[10px] font-bold text-slate-400 uppercase mt-1">Total: {{ count($data['achievements_data']) }} data</p>
            </div>
            @if(!$readonly)
            <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 rounded-xl bg-blue-50 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-blue-600 transition hover:bg-blue-600 hover:text-white">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                Tambah Prestasi
            </button>
            @endif
        </div>

        <div class="space-y-4">
            @forelse($data['achievements_data'] as $index => $ach)
            <div class="group relative rounded-2xl border border-slate-200 bg-white p-5 transition-all hover:border-blue-200 hover:shadow-md">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
                    <div class="flex-1 min-w-[200px]">
                        <label class="{{ $lb }}">Nama Lomba / Prestasi</label>
                        <input type="text" wire:model="data.achievements_data.{{ $index }}.nama_lomba" @disabled($readonly) class="{{ $ic }}" placeholder="Contoh: Juara 1 Lomba Matematika">
                    </div>
                    <div class="w-full lg:w-40">
                        <label class="{{ $lb }}">Tingkat</label>
                        <select wire:model="data.achievements_data.{{ $index }}.tingkat" @disabled($readonly) class="{{ $ic }} px-2">
                            <option value="">-- Pilih --</option>
                            <option value="Kecamatan">Kecamatan</option>
                            <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Internasional">Internasional</option>
                            <option value="Kepemimpinan Organisasi">Kepemimpinan Organisasi</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-40">
                        <label class="{{ $lb }}">Peringkat</label>
                        <select wire:model="data.achievements_data.{{ $index }}.peringkat" @disabled($readonly) class="{{ $ic }} px-2">
                            <option value="">-- Pilih --</option>
                            <option value="Juara 1">Juara 1</option>
                            <option value="Juara 2">Juara 2</option>
                            <option value="Juara 3">Juara 3</option>
                            <option value="Harapan">Harapan</option>
                            <option value="Peserta">Peserta</option>
                            <option value="Ketua Pratama">Ketua Pratama / Pimpinan Regu Utama</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-24">
                        <label class="{{ $lb }}">Tahun</label>
                        <input type="number" wire:model="data.achievements_data.{{ $index }}.tahun" @disabled($readonly) class="{{ $ic }} px-2">
                    </div>
                    <div class="w-full lg:w-28">
                        <label class="{{ $lb }}">Skor</label>
                        <input type="number" step="0.01" wire:model.live.blur="data.achievements_data.{{ $index }}.skor" @disabled($readonly) class="{{ $ic }} border-blue-100 bg-blue-50 text-blue-600 focus:border-blue-600 focus:ring-blue-600/5 px-2">
                    </div>
                </div>

                @if(!$readonly)
                <button type="button" 
                        wire:click="removeAchievement({{ $index }})" 
                        class="absolute -right-2 -top-2 flex h-8 w-8 items-center justify-center rounded-full border border-rose-100 bg-white text-rose-500 opacity-0 shadow-lg transition-all hover:bg-rose-500 hover:text-white group-hover:opacity-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                @endif
            </div>
            @empty
            <div class="rounded-2xl border-2 border-dashed border-slate-200 bg-white/50 p-12 text-center transition-all hover:bg-white">
                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-50 text-slate-300">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                </div>
                <h5 class="text-sm font-black text-slate-800">Belum Ada Prestasi</h5>
                <p class="mt-1 text-xs font-bold text-slate-400">Klik tombol di atas untuk menambahkan data prestasi siswa.</p>
            </div>
            @endforelse
        </div>
    </div>

    @if(!$readonly)
        <div class="flex justify-end border-t border-slate-100 pt-6">
            <button wire:click="saveSection('akademik')" class="{{ $sb }}">Simpan Akademik</button>
        </div>
    @endif
</div>
