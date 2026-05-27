<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8 flex items-start justify-between">
        <div>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Informasi Pendaftaran</h3>
            <p class="text-slate-500 font-medium mt-1">Jalur pendaftaran terkunci sesuai pilihan peserta.</p>
        </div>
        @if(!$isEditing)
            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-xl border border-slate-200">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Mode Lihat
            </span>
        @endif
    </div>

    <input type="hidden" wire:model="school_name">
    <input type="hidden" wire:model="academic_year_name">

    {{-- Row 1: No Pendaftaran, Tanggal, Sekolah Asal --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">No. Pendaftaran</label>
            <input type="text" wire:model="regForm.no_pendaftaran"
                   @disabled(!$isEditing)
                   class="w-full px-4 py-3 border-2 rounded-xl font-bold text-slate-700 transition-all {{ $isEditing ? 'bg-white border-slate-300 focus:ring-4 focus:ring-blue-100 focus:border-blue-500' : 'bg-slate-50 border-slate-200 cursor-not-allowed opacity-70' }}">
        </div>
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Mendaftar</label>
            @if($isEditing)
                <select wire:model="regForm.tanggal_mendaftar" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                    @foreach($registrationDates as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </select>
            @else
                <div class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-xl font-bold text-slate-700 opacity-70">
                    {{ $regForm->tanggal_mendaftar ? \Carbon\Carbon::parse($regForm->tanggal_mendaftar)->locale('id')->isoFormat('dddd, D MMMM YYYY') : '-' }}
                </div>
            @endif
        </div>
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Sekolah Asal (SD/MI)</label>
            @if($isEditing)
                @if($regForm->school_of_origin_id)
                    <div class="w-full px-4 py-3 bg-blue-50 border-2 border-blue-200 rounded-xl flex items-center justify-between">
                        <span class="text-sm font-black text-slate-800 truncate">{{ $regForm->searchOriginSchool }}</span>
                        <button type="button" wire:click="clearSchool" class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-100 rounded-lg transition-colors flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <div class="flex-1 relative" x-data="{ open: false, search: '', schools: @js($allSchoolsOfOrigin), get filtered() { if (this.search.length < 2) return []; const q = this.search.toLowerCase(); return this.schools.filter(s => s.nama.toLowerCase().includes(q)).slice(0, 30); } }" @click.away="open = false">
                            <input type="text" x-model="search" @focus="open = true" placeholder="Ketik Nama Sekolah..."
                                class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            <div x-show="open && search.length >= 2" x-cloak class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-2xl max-h-64 overflow-y-auto">
                                <template x-for="school in filtered" :key="school.id">
                                    <button type="button" @click="$wire.selectSchool(school.id, school.nama); open = false; search = ''" class="w-full text-left px-5 py-4 hover:bg-blue-50 transition-colors border-b border-slate-50 last:border-0 group">
                                        <div class="font-black text-slate-700 text-xs group-hover:text-blue-700" x-text="school.nama"></div>
                                    </button>
                                </template>
                                <div x-show="filtered.length === 0 && search.length >= 2" class="p-8 text-center text-xs font-bold text-slate-400">Sekolah tidak ditemukan</div>
                            </div>
                        </div>
                        <button type="button" wire:click="$set('showQuickSchoolModal', true)" class="p-3.5 bg-slate-100 text-slate-600 border-2 border-slate-300 rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                @endif
            @else
                <div class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 rounded-xl font-bold text-slate-700 opacity-70">
                    {{ $regForm->searchOriginSchool ?: '-' }}
                </div>
            @endif
        </div>
    </div>

    {{-- Row 2: Jalur (LOCKED) --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-8">
        <div class="md:col-span-4 space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Jalur Pendaftaran</label>
            {{-- Always locked for verification --}}
            <div class="w-full px-4 py-3 bg-indigo-50 border-2 border-indigo-200 rounded-xl flex items-center gap-3">
                <svg class="w-5 h-5 text-indigo-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                <div>
                    <p class="font-black text-indigo-800 text-sm">{{ $student->admissionPath?->nama ?? '-' }}</p>
                    <p class="text-[9px] font-bold text-indigo-500 uppercase tracking-widest">Jalur Terkunci</p>
                </div>
            </div>
            <input type="hidden" wire:model="regForm.admission_path_id">
        </div>

        <div class="md:col-span-8">
            @if($selectedDasarSeleksi === 'jarak' || $selectedDasarSeleksi === 'nilai')
            <div class="p-6 bg-amber-50/50 rounded-2xl border border-amber-200 h-full">
                <h4 class="text-sm font-extrabold text-amber-700 uppercase tracking-widest mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                    Data Pengukuran Jarak
                </h4>
                @if($distance_measurement_id && $selected_measurement)
                    <div class="p-4 bg-white border-2 border-emerald-200 rounded-xl">
                        <div class="flex items-center justify-between mb-2">
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase rounded-lg">Data Terhubung</span>
                        </div>
                        <h5 class="font-black text-slate-900">{{ $selected_measurement->nama_lengkap }}</h5>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-sm text-slate-600 font-medium">
                            <span>NIK: <strong class="text-slate-800">{{ $selected_measurement->nik ?? '-' }}</strong></span>
                            <span>Kode: <strong class="text-blue-600 uppercase">{{ $selected_measurement->registration_code }}</strong></span>
                        </div>
                        <div class="mt-3 pt-3 border-t border-slate-100">
                            <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Hasil Jarak</p>
                            <p class="text-xl font-black text-amber-600">{{ number_format($selected_measurement->jarak_meter, 0, ',', '.') }} <span class="text-xs uppercase">meter</span></p>
                        </div>
                    </div>
                @elseif($student->jarak_sekolah_meter)
                    <div class="p-4 bg-white border-2 border-slate-200 rounded-xl">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Jarak Manual</p>
                        <p class="text-xl font-black text-amber-600">{{ number_format($student->jarak_sekolah_meter, 0, ',', '.') }} <span class="text-xs uppercase">meter</span></p>
                    </div>
                @else
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-center">
                        <p class="text-sm font-bold text-slate-400">Data jarak belum tersedia.</p>
                    </div>
                @endif
            </div>
            @else
                <div class="h-full border-2 border-dashed border-slate-200 rounded-3xl flex items-center justify-center p-12 text-center">
                    <p class="text-slate-400 font-bold">Jalur ini tidak memerlukan pengukuran jarak.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Nilai section jika jalur nilai --}}
    @if($selectedDasarSeleksi === 'nilai')
    <div class="mt-8 animate-in slide-in-from-top-4 duration-500">
        <div class="p-8 bg-blue-50/50 border-2 border-blue-200 rounded-3xl">
            <h4 class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-blue-600 rounded-full"></span>
                DATA NILAI ( SKHNR DAN SHTKA )
            </h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" placeholder="0.00" @disabled(!$isEditing) class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ !$isEditing ? 'cursor-not-allowed' : '' }}">
                </div>
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" placeholder="0.00" @disabled(!$isEditing) class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ !$isEditing ? 'cursor-not-allowed' : '' }}">
                </div>
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" placeholder="0.00" @disabled(!$isEditing) class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent {{ !$isEditing ? 'cursor-not-allowed' : '' }}">
                </div>
                <div class="bg-blue-600 p-6 rounded-2xl shadow-xl shadow-blue-100 space-y-2 text-white">
                    <label class="text-[11px] font-black text-blue-100 uppercase tracking-widest block">Total Skor</label>
                    <div class="text-3xl font-black">{{ number_format($academicForm->grade_data['skor_akhir'] ?? 0, 2, '.', '') }}</div>
                </div>
            </div>
        </div>

    {{-- Data Prestasi --}}
    <div class="mt-8 p-6 sm:p-8 bg-blue-50/40 border-2 border-blue-100 rounded-3xl animate-in fade-in duration-500" x-data="{ showAchievementGuide: false }">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center gap-3">
                <h4 class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] flex items-center gap-2">
                    <span class="w-2.5 h-2.5 bg-blue-600 rounded-full"></span>
                    Data Prestasi / Sertifikat
                </h4>
                <button type="button" @click="showAchievementGuide = true" class="w-6 h-6 flex items-center justify-center bg-slate-200 text-slate-500 rounded-full hover:bg-blue-600 hover:text-white transition-all shadow-sm group" title="Panduan Penskoran Prestasi">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                </button>
            </div>
            @if($isEditing)
                <button type="button" wire:click="addAchievement"
                    class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-[10px] font-black uppercase tracking-wider transition-all shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    Tambah Prestasi
                </button>
            @else
                <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-lg text-[9px] font-black">
                    {{ count($academicForm->achievements_data) }} Prestasi
                </span>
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

        @if($isEditing)
            {{-- EDIT MODE: Full form --}}
            @php
                $mode_input_prestasi = \App\Models\AppSetting::where('key', 'mode_input_prestasi')->value('value') ?? 'otomatis';
            @endphp
            <div class="space-y-4" x-data="{ skorMap: @js($this->skor_prestasi), modeInput: '{{ $mode_input_prestasi }}' }">
                @forelse($academicForm->achievements_data as $index => $achievement)
                    @php
                        $piagamDoc = $student->documents->fresh()->first(fn($d) => $d->jenis_dokumen === ('Piagam Prestasi ' . ($index + 1)));
                    @endphp
                    <div class="bg-white p-5 rounded-2xl border-2 border-blue-100 shadow-sm relative group animate-in zoom-in-95 duration-300"
                        x-data="{
                            tingkat: @entangle('academicForm.achievements_data.'.$index.'.tingkat'),
                            peringkat: @entangle('academicForm.achievements_data.'.$index.'.peringkat'),
                            jenis: 'Perorangan',
                            skor: @entangle('academicForm.achievements_data.'.$index.'.skor').live,
                            updateSkor() {
                                if (this.modeInput === 'otomatis' && this.tingkat && this.peringkat && this.jenis) {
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
                        {{-- Hapus baris --}}
                        <button type="button" wire:click="removeAchievement({{ $index }})"
                            class="absolute top-3 right-3 p-1.5 text-slate-300 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4 pr-8">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Nama Lomba / Prestasi</label>
                                <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba"
                                    class="w-full px-3 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all"
                                    placeholder="Contoh: Juara 1 Olimpiade MTK">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Tingkat</label>
                                <select wire:model="academicForm.achievements_data.{{ $index }}.tingkat" x-model="tingkat"
                                    class="w-full px-3 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all">
                                    <option value="">-- Pilih --</option>
                                    <option value="Kecamatan">Kecamatan</option>
                                    <option value="Kabupaten">Kabupaten/Kota</option>
                                    <option value="Provinsi">Provinsi</option>
                                    <option value="Nasional">Nasional</option>
                                    <option value="Internasional">Internasional</option>
                                    <option value="Kepemimpinan Organisasi">Kepemimpinan Organisasi</option>
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Tahun</label>
                                <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun"
                                    class="w-full px-3 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all">
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Peringkat</label>
                                <select wire:model="academicForm.achievements_data.{{ $index }}.peringkat" x-model="peringkat"
                                    class="w-full px-3 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-sm font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-400 transition-all">
                                    <option value="">-- Pilih --</option>
                                    <option value="Juara 1">Juara 1</option>
                                    <option value="Juara 2">Juara 2</option>
                                    <option value="Juara 3">Juara 3</option>
                                    <option value="Harapan">Harapan</option>
                                    <option value="Ketua Pratama">Ketua Pratama / Pimpinan Regu Utama</option>
                                </select>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest">Skor</label>
                                <input type="number" step="0.01" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor"
                                    {{ $mode_input_prestasi === 'otomatis' ? 'readonly' : '' }}
                                    class="w-full px-3 py-2.5 {{ $mode_input_prestasi === 'otomatis' ? 'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed font-black' : 'bg-white border-slate-300 text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-400' }} border-2 rounded-xl font-bold transition-all">
                            </div>
                        </div>

                        {{-- Piagam existing / upload input --}}
                        <div class="mt-4 pt-4 border-t border-slate-100">
                            @if($piagamDoc)
                                @php $docRecord = $piagamDoc; $label = 'Lampiran Piagam'; @endphp
                                @include('livewire.panitia-verification.partials._file_card')
                            @else
                                {{-- Show file input if not uploaded yet --}}
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Upload Lampiran Piagam</p>
                                @if(isset($academicForm->achievements_data[$index]['file_piagam']) && $academicForm->achievements_data[$index]['file_piagam'])
                                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                                        <div class="flex items-center gap-3 overflow-hidden">
                                            @if(in_array(strtolower($academicForm->achievements_data[$index]['file_piagam']->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                                <div class="w-10 h-10 rounded-lg overflow-hidden border border-emerald-100 bg-white flex-shrink-0">
                                                    <img src="{{ $academicForm->achievements_data[$index]['file_piagam']->temporaryUrl() }}" class="w-full h-full object-cover">
                                                </div>
                                            @else
                                                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                </div>
                                            @endif
                                            <div class="truncate">
                                                <p class="text-xs font-black text-slate-800 truncate">{{ $academicForm->achievements_data[$index]['file_piagam']->getClientOriginalName() }}</p>
                                                <p class="text-[9px] font-black text-emerald-600 uppercase tracking-wider">Berkas Terunggah</p>
                                            </div>
                                        </div>
                                        <button type="button" wire:click="removeFile('file_piagam', {{ $index }})" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors flex-shrink-0">
                                            Hapus
                                        </button>
                                    </div>
                                @else
                                    <input type="file" wire:model="academicForm.achievements_data.{{ $index }}.file_piagam" 
                                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-600 hover:file:text-white transition-all cursor-pointer">
                                    <p class="text-[9px] text-slate-400 font-bold ml-1 mt-1.5 italic">* Format JPG/PNG/PDF max 20MB</p>
                                @endif
                                @error('academicForm.achievements_data.'.$index.'.file_piagam') <p class="mt-1 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                <div wire:loading wire:target="academicForm.achievements_data.{{ $index }}.file_piagam" class="mt-2 text-[10px] font-bold text-blue-500 flex items-center gap-1">
                                    <svg class="animate-spin w-3 h-3" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                    Mengunggah...
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center border-2 border-dashed border-blue-200 rounded-2xl text-blue-400 text-sm font-bold">
                        Belum ada data prestasi. Klik "Tambah Prestasi" untuk menambahkan.
                    </div>
                @endforelse
            </div>

        @else
            {{-- READ-ONLY MODE: Model prestasi seperti /pendaftaran/view/31 dengan grid horizontal + lampiran di bawahnya --}}
            @if(count($academicForm->achievements_data) > 0)
                <div class="space-y-4">
                    @foreach($student->achievements as $i => $ach)
                        @php
                            $piagamDoc = $student->documents->first(fn($d) => $d->jenis_dokumen === ('Piagam Prestasi ' . ($i + 1)));
                            $pUrl  = $piagamDoc ? \Illuminate\Support\Facades\Storage::url($piagamDoc->file_path) : null;
                            $pExt  = $piagamDoc ? strtolower(pathinfo($piagamDoc->file_path, PATHINFO_EXTENSION)) : null;
                            $pIsImg = in_array($pExt, ['jpg','jpeg','png','webp']);
                            $pType = $pIsImg ? 'image' : 'pdf';
                        @endphp
                        <div class="bg-white p-5 rounded-2xl border-2 border-blue-100 shadow-sm space-y-4">
                            {{-- Row Grid Fields --}}
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-4 space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Nama Lomba / Prestasi</label>
                                    <div class="w-full px-3 py-2 bg-slate-50 border-2 border-slate-200 rounded-xl text-sm font-bold text-slate-700 truncate" title="{{ $ach->nama_lomba }}">{{ $ach->nama_lomba }}</div>
                                </div>
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Tingkat</label>
                                    <div class="w-full px-3 py-2 bg-slate-50 border-2 border-slate-200 rounded-xl text-sm font-bold text-slate-700 truncate">{{ $ach->tingkat }}</div>
                                </div>
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Peringkat</label>
                                    <div class="w-full px-3 py-2 bg-slate-50 border-2 border-slate-200 rounded-xl text-sm font-bold text-slate-700 truncate">{{ $ach->peringkat }}</div>
                                </div>
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Tahun</label>
                                    <div class="w-full px-3 py-2 bg-slate-50 border-2 border-slate-200 rounded-xl text-sm font-bold text-slate-700 text-center">{{ $ach->tahun }}</div>
                                </div>
                                <div class="sm:col-span-2 space-y-1">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block">Skor</label>
                                    <div class="w-full px-3 py-2 bg-blue-50 border-2 border-blue-100 rounded-xl text-sm font-black text-blue-600 text-center">+{{ number_format($ach->skor, 1) }}</div>
                                </div>
                            </div>

                            {{-- Gambar lampiran di bawah --}}
                            @if($piagamDoc)
                                <div class="pt-3 border-t border-slate-100">
                                    @php $docRecord = $piagamDoc; $label = 'Lampiran Piagam'; @endphp
                                    @include('livewire.panitia-verification.partials._file_card')
                                </div>
                            @else
                                <div class="pt-3 border-t border-slate-100 text-slate-400">
                                    <span class="text-xs font-bold italic">Piagam belum diupload</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center border-2 border-dashed border-blue-200 rounded-2xl text-blue-300 text-sm font-bold">
                    Tidak ada data prestasi
                </div>
            @endif
        @endif
    </div>
    @endif

    {{-- Berkas Rapor & TKA (selalu tampil untuk semua jalur) --}}
    @if($selectedDasarSeleksi === 'nilai')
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
    @endif
</div>
