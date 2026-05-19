<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
        <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
        </div>
        <div class="p-6 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-3 text-white">
            <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
            <div class="text-3xl font-black">{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}</div>
        </div>
    </div>

    {{-- Tampilkan Info Jarak jika ada (Khusus Jalur Prestasi yang sudah ukur jarak) --}}
    @if($distance_measurement_id && $selected_measurement)
    <div class="mb-10 p-6 bg-emerald-50 border-2 border-emerald-100 rounded-2xl animate-in zoom-in-95 duration-300">
        <h4 class="text-xs font-black text-emerald-700 uppercase tracking-[0.2em] mb-4 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            Data Jarak Terintegrasi
        </h4>
        <div>
            <p class="text-2xl font-black text-slate-900">{{ number_format($selected_measurement->jarak_meter, 0, ',', '.') }} <span class="text-sm font-bold text-slate-400 uppercase">meter</span></p>
            <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-widest mt-1 italic text-xs">Data ini tersimpan sebagai cadangan validasi jika pendaftar melakukan pindah jalur.</p>
        </div>
    </div>
    @endif

    <div class="bg-slate-50 rounded-2xl border-2 border-slate-300 p-6 sm:p-8" x-data="{ showAchievementGuide: false }">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-2">
                <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Data Sertifikat / Prestasi</h4>
                <button type="button" @click="showAchievementGuide = true" class="w-6 h-6 flex items-center justify-center bg-slate-200 text-slate-500 rounded-full hover:bg-blue-600 hover:text-white transition-all shadow-sm group">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                </button>
            </div>
            <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                TAMBAH PRESTASI
            </button>
        </div>

        {{-- Achievement Guide Modal --}}
        <div x-show="showAchievementGuide" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6" x-cloak>
            
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showAchievementGuide = false"></div>
            
            <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
                <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-blue-600 text-white">
                    <h3 class="font-black uppercase tracking-widest text-sm flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
                        Panduan Penskoran Prestasi
                    </h3>
                    <button @click="showAchievementGuide = false" class="p-2 hover:bg-white/20 rounded-lg transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                
                <div class="p-6 sm:p-8 overflow-y-auto custom-scrollbar space-y-8">
                    <div class="p-5 bg-amber-50 border-2 border-amber-200 rounded-2xl flex items-start gap-4">
                        <div class="w-12 h-12 bg-amber-200 text-amber-700 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0V9.457c0-.644.179-1.276.51-1.821A4.493 4.493 0 0012 3.375a4.493 4.493 0 00-3.012 4.261 4.493 4.493 0 00.51 1.821V14.25h5.007z"/></svg>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-amber-800 uppercase tracking-widest mb-1">Langsung Diterima (Golden Ticket)</h4>
                            <p class="text-sm font-bold text-amber-700 leading-relaxed">Juara Internasional 1, 2, 3 dan Juara Nasional 1, 2, 3 otomatis dinyatakan LOLOS seleksi pendaftaran.</p>
                        </div>
                    </div>

                    <div class="overflow-hidden border-2 border-slate-100 rounded-2xl">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b-2 border-slate-100">
                                    <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest">Event / Jenjang</th>
                                    <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Juara</th>
                                    <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Perorangan</th>
                                    <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest text-center">Beregu</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm font-bold text-slate-600">
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 bg-blue-50/30 font-black text-blue-700" rowspan="3">PROVINSI</td>
                                    <td class="px-4 py-3 text-center">I</td>
                                    <td class="px-4 py-3 text-center bg-blue-50/50">4.0</td>
                                    <td class="px-4 py-3 text-center">3.0</td>
                                </tr>
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 text-center">II</td>
                                    <td class="px-4 py-3 text-center bg-blue-50/50">3.5</td>
                                    <td class="px-4 py-3 text-center">2.5</td>
                                </tr>
                                <tr class="border-b-2 border-slate-100">
                                    <td class="px-4 py-3 text-center">III</td>
                                    <td class="px-4 py-3 text-center bg-blue-50/50">3.0</td>
                                    <td class="px-4 py-3 text-center">2.0</td>
                                </tr>
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 bg-emerald-50/30 font-black text-emerald-700" rowspan="3">KABUPATEN</td>
                                    <td class="px-4 py-3 text-center">I</td>
                                    <td class="px-4 py-3 text-center bg-emerald-50/50">2.5</td>
                                    <td class="px-4 py-3 text-center">1.75</td>
                                </tr>
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 text-center">II</td>
                                    <td class="px-4 py-3 text-center bg-emerald-50/50">2.0</td>
                                    <td class="px-4 py-3 text-center">1.5</td>
                                </tr>
                                <tr class="border-b-2 border-slate-100">
                                    <td class="px-4 py-3 text-center">III</td>
                                    <td class="px-4 py-3 text-center bg-emerald-50/50">1.5</td>
                                    <td class="px-4 py-3 text-center">1.25</td>
                                </tr>
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 bg-slate-50 font-black text-slate-700" rowspan="3">KECAMATAN</td>
                                    <td class="px-4 py-3 text-center">I</td>
                                    <td class="px-4 py-3 text-center bg-slate-100/50">1.0</td>
                                    <td class="px-4 py-3 text-center">0.75</td>
                                </tr>
                                <tr class="border-b border-slate-50">
                                    <td class="px-4 py-3 text-center">II</td>
                                    <td class="px-4 py-3 text-center bg-slate-100/50">0.75</td>
                                    <td class="px-4 py-3 text-center">0.5</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 text-center">III</td>
                                    <td class="px-4 py-3 text-center bg-slate-100/50">0.5</td>
                                    <td class="px-4 py-3 text-center">0.25</td>
                                </tr>
                                <tr class="border-t-2 border-slate-100 bg-amber-50/20">
                                    <td class="px-4 py-3 font-black text-amber-800 text-[10px] uppercase tracking-wider text-left">KEPEMIMPINAN ORGANISASI</td>
                                    <td class="px-4 py-3 text-center">Ketua</td>
                                    <td class="px-4 py-3 text-center bg-amber-50/50 text-amber-800 font-bold">0.5</td>
                                    <td class="px-4 py-3 text-center">-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="bg-slate-50 p-5 rounded-2xl">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 italic">Catatan Penting:</h4>
                        <ul class="space-y-2">
                            <li class="text-[11px] font-bold text-slate-500 flex gap-2">
                                <span class="text-blue-500">•</span>
                                Hanya prestasi tertinggi yang akan diambil nilainya.
                            </li>
                            <li class="text-[11px] font-bold text-slate-500 flex gap-2">
                                <span class="text-blue-500">•</span>
                                Prestasi yang diakui maksimal 3 tahun terakhir.
                            </li>
                            <li class="text-[11px] font-bold text-slate-500 flex gap-2 text-left">
                                <span class="text-blue-500">•</span>
                                Kepemimpinan organisasi (Ketua Pratama/Pemimpin Regu Utama dalam Pramuka dengan jumlah poin 0,5 yang dibuktikan dengan Surat Keputusan Kepala Sekolah).
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @foreach($academicForm->achievements_data as $index => $achievement)
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-300 shadow-sm relative group animate-in zoom-in-95 duration-300">
                    <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-4 right-4 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pr-8">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lomba / Prestasi</label>
                            <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: Juara 1 Karate">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tingkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.tingkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Sekolah">Sekolah</option>
                                <option value="Kecamatan">Kecamatan</option>
                                <option value="Kabupaten">Kabupaten/Kota</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun</label>
                            <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Peringkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.peringkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Juara 1">Juara 1</option>
                                <option value="Juara 2">Juara 2</option>
                                <option value="Juara 3">Juara 3</option>
                                <option value="Harapan">Harapan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Skor Tambahan</label>
                            <input type="number" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
