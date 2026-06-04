<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-6 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Akademik & Prestasi</h3>
            <p class="text-slate-500 font-medium mt-1">Periksa dan edit data akademik peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
        <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent" @disabled(!$isEditing)>
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent" @disabled(!$isEditing)>
        </div>
        <div class="p-6 bg-white border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent" @disabled(!$isEditing)>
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
            @if($isEditing)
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
                
                <div class="relative bg-white rounded-2xl sm:rounded-3xl shadow-2xl w-full max-w-xl my-6 sm:my-8 text-left transform transition-all flex flex-col overflow-hidden text-slate-800">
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

        @php
            $mode_input_prestasi = \App\Models\AppSetting::where('key', 'mode_input_prestasi')->value('value') ?? 'otomatis';
        @endphp

        <div class="space-y-4" x-data="{ skorMap: @js($this->skor_prestasi), modeInput: '{{ $mode_input_prestasi }}' }">
            @foreach($academicForm->achievements_data as $index => $achievement)
                @php
                    $piagamDoc = $student->documents->first(fn($d) => $d->jenis_dokumen === ('Piagam Prestasi ' . ($index + 1)));
                @endphp
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-300 shadow-sm relative group animate-in zoom-in-95 duration-300"
                    x-data="{
                        tingkat: @entangle('academicForm.achievements_data.'.$index.'.tingkat'),
                        peringkat: @entangle('academicForm.achievements_data.'.$index.'.peringkat'),
                        jenis: 'Perorangan',
                        skor: @entangle('academicForm.achievements_data.'.$index.'.skor').live,
                        updateSkor() {
                            if (this.tingkat && this.peringkat && this.jenis) {
                                if (this.skorMap[this.tingkat] && this.skorMap[this.tingkat][this.peringkat]) {
                                    this.skor = this.skorMap[this.tingkat][this.peringkat][this.jenis] || 0;
                                } else {
                                    this.skor = 0;
                                }
                            }
                        }
                    }"
                    x-init="$watch('tingkat', value => updateSkor()); $watch('peringkat', value => updateSkor());"
                >
                    @if($isEditing)
                    <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-4 right-4 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pr-8">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lomba / Prestasi</label>
                            <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: Juara 1 Karate" @disabled(!$isEditing)>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tingkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.tingkat" x-model="tingkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                                <option value="">-- Pilih --</option>
                                <option value="Kecamatan">Kecamatan</option>
                                <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                                <option value="Provinsi">Provinsi</option>
                                <option value="Nasional">Nasional</option>
                                <option value="Internasional">Internasional</option>
                                <option value="Kepemimpinan Organisasi">Kepemimpinan Organisasi</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tahun</label>
                            <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Peringkat</label>
                            <select wire:model="academicForm.achievements_data.{{ $index }}.peringkat" x-model="peringkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" @disabled(!$isEditing)>
                                <option value="">-- Pilih --</option>
                                <option value="Juara 1">Juara 1</option>
                                <option value="Juara 2">Juara 2</option>
                                <option value="Juara 3">Juara 3</option>
                                <option value="Harapan">Harapan</option>
                                <option value="Ketua Pratama">Ketua Pratama / Pimpinan Regu Utama</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Skor Tambahan</label>
                            <input type="number" step="0.01" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor"
                                {{ $mode_input_prestasi === 'otomatis' ? 'readonly' : '' }}
                                class="w-full px-4 py-3 {{ $mode_input_prestasi === 'otomatis' ? 'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed font-black' : 'bg-white border-slate-300 text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-500' }} border-2 rounded-xl font-bold transition-all"
                                @disabled(!$isEditing)>
                        </div>
                    </div>

                    {{-- Piagam Prestasi (existing from DB) --}}
                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1 block mb-3">Piagam / Foto Sertifikat</label>
                        @if($piagamDoc)
                            @php
                                $pUrl  = \Illuminate\Support\Facades\Storage::url($piagamDoc->file_path);
                                $pExt  = strtolower(pathinfo($piagamDoc->file_path, PATHINFO_EXTENSION));
                                $pImg  = in_array($pExt, ['jpg','jpeg','png','webp']);
                                $pType = $pImg ? 'image' : 'pdf';
                            @endphp
                            <div class="flex items-center justify-between gap-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                                <div class="flex items-center gap-2 overflow-hidden flex-1 cursor-pointer"
                                     @click="showPreview=true; previewUrl='{{ $pUrl }}'; previewType='{{ $pType }}'">
                                    @if($pImg)
                                        <div class="w-10 h-10 rounded-lg overflow-hidden border border-emerald-100 bg-white flex-shrink-0">
                                            <img src="{{ $pUrl }}" class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center text-blue-500 flex-shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </div>
                                    @endif
                                    <div class="overflow-hidden">
                                        <p class="text-xs font-black text-slate-800 truncate max-w-[160px]">{{ basename($piagamDoc->file_path) }}</p>
                                        <span class="text-[9px] font-black text-emerald-600 uppercase">Tersimpan</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1 flex-shrink-0">
                                    <button type="button" @click="showPreview=true; previewUrl='{{ $pUrl }}'; previewType='{{ $pType }}'"
                                        class="p-1.5 bg-blue-50 hover:bg-blue-600 text-blue-500 hover:text-white rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                    @if($isEditing)
                                    <button type="button" wire:click="deleteStudentDoc({{ $piagamDoc->id }})"
                                        wire:confirm="Hapus piagam ini?"
                                        class="p-1.5 bg-rose-50 hover:bg-rose-600 text-rose-500 hover:text-white rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                    </button>
                                    {{-- Ganti piagam --}}
                                    <div x-data="{showRp:false}" class="relative">
                                        <button type="button" @click="showRp=!showRp"
                                            class="p-1.5 bg-amber-50 hover:bg-amber-500 text-amber-500 hover:text-white rounded-lg transition-all">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/></svg>
                                        </button>
                                        <div x-show="showRp" x-cloak @click.away="showRp=false"
                                            class="absolute right-0 top-full mt-2 w-56 bg-white border-2 border-amber-100 rounded-2xl shadow-xl p-3 z-50 space-y-2">
                                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Ganti piagam</p>
                                            <input type="file" wire:model="replaceFile" accept=".jpg,.jpeg,.png,.pdf"
                                                class="w-full text-[10px] text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[9px] file:font-black file:bg-amber-100 file:text-amber-700 hover:file:bg-amber-600 hover:file:text-white transition-all cursor-pointer">
                                            @if($replaceFile)
                                            <button type="button" wire:click="replaceStudentDoc({{ $piagamDoc->id }})" @click="showRp=false"
                                                class="w-full py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-lg text-[9px] font-black uppercase transition-all">
                                                Simpan Pengganti
                                            </button>
                                            @endif
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="py-3 text-center text-xs font-bold text-slate-400 border-2 border-dashed border-slate-200 rounded-xl">
                                Belum ada piagam yang diupload
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Berkas Rapor & TKA --}}
    @php
        $raporDoc = $student->documents->firstWhere('jenis_dokumen', 'Rapor');
        $tkaDoc   = $student->documents->firstWhere('jenis_dokumen', 'Hasil TKA');
    @endphp
    <div class="mt-8 p-6 sm:p-8 bg-blue-50/40 border-2 border-blue-100 rounded-3xl">
        <h4 class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
            <span class="w-2.5 h-2.5 bg-blue-600 rounded-full"></span>
            Berkas Nilai (Rapor & TKA)
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- Rapor --}}
            @php $docRecord = $raporDoc; $label = 'Scan Rapor'; @endphp
            @include('livewire.panitia-verification.partials._file_card')

            {{-- TKA --}}
            @php $docRecord = $tkaDoc; $label = 'Hasil TKA'; @endphp
            @include('livewire.panitia-verification.partials._file_card')
        </div>
    </div>
</div>
