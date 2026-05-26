<div class="p-8 space-y-10 animate-in fade-in slide-in-from-bottom-4 duration-500" wire:key="tab-seleksi">
    <!-- Part 1: Bobot Penilaian -->
    <div class="bg-slate-50 p-8 rounded-3xl border-2 border-slate-200 space-y-6">
        <div class="mb-2">
            <h4 class="text-lg font-black text-slate-900 tracking-tight">Range dan Bobot</h4>
            <p class="text-xs text-slate-500 font-bold mt-1">Tentukan persentase bobot penilaian untuk seleksi otomatis.</p>
        </div>
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h4 class="text-sm font-black text-slate-900 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Perhitungan Nilai Prestasi (Bobot)
                </h4>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">Tentukan persentase penilaian seleksi jalur prestasi</p>
            </div>
            <div class="px-4 py-2 bg-white rounded-xl border border-slate-200 shadow-sm">
                <span class="text-[10px] font-black text-slate-400 uppercase">Total: </span>
                <span class="text-sm font-black {{ (int)$bobot_rapot + (int)$bobot_tka === 100 ? 'text-emerald-600' : 'text-rose-600' }}">
                    {{ (int)$bobot_rapot + (int)$bobot_tka }}%
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Bobot Nilai Rapot (%)</label>
                <div class="relative">
                    <input type="number" wire:model.live="bobot_rapot" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-300">%</span>
                </div>
            </div>
            <div>
                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1.5 ml-1">Bobot Nilai TKA (%)</label>
                <div class="relative">
                    <input type="number" wire:model.live="bobot_tka" class="w-full px-4 py-3 bg-white border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-black text-slate-300">%</span>
                </div>
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button wire:click="saveScoringConfig" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">
                Simpan Bobot Penilaian
            </button>
        </div>
    </div>

    <!-- Part 2: Range Jarak & Skor -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
        <!-- Distance Ranges -->
        <div class="space-y-4">
            <div class="flex items-center justify-between border-b-2 border-amber-100 pb-3">
                <h4 class="text-xs font-black text-amber-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-3 h-3 bg-amber-500 rounded-lg"></span>
                    Range Jarak
                </h4>
                <button wire:click="openRangeModal('distance')" class="p-2 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                <table class="w-full text-left text-[11px]">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Nama / Label</th>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Min (m)</th>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($distanceRanges as $dr)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-4 font-black text-slate-700">{{ $dr->name }}</td>
                                <td class="px-4 py-4 font-bold text-slate-500">{{ $dr->min_distance }}m - {{ $dr->max_distance }}m</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <button wire:click="openRangeModal('distance', {{ $dr->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </button>
                                        <button onclick="confirm('Hapus range ini?') || event.stopImmediatePropagation()" wire:click="deleteRange('distance', {{ $dr->id }})" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Score Ranges -->
        <div class="space-y-4">
            <div class="flex items-center justify-between border-b-2 border-indigo-100 pb-3">
                <h4 class="text-xs font-black text-indigo-600 uppercase tracking-widest flex items-center gap-2">
                    <span class="w-3 h-3 bg-indigo-500 rounded-lg"></span>
                    Range Nilai
                </h4>
                <button wire:click="openRangeModal('score')" class="p-2 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white">
                <table class="w-full text-left text-[11px]">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest">Nama / Label</th>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Range Nilai</th>
                            <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($scoreRanges as $sr)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="px-4 py-4 font-black text-slate-700">{{ $sr->name }}</td>
                                <td class="px-4 py-4 font-bold text-slate-500 text-center">{{ $sr->min_score }} - {{ $sr->max_score }}</td>
                                <td class="px-4 py-4 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                         <button wire:click="openRangeModal('score', {{ $sr->id }})" class="p-1.5 text-blue-500 hover:bg-blue-50 rounded-lg transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        </button>
                                        <button onclick="confirm('Hapus range ini?') || event.stopImmediatePropagation()" wire:click="deleteRange('score', {{ $sr->id }})" class="p-1.5 text-rose-500 hover:bg-rose-50 rounded-lg transition-all">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Part 3: Tabel Skor Prestasi -->
    <div class="bg-slate-50 p-8 rounded-3xl border-2 border-slate-200 space-y-6">
        <div class="mb-2 flex items-center justify-between">
            <div class="flex-1">
                <h4 class="text-lg font-black text-slate-900 tracking-tight">Pengaturan & Matriks Skor Prestasi</h4>
                <p class="text-xs text-slate-500 font-bold mt-1 mb-4">Pilih mode input prestasi dan atur poin matriks berdasarkan tingkat, peringkat, dan jenis.</p>
                
                <div class="max-w-xs space-y-2 mb-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Mode Input Prestasi</label>
                    <select wire:model="mode_input_prestasi" class="w-full px-4 py-2.5 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 text-sm focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all cursor-pointer">
                        <option value="otomatis">Otomatis </option>
                        <option value="manual">Manual </option>
                    </select>
                </div>
            </div>
            <button wire:click="saveSkorPrestasiConfig" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all self-end">
                Simpan Matriks & Mode
            </button>
        </div>

        <div class="overflow-x-auto rounded-3xl border border-slate-200 bg-white">
            <table class="w-full text-left text-[11px]">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center w-32">Tingkat</th>
                        <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Peringkat</th>
                        <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Perorangan</th>
                        <th class="px-4 py-4 font-black text-slate-400 uppercase tracking-widest text-center">Beregu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach(['Internasional', 'Nasional', 'Provinsi', 'Kabupaten/Kota', 'Kecamatan'] as $tingkat)
                        @foreach(['Juara 1', 'Juara 2', 'Juara 3'] as $idx => $peringkat)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            @if($idx === 0)
                                <td class="px-4 py-4 font-black text-slate-700 text-center uppercase tracking-widest border-r border-slate-100" rowspan="3">{{ $tingkat }}</td>
                            @endif
                            <td class="px-4 py-3 font-bold text-slate-500 text-center">{{ $peringkat }}</td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" step="0.01" wire:model="skor_prestasi.{{ $tingkat }}.{{ $peringkat }}.Perorangan" class="w-20 px-2 py-1.5 text-center bg-white border border-slate-300 focus:border-blue-500 rounded-lg font-bold text-[11px] transition-all">
                            </td>
                            <td class="px-4 py-3 text-center">
                                <input type="number" step="0.01" wire:model="skor_prestasi.{{ $tingkat }}.{{ $peringkat }}.Beregu" class="w-20 px-2 py-1.5 text-center bg-white border border-slate-300 focus:border-blue-500 rounded-lg font-bold text-[11px] transition-all">
                            </td>
                        </tr>
                        @endforeach
                    @endforeach
                    
                    <tr class="hover:bg-slate-50/50 transition-colors bg-amber-50/5">
                        <td class="px-4 py-4 font-black text-amber-850 text-center uppercase tracking-widest border-r border-slate-100">Kepemimpinan Organisasi</td>
                        <td class="px-4 py-3 font-bold text-slate-500 text-center">Ketua Pratama / Pimpinan Regu Utama</td>
                        <td class="px-4 py-3 text-center">
                            <input type="number" step="0.01" wire:model="skor_prestasi.Kepemimpinan Organisasi.Ketua Pratama.Perorangan" class="w-20 px-2 py-1.5 text-center bg-white border border-slate-300 focus:border-blue-500 rounded-lg font-bold text-[11px] transition-all">
                        </td>
                        <td class="px-4 py-3 text-center">
                            <input type="number" step="0.01" wire:model="skor_prestasi.Kepemimpinan Organisasi.Ketua Pratama.Beregu" class="w-20 px-2 py-1.5 text-center bg-white border border-slate-300 focus:border-blue-500 rounded-lg font-bold text-[11px] transition-all">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="text-[10px] font-bold text-slate-400 italic">* Khusus untuk Internasional dan Nasional di-set 100 agar langsung diterima (Golden Ticket).</p>
    </div>
</div>
