<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
        <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
    </div>

    @if($selectedDasarSeleksi === 'nilai')
    <div class="mb-6 p-4 bg-blue-50 border border-blue-100 rounded-xl flex items-center gap-3">
        <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center text-blue-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        </span>
        <p class="text-xs font-bold text-blue-700">Data nilai dan prestasi telah dikunci sesuai dengan pendaftaran Jalur Prestasi di Step 1.</p>
    </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="p-6 rounded-2xl shadow-sm space-y-3 border-2 {{ $selectedDasarSeleksi === 'nilai' ? 'bg-slate-50 border-slate-200 opacity-80' : 'bg-white border-slate-300' }}">
            <div class="flex items-center justify-between">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                @if($selectedDasarSeleksi === 'nilai')
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[8px] font-black uppercase rounded-md tracking-wider">Locked</span>
                @endif
            </div>
            <input type="number" step="0.01" placeholder="0.00" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled readonly' : '' }}>
        </div>
        <div class="p-6 rounded-2xl shadow-sm space-y-3 border-2 {{ $selectedDasarSeleksi === 'nilai' ? 'bg-slate-50 border-slate-200 opacity-80' : 'bg-white border-slate-300' }}">
            <div class="flex items-center justify-between">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                @if($selectedDasarSeleksi === 'nilai')
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[8px] font-black uppercase rounded-md tracking-wider">Locked</span>
                @endif
            </div>
            <input type="number" step="0.01" placeholder="0.00" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled readonly' : '' }}>
        </div>
        <div class="p-6 rounded-2xl shadow-sm space-y-3 border-2 {{ $selectedDasarSeleksi === 'nilai' ? 'bg-slate-50 border-slate-200 opacity-80' : 'bg-white border-slate-300' }}">
            <div class="flex items-center justify-between">
                <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                @if($selectedDasarSeleksi === 'nilai')
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 text-[8px] font-black uppercase rounded-md tracking-wider">Locked</span>
                @endif
            </div>
            <input type="number" step="0.01" placeholder="0.00" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled readonly' : '' }}>
        </div>
        <div class="p-6 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-3 text-white">
            <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
            <div class="text-3xl font-black">{{ number_format($academicForm->grade_data['skor_akhir'] ?? 0, 2, '.', '') }}</div>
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
                <button type="button" @click="showAchievementGuide = true" class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 text-slate-500 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-all border border-slate-200 group">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                    <span class="text-[9px] font-black uppercase tracking-wider">Lihat Panduan Skor</span>
                </button>
            </div>
            @if($selectedDasarSeleksi !== 'nilai' && count($academicForm->achievements_data) < 5)
                <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    TAMBAH PRESTASI
                </button>
            @endif
        </div>

        {{-- Achievement Guide Modal --}}
        <div x-show="showAchievementGuide" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] overflow-y-auto" x-cloak>
            
            <div class="flex items-start sm:items-center justify-center min-h-screen p-3 sm:p-6 text-center">
                <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="showAchievementGuide = false"></div>
                
                <div class="relative bg-white rounded-2xl sm:rounded-3xl shadow-2xl w-full max-w-xl my-6 sm:my-8 text-left transform transition-all flex flex-col overflow-hidden">
                    <div class="p-4 sm:p-6 border-b border-slate-100 flex items-center justify-between bg-blue-600 text-white">
                        <h3 class="font-black uppercase tracking-widest text-[10px] sm:text-sm flex items-center gap-2 pr-4 break-words">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
                            Panduan Penskoran Prestasi
                        </h3>
                        <button @click="showAchievementGuide = false" class="p-2 hover:bg-white/20 rounded-lg transition-colors flex-shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    
                    <div class="p-4 sm:p-6 overflow-y-auto custom-scrollbar space-y-4 sm:space-y-6 max-h-[60vh] sm:max-h-[70vh]">
                        <div class="p-4 sm:p-5 bg-amber-50 border-2 border-amber-200 rounded-2xl flex items-start gap-3 sm:gap-4">
                            <div class="w-10 h-10 sm:w-12 sm:h-12 bg-amber-200 text-amber-700 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0V9.457c0-.644.179-1.276.51-1.821A4.493 4.493 0 0012 3.375a4.493 4.493 0 00-3.012 4.261 4.493 4.493 0 00.51 1.821V14.25h5.007z"/></svg>
                            </div>
                            <div>
                                <h4 class="text-[10px] sm:text-xs font-black text-amber-800 uppercase tracking-widest mb-1">Langsung Diterima (Golden Ticket)</h4>
                                <p class="text-xs sm:text-sm font-bold text-amber-700 leading-relaxed normal-case">Juara Internasional 1, 2, 3 dan Juara Nasional 1, 2, 3 otomatis dinyatakan LOLOS seleksi pendaftaran.</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto border-2 border-slate-100 rounded-2xl">
                            <table class="w-full text-left border-collapse min-w-[450px] sm:min-w-0">
                                <thead>
                                    <tr class="bg-slate-50 border-b-2 border-slate-100 text-center">
                                        <th class="px-2 py-2 sm:px-4 sm:py-3 text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest text-left">Event / Jenjang</th>
                                        <th class="px-2 py-2 sm:px-4 sm:py-3 text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest">Juara</th>
                                        <th class="px-2 py-2 sm:px-4 sm:py-3 text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest">Perorangan</th>
                                        <th class="px-2 py-2 sm:px-4 sm:py-3 text-[9px] sm:text-[10px] font-black text-slate-500 uppercase tracking-widest">Beregu</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs sm:text-sm font-bold text-slate-600 text-center">
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-blue-50/30 font-black text-blue-700 text-left" rowspan="3">PROVINSI</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">I</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-blue-50/50">4.0</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">3.0</td>
                                    </tr>
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">II</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-blue-50/50">3.5</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">2.5</td>
                                    </tr>
                                    <tr class="border-b-2 border-slate-100">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">III</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-blue-50/50">3.0</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">2.0</td>
                                    </tr>
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-emerald-50/30 font-black text-emerald-700 text-left" rowspan="3">KABUPATEN</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">I</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-emerald-50/50">2.5</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">1.75</td>
                                    </tr>
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">II</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-emerald-50/50">2.0</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">1.5</td>
                                    </tr>
                                    <tr class="border-b-2 border-slate-100">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">III</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-emerald-50/50">1.5</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">1.25</td>
                                    </tr>
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-slate-50 font-black text-slate-700 text-left" rowspan="3">KECAMATAN</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">I</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-slate-100/50">1.0</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">0.75</td>
                                    </tr>
                                    <tr class="border-b border-slate-50">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">II</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-slate-100/50">0.75</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">0.5</td>
                                    </tr>
                                    <tr>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">III</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-slate-100/50">0.5</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">0.25</td>
                                    </tr>
                                    <tr class="border-t-2 border-slate-100 bg-amber-50/20">
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 font-black text-amber-800 text-[9px] sm:text-[10px] uppercase tracking-wider text-left whitespace-normal break-words max-w-[120px] sm:max-w-none">KEPEMIMPINAN ORGANISASI</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">Ketua</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3 bg-amber-50/50 text-amber-800 font-bold">0.5</td>
                                        <td class="px-2 py-2 sm:px-4 sm:py-3">-</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="bg-slate-50 p-4 sm:p-5 rounded-2xl">
                            <h4 class="text-[9px] sm:text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3 italic">Catatan Penting:</h4>
                            <ul class="space-y-2">
                                <li class="text-[10px] sm:text-[11px] font-bold text-slate-500 flex gap-2 normal-case">
                                    <span class="text-blue-500">•</span>
                                    Hanya prestasi tertinggi yang akan diambil nilainya.
                                </li>
                                <li class="text-[10px] sm:text-[11px] font-bold text-slate-500 flex gap-2 normal-case">
                                    <span class="text-blue-500">•</span>
                                    Prestasi yang diakui maksimal 3 tahun terakhir.
                                </li>
                                <li class="text-[10px] sm:text-[11px] font-bold text-slate-500 flex gap-2 normal-case text-left">
                                    <span class="text-blue-500">•</span>
                                    Kepemimpinan organisasi (Ketua Pratama/Pemimpin Regu Utama dalam Pramuka dengan jumlah poin 0,5 yang dibuktikan dengan Surat Keputusan Kepala Sekolah).
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($academicForm->achievements_data as $index => $achievement)
                <div class="p-6 rounded-2xl border-2 shadow-sm relative group animate-in zoom-in-95 duration-300 {{ $selectedDasarSeleksi === 'nilai' ? 'bg-slate-50/50 border-slate-200' : 'bg-white border-slate-300' }}">
                    @if($selectedDasarSeleksi !== 'nilai')
                    <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-4 right-4 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pr-8">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lomba / Prestasi</label>
                            <input type="text" wire:model.blur="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500 bg-slate-50/55' : '' }}" placeholder="Contoh: Juara 1 Karate" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled' : '' }}>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tingkat</label>
                            <select wire:model.blur="academicForm.achievements_data.{{ $index }}.tingkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500 bg-slate-50/55' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled' : '' }}>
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
                            <input type="number" wire:model.blur="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500 bg-slate-50/55' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled' : '' }}>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Peringkat</label>
                            <select wire:model.blur="academicForm.achievements_data.{{ $index }}.peringkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-500 bg-slate-50/55' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled' : '' }}>
                                <option value="Juara 1">Juara 1</option>
                                <option value="Juara 2">Juara 2</option>
                                <option value="Juara 3">Juara 3</option>
                                <option value="Harapan">Harapan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Skor Tambahan</label>
                            <input type="number" step="0.01" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $selectedDasarSeleksi === 'nilai' ? 'cursor-not-allowed text-slate-400 bg-slate-50/55' : '' }}" {{ $selectedDasarSeleksi === 'nilai' ? 'disabled' : '' }}>
                        </div>
                    </div>

                    {{-- Upload Piagam Prestasi --}}
                    <div class="mt-5 pt-5 border-t border-slate-100 hidden">
                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1 block mb-3">Upload Piagam / Foto Sertifikat <span class="text-slate-400 font-bold lowercase">(opsional)</span></label>
                        @if(isset($academicForm->achievements_data[$index]['file_piagam']) && $academicForm->achievements_data[$index]['file_piagam'])
                            <div class="p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                                <div class="flex items-center gap-2 overflow-hidden">
                                    @if(in_array(strtolower($academicForm->achievements_data[$index]['file_piagam']->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                        <div class="w-10 h-10 rounded border border-emerald-100 bg-white overflow-hidden flex-shrink-0">
                                            <img src="{{ $academicForm->achievements_data[$index]['file_piagam']->temporaryUrl() }}" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded border border-emerald-100 bg-white flex items-center justify-center text-emerald-600 flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </div>
                                    @endif
                                    <span class="text-xs font-bold text-slate-700 truncate max-w-[200px]" title="{{ $academicForm->achievements_data[$index]['file_piagam']->getClientOriginalName() }}">
                                        {{ $academicForm->achievements_data[$index]['file_piagam']->getClientOriginalName() }}
                                    </span>
                                </div>
                                <button type="button" wire:click="removeFile('file_piagam', {{ $index }})" class="text-[10px] font-black text-rose-600 hover:text-rose-800 uppercase tracking-wider px-3 py-1.5 bg-rose-50 hover:bg-rose-100 rounded-lg transition-colors">Hapus</button>
                            </div>
                        @else
                            <x-client-uploader model="academicForm.achievements_data.{{ $index }}.file_piagam" accept=".jpg,.jpeg,.png,.pdf" />
                        @endif
                        @error('academicForm.achievements_data.'.$index.'.file_piagam') <p class="mt-1 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            @empty
                <div class="py-10 border-2 border-dashed border-slate-200 rounded-2xl text-center">
                    <p class="text-xs font-bold text-slate-400">Belum ada data prestasi yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Upload Berkas Nilai (Rapor & TKA) - Wajib untuk semua jalur --}}
    <div class="mt-8 p-6 sm:p-8 bg-blue-50/40 border-2 border-blue-100 rounded-3xl animate-in fade-in duration-500 hidden">
        <h4 class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
            <span class="w-2.5 h-2.5 bg-blue-600 rounded-full"></span>
            Upload Berkas Nilai <span class="text-slate-400 font-bold lowercase tracking-normal">(opsional)</span>
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Rapor --}}
            <div class="p-6 bg-white/70 border-2 border-dashed border-blue-200 rounded-2xl">
                <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Upload SKHNR <span class="text-slate-400 font-bold lowercase tracking-normal">(opsional)</span></p>
                @if(isset($berkas_rapor) && $berkas_rapor)
                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                        <div class="flex items-center gap-3 overflow-hidden">
                            @if(in_array(strtolower($berkas_rapor->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                <div class="w-12 h-12 rounded-lg overflow-hidden border border-emerald-100 bg-white flex-shrink-0">
                                    <img src="{{ $berkas_rapor->temporaryUrl() }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                            @endif
                            <div class="truncate">
                                <p class="text-xs font-black text-slate-800 truncate">{{ $berkas_rapor->getClientOriginalName() }}</p>
                                <p class="text-[9px] font-black text-emerald-600 uppercase tracking-wider">File Siap Disimpan</p>
                            </div>
                        </div>
                        <button type="button" wire:click="removeFile('berkas_rapor')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors flex-shrink-0">Hapus</button>
                    </div>
                @else
                    <x-client-uploader model="berkas_rapor" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-600 hover:file:text-white transition-all cursor-pointer" />
                @endif
                @error('berkas_rapor') <p class="mt-2 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                <p class="mt-3 text-[10px] font-bold text-slate-400 italic">* SKHNR = Surat Keterangan Nilai Raport</p>
            </div>

            {{-- TKA --}}
            <div class="p-6 bg-white/70 border-2 border-dashed border-blue-200 rounded-2xl">
                <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Upload SHTKA <span class="text-slate-400 font-bold lowercase tracking-normal">(opsional)</span></p>
                @if(isset($berkas_tka) && $berkas_tka)
                    <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                        <div class="flex items-center gap-3 overflow-hidden">
                            @if(in_array(strtolower($berkas_tka->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                <div class="w-12 h-12 rounded-lg overflow-hidden border border-emerald-100 bg-white flex-shrink-0">
                                    <img src="{{ $berkas_tka->temporaryUrl() }}" class="w-full h-full object-cover">
                                </div>
                            @else
                                <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                </div>
                            @endif
                            <div class="truncate">
                                <p class="text-xs font-black text-slate-800 truncate">{{ $berkas_tka->getClientOriginalName() }}</p>
                                <p class="text-[9px] font-black text-emerald-600 uppercase tracking-wider">File Siap Disimpan</p>
                            </div>
                        </div>
                        <button type="button" wire:click="removeFile('berkas_tka')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors flex-shrink-0">Hapus</button>
                    </div>
                @else
                    <x-client-uploader model="berkas_tka" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-600 hover:file:text-white transition-all cursor-pointer" />
                @endif
                @error('berkas_tka') <p class="mt-2 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                <p class="mt-3 text-[10px] font-bold text-slate-400 italic">* SHTKA = Sertifikat Hasil TKA</p>
            </div>
        </div>
        <p class="mt-4 text-[10px] font-bold text-slate-400 italic">* Format JPG, PNG, PDF.</p>
    </div>
</div>
