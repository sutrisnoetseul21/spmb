<div x-data="{ showPreview: false, previewUrl: '', previewType: '' }" class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden">
    <!-- Stepper Navigation -->
    <div class="bg-slate-50 border-b border-slate-100 px-6 py-8 sm:px-10">
        <div class="flex items-center justify-between relative max-w-4xl mx-auto">
            <!-- Progress Line Background -->
            <div class="absolute top-5 left-0 w-full h-1 bg-slate-200 rounded-full -z-0"></div>
            <!-- Active Progress Line -->
            <div class="absolute top-5 left-0 h-1 bg-blue-600 rounded-full transition-all duration-500 -z-0" 
                 style="width: {{ (($currentStep - 1) / ($totalSteps - 1)) * 100 }}%"></div>

            @for($i = 1; $i <= $totalSteps; $i++)
                <div class="relative z-10 flex flex-col items-center group">
                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 transition-all duration-300 font-extrabold text-sm
                        {{ $currentStep == $i 
                            ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] border-blue-100 text-white shadow-lg shadow-blue-200 scale-110' 
                            : ($currentStep > $i 
                                ? 'bg-emerald-500 border-emerald-100 text-white' 
                                : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                        @if($currentStep > $i)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        @else
                            {{ $i }}
                        @endif
                    </div>
                    <span class="mt-3 text-[10px] sm:text-xs font-extrabold uppercase tracking-widest hidden sm:block
                        {{ $currentStep == $i ? 'text-blue-600' : ($currentStep > $i ? 'text-emerald-600' : 'text-slate-400') }}">
                        @if($i == 1) Jalur @elseif($i == 2) Data Diri @elseif($i == 3) Alamat @elseif($i == 4) Orang Tua @elseif($i == 5) Periodik @elseif($i == 6) Nilai @else Berkas @endif
                    </span>
                </div>
            @endfor
        </div>
    </div>

    <!-- Step Content Container -->
    <div class="p-6 sm:p-10 lg:p-12">
        <!-- Step 1: Pendaftaran -->
        @if($currentStep == 1)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Informasi Pendaftaran</h3>
                    <p class="text-slate-500 font-medium mt-1">Lengkapi data dasar sekolah dan jalur pendaftaran.</p>
                </div>
                
                {{-- Hidden fields: Sekolah Tujuan, Tahun Pelajaran --}}
                <input type="hidden" wire:model="school_name">
                <input type="hidden" wire:model="academic_year_name">

                {{-- Baris 1: No Pendaftaran, Tanggal Mendaftar, Sekolah Asal (3 Kolom) --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="space-y-2">
                        <label class="text-sm font-extrabold text-slate-700 ml-1">No. Pendaftaran</label>
                        <input type="text" wire:model="no_pendaftaran" 
                               class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $isAutoNumbering ? 'bg-slate-50 cursor-not-allowed opacity-70' : '' }}" 
                               placeholder="{{ $isAutoNumbering ? 'Otomatis (Sistem)' : 'Ketik Nomor...' }}"
                               {{ $isAutoNumbering ? 'readonly' : '' }}>
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Mendaftar</label>
                        <select wire:model="tanggal_mendaftar" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('tanggal_mendaftar') border-red-500 bg-red-50 @enderror">
                            @foreach($registrationDates as $val => $label)
                                <option value="{{ $val }}">{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('tanggal_mendaftar') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-sm font-extrabold text-slate-700 ml-1">Sekolah Asal (SD/MI)</label>
                        @if($school_of_origin_id)
                            <!-- Selected State -->
                            <div class="w-full px-4 py-3 bg-blue-50 border-2 border-blue-200 rounded-xl flex items-center justify-between">
                                <div class="flex items-center gap-3 overflow-hidden">
                                    <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div class="truncate">
                                        <p class="text-sm font-black text-slate-800 truncate">{{ $searchOriginSchool }}</p>
                                        <p class="text-[9px] font-bold text-blue-600 uppercase tracking-widest">Sekolah Terpilih</p>
                                    </div>
                                </div>
                                <button type="button" wire:click="clearSchool" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-100 rounded-lg transition-colors flex-shrink-0" title="Ganti Sekolah">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @else
                            <!-- Search State -->
                            <div class="flex items-center gap-2">
                                <div class="flex-1 relative" x-data="{ open: false }" @click.away="open = false">
                                    <div class="relative">
                                        <input type="text" 
                                            wire:model.live.debounce.300ms="searchOriginSchool"
                                            @focus="open = true"
                                            placeholder="Ketik Nama Sekolah..."
                                            class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('school_of_origin_id') border-red-500 bg-red-50 @enderror">
                                    </div>
                                    <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-2xl max-h-64 overflow-y-auto">
                                        @forelse($schoolsOfOrigin as $school)
                                            <button type="button" wire:click="selectSchool({{ $school->id }}, '{{ addslashes($school->nama) }}')" @click="open = false" class="w-full text-left px-5 py-4 hover:bg-blue-50 transition-colors border-b border-slate-50 last:border-0 group">
                                                <div class="font-black text-slate-700 text-xs group-hover:text-blue-700">{{ $school->nama }}</div>
                                                <div class="text-[9px] font-bold text-slate-400 mt-0.5">NPSN: {{ $school->npsn ?? '-' }}</div>
                                            </button>
                                        @empty
                                            <div class="p-8 text-center text-xs font-bold text-slate-400">Sekolah tidak ditemukan</div>
                                        @endforelse
                                    </div>
                                </div>
                                <button type="button" wire:click="$set('showQuickSchoolModal', true)" class="p-3.5 bg-slate-100 text-slate-600 border-2 border-slate-300 rounded-xl hover:bg-blue-600 hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                        @endif
                        @error('school_of_origin_id') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Baris 2: Jalur Pendaftaran & Konten Dinamis (Side-by-Side) --}}
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-8">
                    <div class="md:col-span-4 space-y-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Jalur Pendaftaran <span class="text-rose-500">*</span></label>
                            <select wire:model.live="admission_path_id" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('admission_path_id') border-red-500 bg-red-50 @enderror">
                                <option value="">Pilih Jalur</option>
                                @foreach($admissionPaths as $path)
                                    <option value="{{ $path->id }}">{{ $path->nama }}</option>
                                @endforeach
                            </select>
                            @error('admission_path_id') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Right Column: Dynamic Content -->
                    <div class="md:col-span-8">
                        {{-- === KONTEN DINAMIS BERDASARKAN JALUR === --}}
                        @if($selectedDasarSeleksi === 'jarak')
                        <div class="p-6 bg-amber-50/50 rounded-2xl border border-amber-200 animate-in fade-in duration-300 h-full">
                            <h4 class="text-sm font-extrabold text-amber-700 uppercase tracking-widest mb-6 flex items-center gap-2">
                                <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                                Data Jarak (Patokan Seleksi Zonasi)
                            </h4>

                            @if($has_measured_distance === null)
                                <div class="space-y-4">
                                    <p class="text-sm font-bold text-slate-700">Apakah peserta sudah melakukan ukur jarak sebelumnya?</p>
                                    <div class="flex items-center gap-3">
                                        <button type="button" wire:click="$set('has_measured_distance', true)" class="px-5 py-2.5 bg-white border-2 border-amber-200 text-amber-700 hover:bg-amber-100 hover:border-amber-300 rounded-xl font-extrabold text-sm transition-all shadow-sm">
                                            Ya, Sudah
                                        </button>
                                        <button type="button" wire:click="$set('has_measured_distance', false)" class="px-5 py-2.5 bg-white border-2 border-slate-200 text-slate-600 hover:bg-slate-50 hover:border-slate-300 rounded-xl font-extrabold text-sm transition-all shadow-sm">
                                            Belum (Isi Manual)
                                        </button>
                                    </div>
                                </div>
                            @elseif($has_measured_distance === true)
                                <div class="space-y-6">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Pencarian Data Ukur Jarak</p>
                                        <button type="button" wire:click="$set('has_measured_distance', null)" class="text-xs font-bold text-amber-600 hover:text-amber-800 underline">Ganti Pilihan</button>
                                    </div>

                                    @if($ukur_jarak_student_id)
                                        <div class="p-4 bg-white border-2 border-emerald-200 rounded-xl relative">
                                            <div class="absolute top-4 right-4 flex items-center gap-2">
                                                <span class="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase rounded-lg">Terpilih</span>
                                                <button type="button" wire:click="clearUkurJarakSelection" class="p-1 text-slate-400 hover:text-rose-500 transition-colors" title="Batal Pilih">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                </button>
                                            </div>
                                            <h5 class="font-black text-slate-900">{{ $ukur_jarak_student->nama_lengkap }}</h5>
                                            <div class="flex items-center gap-4 mt-2 text-sm text-slate-600 font-medium">
                                                <span>NIK: <strong class="text-slate-800">{{ $ukur_jarak_student->nik }}</strong></span>
                                                <span>NISN: <strong class="text-slate-800">{{ $ukur_jarak_student->nisn ?? '-' }}</strong></span>
                                            </div>
                                            <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-4">
                                                <div>
                                                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Sekolah Asal</p>
                                                    <p class="text-sm font-bold text-slate-800">{{ $ukur_jarak_student->schoolOfOrigin?->nama ?? '-' }}</p>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Jarak ke Sekolah</p>
                                                    <p class="text-sm font-black text-amber-600">{{ number_format($ukur_jarak_student->jarak_sekolah_meter, 0, ',', '.') }} <span class="text-xs uppercase">m</span></p>
                                                </div>
                                            </div>
                                            @php
                                                $doc = $ukur_jarak_student->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                                            @endphp
                                            @if($doc)
                                            <div class="mt-4 p-3 bg-slate-50 border border-slate-100 rounded-lg flex items-center justify-between">
                                                <div class="flex items-center gap-2">
                                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    <span class="text-xs font-bold text-slate-700">Bukti Jarak Terlampir</span>
                                                </div>
                                                <a href="{{ Storage::url($doc->file_path) }}" 
                                                   @click.prevent="previewUrl = '{{ Storage::url($doc->file_path) }}'; previewType = '{{ str_ends_with(strtolower($doc->file_path), '.pdf') ? 'pdf' : 'image' }}'; showPreview = true"
                                                   class="text-xs font-extrabold text-blue-600 hover:text-blue-800 underline">Lihat</a>
                                            </div>
                                            @endif
                                        </div>
                                    @else
                                        <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                            <input type="text" 
                                                wire:model.live.debounce.300ms="search_ukur_jarak"
                                                @focus="open = true"
                                                placeholder="Ketik Nama, NIK, atau NISN..."
                                                class="w-full px-4 py-3 bg-white border-2 border-amber-200 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all">
                                            
                                            <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-xl max-h-64 overflow-y-auto">
                                                @forelse($this->ukurJarakStudents as $ujStudent)
                                                    <button type="button" wire:click="selectUkurJarakStudent({{ $ujStudent->id }})" @click="open = false" class="w-full text-left px-4 py-3 hover:bg-amber-50 transition-colors border-b border-slate-50 last:border-0 group">
                                                        <div class="font-bold text-slate-800 text-sm group-hover:text-amber-700">{{ $ujStudent->nama_lengkap }}</div>
                                                        <div class="text-[10px] font-bold text-slate-500 mt-0.5">NIK: {{ $ujStudent->nik }} | NISN: {{ $ujStudent->nisn ?? '-' }}</div>
                                                    </button>
                                                @empty
                                                    @if(strlen($search_ukur_jarak) > 0)
                                                        <div class="p-4 text-center text-xs font-bold text-slate-400">Data Ukur Jarak tidak ditemukan.</div>
                                                    @endif
                                                @endforelse
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="space-y-6">
                                    <div class="flex items-center justify-between">
                                        <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Input Jarak Manual</p>
                                        <button type="button" wire:click="$set('has_measured_distance', null)" class="text-xs font-bold text-amber-600 hover:text-amber-800 underline">Ganti Pilihan</button>
                                    </div>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                        <div class="space-y-2">
                                            <label class="text-sm font-extrabold text-slate-700 ml-1">Jarak ke Sekolah (meter) <span class="text-rose-500">*</span></label>
                                            <input type="number" wire:model="jarak_sekolah_meter" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all" placeholder="Contoh: 1500 (untuk 1.5 km)">
                                        </div>
                                        <div class="space-y-2">
                                            <div class="flex items-center justify-between ml-1 mb-2">
                                                <label class="text-sm font-extrabold text-slate-700">Upload Bukti Jarak (Surat Domisili/KK)</label>
                                                <button type="button" wire:click="addBerkasJalur" class="text-[10px] font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded-lg hover:bg-amber-200 transition-colors">+ Tambah File</button>
                                            </div>
                                            <div class="space-y-3">
                                                @foreach($berkas_pendukung_jalur as $index => $file)
                                                    <div class="flex items-center gap-2">
                                                        <div class="flex-1">
                                                            <input type="file" wire:model="berkas_pendukung_jalur.{{ $index }}" class="w-full px-4 py-2 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-700">
                                                            <div wire:loading wire:target="berkas_pendukung_jalur.{{ $index }}" class="text-xs text-amber-600 font-bold mt-1">Mengupload...</div>
                                                        </div>
                                                        @if(count($berkas_pendukung_jalur) > 1)
                                                            <button type="button" wire:click="removeBerkasJalur({{ $index }})" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-colors bg-white border-2 border-slate-300 rounded-xl" title="Hapus File">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                                            </button>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        @elseif($selectedDasarSeleksi === 'nilai')
                        <div class="space-y-6 animate-in fade-in duration-300">
                            <div class="p-6 bg-indigo-50/50 rounded-2xl border border-indigo-200">
                                <h4 class="text-sm font-extrabold text-indigo-700 uppercase tracking-widest mb-6 flex items-center gap-2">
                                    <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
                                    Data Nilai (Patokan Seleksi Prestasi)
                                </h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                                    <div class="p-5 bg-white border-2 border-slate-200 rounded-2xl space-y-2">
                                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                                        <input type="number" step="0.01" wire:model.blur="grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                                    </div>
                                    <div class="p-5 bg-white border-2 border-slate-200 rounded-2xl space-y-2">
                                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                                        <input type="number" step="0.01" wire:model.blur="grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                                    </div>
                                    <div class="p-5 bg-white border-2 border-slate-200 rounded-2xl space-y-2">
                                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                                        <input type="number" step="0.01" wire:model.blur="grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                                    </div>
                                    <div class="p-5 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-2">
                                        <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
                                        <div class="text-3xl font-black text-white">{{ number_format($grade_data['skor_akhir'], 2) }}</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Prestasi Repeater --}}
                            <div class="bg-slate-50 rounded-2xl border-2 border-slate-200 p-6">
                                <div class="flex items-center justify-between mb-6">
                                    <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Data Prestasi</h4>
                                    <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                        TAMBAH PRESTASI
                                    </button>
                                </div>
                                <div class="space-y-4">
                                    @foreach($achievements_data as $index => $achievement)
                                    <div class="bg-white p-5 rounded-2xl border border-slate-200 relative group">
                                        <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-3 right-3 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 pr-8">
                                            <div class="space-y-1">
                                                <label class="text-xs font-extrabold text-slate-600 ml-1">Nama Lomba</label>
                                                <input type="text" wire:model="achievements_data.{{ $index }}.nama_lomba" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-extrabold text-slate-600 ml-1">Tingkat</label>
                                                <select wire:model="achievements_data.{{ $index }}.tingkat" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                                    <option value="Sekolah">Sekolah</option><option value="Kecamatan">Kecamatan</option><option value="Kabupaten">Kabupaten/Kota</option><option value="Provinsi">Provinsi</option><option value="Nasional">Nasional</option><option value="Internasional">Internasional</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                            <div class="space-y-1">
                                                <label class="text-xs font-extrabold text-slate-600 ml-1">Tahun</label>
                                                <input type="number" wire:model="achievements_data.{{ $index }}.tahun" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-extrabold text-slate-600 ml-1">Peringkat</label>
                                                <select wire:model="achievements_data.{{ $index }}.peringkat" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                                    <option value="Juara 1">Juara 1</option><option value="Juara 2">Juara 2</option><option value="Juara 3">Juara 3</option><option value="Harapan">Harapan</option>
                                                </select>
                                            </div>
                                            <div class="space-y-1">
                                                <label class="text-xs font-extrabold text-slate-600 ml-1">Skor</label>
                                                <input type="number" wire:model.blur="achievements_data.{{ $index }}.skor" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold text-blue-600">
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @if(empty($achievements_data))
                                    <div class="p-8 border-2 border-dashed border-slate-200 rounded-2xl text-center">
                                        <p class="text-sm font-bold text-slate-400">Belum ada prestasi. Klik tombol Tambah di atas.</p>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Upload Berkas Pendukung Nilai --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between ml-1 mb-2">
                                        <label class="text-sm font-extrabold text-slate-700">Upload Bukti Nilai (Scan Raport/Piagam)</label>
                                        <button type="button" wire:click="addBerkasJalur" class="text-[10px] font-bold text-indigo-600 bg-indigo-100 px-2 py-1 rounded-lg hover:bg-indigo-200 transition-colors">+ Tambah File</button>
                                    </div>
                                    <div class="space-y-3">
                                        @foreach($berkas_pendukung_jalur as $index => $file)
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1">
                                                    <input type="file" wire:model="berkas_pendukung_jalur.{{ $index }}" class="w-full px-4 py-2 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-100 file:text-indigo-700">
                                                    <div wire:loading wire:target="berkas_pendukung_jalur.{{ $index }}" class="text-xs text-indigo-600 font-bold mt-1">Mengupload...</div>
                                                </div>
                                                @if(count($berkas_pendukung_jalur) > 1)
                                                    <button type="button" wire:click="removeBerkasJalur({{ $index }})" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-colors bg-white border-2 border-slate-300 rounded-xl" title="Hapus File">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        @else
                            <!-- Placeholder when no path selected -->
                            <div class="h-full border-2 border-dashed border-slate-200 rounded-3xl flex items-center justify-center p-12 text-center">
                                <div>
                                    <div class="w-16 h-16 bg-slate-50 text-slate-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                    </div>
                                    <p class="text-slate-400 font-bold">Pilih Jalur Pendaftaran untuk melanjutkan pengisian data seleksi.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 2: Data Diri -->
        @if($currentStep == 2)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Identitas Peserta</h3>
                    <p class="text-slate-500 font-medium mt-1">Data harus sesuai dengan akta kelahiran atau ijazah asli.</p>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lengkap (Sesuai Ijazah)</label>
                        <input type="text" wire:model="nama_lengkap" class="w-full px-4 py-4 bg-white border-2 border-slate-300 rounded-xl font-extrabold text-lg text-slate-900 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nama_lengkap') border-red-500 bg-red-50 @enderror" placeholder="Contoh: AHMAD SUBAGJO">
                        @error('nama_lengkap') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">NISN <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="nisn" maxlength="10" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nisn') border-red-500 bg-red-50 @enderror" placeholder="10 Digit NISN">
                            @error('nisn') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">NIK <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="nik" maxlength="16" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('nik') border-red-500 bg-red-50 @enderror" placeholder="16 Digit NIK">
                            @error('nik') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">Nomor KK</label>
                            <input type="text" wire:model="no_kk" maxlength="16" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="16 Digit No. KK">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Jenis Kelamin <span class="text-rose-500">*</span></label>
                            <select wire:model="jenis_kelamin" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                            @error('jenis_kelamin') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Agama <span class="text-rose-500">*</span></label>
                            <select wire:model="agama" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Budha">Budha</option>
                                <option value="Khonghucu">Khonghucu</option>
                            </select>
                            @error('agama') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">No. Akta Lahir</label>
                            <input type="text" wire:model="no_reg_akta" maxlength="50" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="No. Registrasi Akta">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tempat Lahir <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="tempat_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('tempat_lahir') border-red-500 bg-red-50 @enderror">
                            @error('tempat_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Lahir <span class="text-rose-500">*</span></label>
                            <input type="date" wire:model="tanggal_lahir" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('tanggal_lahir') border-red-500 bg-red-50 @enderror">
                            @error('tanggal_lahir') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Jml Saudara Kandung</label>
                            <input type="number" wire:model="jumlah_saudara_kandung" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Anak Ke- <span class="text-rose-500">*</span></label>
                            <input type="number" wire:model="anak_ke" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('anak_ke') border-red-500 bg-red-50 @enderror">
                            @error('anak_ke') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">No. HP / WhatsApp <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="no_hp" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('no_hp') border-red-500 bg-red-50 @enderror" placeholder="08xxxxxxxx">
                            @error('no_hp') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Email Siswa</label>
                            <input type="email" wire:model="email" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('email') border-red-500 bg-red-50 @enderror" placeholder="Untuk Login Siswa">
                            @error('email') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 3: Alamat & Kontak -->
        @if($currentStep == 3)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Alamat & Kontak</h3>
                    <p class="text-slate-500 font-medium mt-1">Pastikan alamat sesuai dengan kartu keluarga terbaru.</p>
                </div>

                <div class="space-y-6">
                    <div class="space-y-2">
                        <label class="text-sm font-extrabold text-slate-700 ml-1">Alamat Lengkap</label>
                        <textarea wire:model="alamat_jalan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('alamat_jalan') border-red-500 bg-red-50 @enderror" rows="3" placeholder="Jl. Raya No. 123..."></textarea>
                        @error('alamat_jalan') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Dusun</label>
                            <input type="text" wire:model="dusun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">RT</label>
                            <input type="number" wire:model="rt" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">RW</label>
                            <input type="number" wire:model="rw" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Desa/Kelurahan</label>
                            <input type="text" wire:model="desa_kelurahan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">Kecamatan</label>
                            <input type="text" wire:model="kecamatan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1 text-red-100">Kabupaten/Kota</label>
                            <input type="text" wire:model="kabupaten_kota" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Kode POS</label>
                            <input type="text" wire:model="kodepos" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Kode Pos">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tempat Tinggal</label>
                            <select wire:model="tempat_tinggal" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="01) Bersama orang tua">01) Bersama orang tua</option>
                                <option value="02) Wali">02) Wali</option>
                                <option value="03) Kos">03) Kos</option>
                                <option value="04) Asrama">04) Asrama</option>
                                <option value="05) Panti Asuhan">05) Panti Asuhan</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Transportasi</label>
                            <select wire:model="mode_transportasi" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="Bersepeda">Bersepeda</option>
                                <option value="Kendaraan Bermotor">Kendaraan Bermotor</option>
                                <option value="Mobil">Mobil</option>
                                <option value="Transportasi Umum">Transportasi Umum</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 4: Orang Tua -->
        @if($currentStep == 4)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Orang Tua</h3>
                    <p class="text-slate-500 font-medium mt-1">Lengkapi data ayah, ibu, dan wali (jika ada).</p>
                </div>

                <div class="space-y-8">
                    <!-- Ayah -->
                    <div class="p-6 bg-blue-50/50 rounded-2xl border border-blue-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-20 h-20 text-blue-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <h4 class="text-sm font-extrabold text-blue-600 uppercase tracking-widest mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                            Ayah Kandung
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ayah <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="parent_data.nama_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.nama_ayah') border-red-500 @enderror">
                                @error('parent_data.nama_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ayah</label>
                                <input type="text" wire:model="parent_data.nik_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                                <input type="number" wire:model="parent_data.tahun_lahir_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                                <select wire:model="parent_data.pendidikan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ayah') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="S1">S1</option>
                                </select>
                                @error('parent_data.pendidikan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                                <select wire:model="parent_data.penghasilan_ayah" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ayah') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="<500k">< 500rb</option>
                                    <option value="500k-1m">500rb-1jt</option>
                                    <option value="1m-2m">1jt-2jt</option>
                                    <option value=">2m">> 2jt</option>
                                </select>
                                @error('parent_data.penghasilan_ayah') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Ibu -->
                    <div class="p-6 bg-pink-50/50 rounded-2xl border border-pink-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 p-4 opacity-10">
                            <svg class="w-20 h-20 text-pink-600" fill="currentColor" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                        </div>
                        <h4 class="text-sm font-extrabold text-pink-600 uppercase tracking-widest mb-6 flex items-center gap-2">
                            <span class="w-2 h-2 bg-pink-600 rounded-full"></span>
                            Ibu Kandung
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Ibu <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="parent_data.nama_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.nama_ibu') border-red-500 @enderror">
                                @error('parent_data.nama_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Ibu</label>
                                <input type="text" wire:model="parent_data.nik_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                                <input type="number" wire:model="parent_data.tahun_lahir_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan <span class="text-rose-500">*</span></label>
                                <select wire:model="parent_data.pendidikan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.pendidikan_ibu') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="S1">S1</option>
                                </select>
                                @error('parent_data.pendidikan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan <span class="text-rose-500">*</span></label>
                                <select wire:model="parent_data.penghasilan_ibu" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('parent_data.penghasilan_ibu') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="<500k">< 500rb</option>
                                    <option value="500k-1m">500rb-1jt</option>
                                    <option value="1m-2m">1jt-2jt</option>
                                    <option value=">2m">> 2jt</option>
                                </select>
                                @error('parent_data.penghasilan_ibu') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Wali -->
                    <div class="p-6 bg-slate-50 rounded-2xl border border-2 border-slate-300 border-dashed relative">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                            <h4 class="text-sm font-extrabold text-slate-500 uppercase tracking-widest flex items-center gap-2">
                                <span class="w-2 h-2 bg-slate-400 rounded-full"></span>
                                Data Wali (Opsional)
                            </h4>
                            <div class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-2 border-slate-300 shadow-sm">
                                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-tighter ml-2">Salin dari:</span>
                                <button type="button" wire:click="copyParentToWali('ayah')" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-extrabold hover:bg-blue-600 hover:text-white transition-all">AYAH</button>
                                <button type="button" wire:click="copyParentToWali('ibu')" class="px-3 py-1.5 bg-pink-50 text-pink-600 rounded-lg text-[10px] font-extrabold hover:bg-pink-600 hover:text-white transition-all">IBU</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Wali</label>
                                <input type="text" wire:model="parent_data.nama_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">NIK Wali</label>
                                <input type="text" wire:model="parent_data.nik_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Thn Lahir</label>
                                <input type="number" wire:model="parent_data.tahun_lahir_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Pendidikan</label>
                                <select wire:model="parent_data.pendidikan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                    <option value="">Pilih</option>
                                    <option value="SD">SD</option>
                                    <option value="SMP">SMP</option>
                                    <option value="SMA">SMA</option>
                                    <option value="S1">S1</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-extrabold text-slate-700 ml-1">Penghasilan</label>
                                <select wire:model="parent_data.penghasilan_wali" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                    <option value="">Pilih</option>
                                    <option value="<500k">< 500rb</option>
                                    <option value="500k-1m">500rb-1jt</option>
                                    <option value="1m-2m">1jt-2jt</option>
                                    <option value=">2m">> 2jt</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 5: Data Periodik -->
        @if($currentStep == 5)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Data Periodik</h3>
                    <p class="text-slate-500 font-medium mt-1">Lengkapi data kesehatan dan informasi jarak tempat tinggal siswa.</p>
                </div>

                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Tinggi Badan (cm)</label>
                            <input type="number" wire:model="tinggi_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 160">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Berat Badan (kg)</label>
                            <input type="number" wire:model="berat_badan" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 50">
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Lingkar Kepala (cm)</label>
                            <input type="number" wire:model="lingkar_kepala" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 55">
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($selectedDasarSeleksi !== 'jarak')
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Jarak ke Sekolah (meter)</label>
                            <input type="number" wire:model="jarak_sekolah_meter" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 1500 (untuk 1.5 km)">
                        </div>
                        @endif
                        <div class="space-y-2">
                            <label class="text-sm font-extrabold text-slate-700 ml-1">Waktu Tempuh (menit)</label>
                            <input type="number" wire:model="waktu_tempuh_menit" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: 15">
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Step 6: Nilai & Akademik (Hidden jika jalur nilai, sudah di Step 1) -->
        @if($currentStep == 6 && $selectedDasarSeleksi !== 'nilai')
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Nilai & Akademik</h3>
                    <p class="text-slate-500 font-medium mt-1">Input nilai rapor dan prestasi pendukung lainnya.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
                    <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                        <input type="number" step="0.01" wire:model.blur="grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                    </div>
                    <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                        <input type="number" step="0.01" wire:model.blur="grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                    </div>
                    <div class="p-6 bg-white border border-2 border-slate-300 rounded-2xl shadow-sm space-y-3">
                        <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                        <input type="number" step="0.01" wire:model.blur="grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                    </div>
                    <div class="p-6 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-3">
                        <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
                        <div class="text-3xl font-black text-white">{{ number_format($grade_data['skor_akhir'], 2) }}</div>
                    </div>
                </div>

                <div class="bg-slate-50 rounded-2xl border border-2 border-slate-300 p-6 sm:p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h4 class="text-lg font-extrabold text-slate-900 tracking-tight">Data Prestasi</h4>
                        <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-xl text-xs font-extrabold hover:bg-blue-600 hover:text-white transition-all shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            TAMBAH PRESTASI
                        </button>
                    </div>

                    <div class="space-y-4">
                        @foreach($achievements_data as $index => $achievement)
                            <div class="bg-white p-6 rounded-2xl border border-2 border-slate-300 shadow-sm relative group animate-in zoom-in-95 duration-300">
                                <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-4 right-4 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pr-8">
                                    <div class="space-y-2">
                                        <label class="text-sm font-extrabold text-slate-700 ml-1">Nama Lomba / Prestasi</label>
                                        <input type="text" wire:model="achievements_data.{{ $index }}.nama_lomba" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" placeholder="Contoh: Juara 1 Karate">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-extrabold text-slate-700 ml-1">Tingkat</label>
                                        <select wire:model="achievements_data.{{ $index }}.tingkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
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
                                        <input type="number" wire:model="achievements_data.{{ $index }}.tahun" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-extrabold text-slate-700 ml-1">Peringkat</label>
                                        <select wire:model="achievements_data.{{ $index }}.peringkat" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                            <option value="Juara 1">Juara 1</option>
                                            <option value="Juara 2">Juara 2</option>
                                            <option value="Juara 3">Juara 3</option>
                                            <option value="Harapan">Harapan</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-sm font-extrabold text-slate-700 ml-1">Skor Tambahan</label>
                                        <input type="number" wire:model.blur="achievements_data.{{ $index }}.skor" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-blue-600 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if(empty($achievements_data))
                            <div class="p-12 border-2 border-dashed border-2 border-slate-300 rounded-2xl text-center">
                                <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-400">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                </div>
                                <h5 class="text-slate-900 font-extrabold">Tidak ada data prestasi</h5>
                                <p class="text-slate-500 text-sm mt-1">Siswa tidak memiliki prestasi atau belum diinput.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- Step 6 fallback: jika jalur nilai, tampilkan pesan dan auto-skip --}}
        @if($currentStep == 6 && $selectedDasarSeleksi === 'nilai')
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500 text-center py-16">
                <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900 mb-2">Data Nilai Sudah Diisi di Langkah 1</h3>
                <p class="text-slate-500 font-medium mb-6">Karena Anda memilih jalur Prestasi/Nilai, data akademik sudah dimasukkan pada langkah Jalur Pendaftaran.</p>
                <p class="text-sm font-bold text-emerald-600">Silakan klik <strong>Selanjutnya</strong> untuk melanjutkan ke Unggah Berkas.</p>
            </div>
        @endif

        <!-- Step 7: Berkas -->
        @if($currentStep == 7)
            <div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
                <div class="mb-8 text-center sm:text-left">
                    <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Unggah Berkas & Bantuan</h3>
                    <p class="text-slate-500 font-medium mt-1">Unggah dokumen pendukung dan data bantuan sosial.</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Dokumen -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Berkas Dokumen</h4>
                                <button type="button" wire:click="addDocument" class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>

                            <div class="space-y-3">
                                @foreach($documents_data as $index => $doc)
                                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 flex flex-col sm:flex-row items-start sm:items-center gap-4 relative animate-in slide-in-from-right-4 duration-300">
                                        <div class="flex-1">
                                            <select wire:model="documents_data.{{ $index }}.jenis_dokumen" class="w-full border-none bg-transparent font-extrabold text-slate-800 text-sm focus:ring-0 p-0">
                                                <option value="KK">Kartu Keluarga</option>
                                                <option value="Akta">Akta Kelahiran</option>
                                                <option value="Ijazah">Ijazah / SKL</option>
                                                <option value="Rapor">Rapor</option>
                                                <option value="KIP">Kartu PIP/KIP</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                        </div>
                                        <div class="flex-[2] w-full">
                                            <input type="file" wire:model="documents_data.{{ $index }}.file_path" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-extrabold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                        </div>
                                        <button type="button" wire:click="removeDocument({{ $index }})" class="sm:static absolute top-2 right-2 text-rose-500 hover:bg-rose-50 p-1.5 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                @endforeach

                                @if(empty($documents_data))
                                    <div class="py-10 text-center border-2 border-dashed border-slate-100 rounded-xl text-slate-400 text-sm font-bold">Belum ada berkas</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Bantuan -->
                    <div class="space-y-6">
                        <div class="bg-slate-900 rounded-2xl p-6 text-white">
                            <h4 class="text-xs font-extrabold text-blue-400 uppercase tracking-widest mb-6">Status Bantuan</h4>
                            <div class="flex gap-2 p-1 bg-white/10 rounded-xl mb-6">
                                <button type="button" wire:click="toggleKip(true)" class="flex-1 py-2 rounded-lg text-xs font-black transition-all {{ $punya_kip ? 'bg-blue-600 text-white' : 'text-slate-400 hover:text-white' }}">PUNYA KIP</button>
                                <button type="button" wire:click="toggleKip(false)" class="flex-1 py-2 rounded-lg text-xs font-black transition-all {{ !$punya_kip ? 'bg-rose-600 text-white' : 'text-slate-400 hover:text-white' }}">TIDAK</button>
                            </div>

                            @if($punya_kip)
                                <div class="space-y-4 animate-in slide-in-from-top-4 duration-300">
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase">Nomor KIP</label>
                                        <input type="text" wire:model="nomor_kip" class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-slate-400 uppercase">Status</label>
                                        <select wire:model="penerima_kip" class="w-full bg-white/5 border-white/10 rounded-xl px-4 py-3 text-sm font-bold focus:ring-blue-500 focus:border-blue-500">
                                            <option value="1">Tetap Menerima</option>
                                            <option value="0">Menolak</option>
                                        </select>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="bg-white rounded-2xl border border-2 border-slate-300 p-6">
                            <div class="flex items-center justify-between mb-6">
                                <h4 class="text-sm font-extrabold text-slate-900 uppercase tracking-widest">Kartu Lain</h4>
                                <button type="button" wire:click="addWelfare" class="p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-900 hover:text-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                                </button>
                            </div>
                            <div class="space-y-3">
                                @foreach($welfares_data as $index => $welfare)
                                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 space-y-3 relative group">
                                        <button type="button" wire:click="removeWelfare({{ $index }})" class="absolute top-2 right-2 text-slate-300 hover:text-rose-500 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                        <select wire:model="welfares_data.{{ $index }}.jenis" class="w-full bg-transparent border-none p-0 text-sm font-extrabold text-slate-800 focus:ring-0">
                                            <option value="01) PKH">PKH</option>
                                            <option value="02) PIP">PIP/KIP</option>
                                        </select>
                                        <input type="text" wire:model="welfares_data.{{ $index }}.nomor_kartu" class="w-full bg-white border-2 border-slate-300 rounded-lg px-3 py-2 text-xs font-bold" placeholder="Nomor Kartu">
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if(session()->has('error'))
            <div class="mt-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-3 text-rose-700">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <p class="text-sm font-bold">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <!-- Wizard Actions Footer -->
    <div class="px-6 py-8 sm:px-10 lg:px-12 bg-slate-50 border-t border-slate-100 flex items-center justify-between gap-4">
        @if($currentStep > 1)
            <button wire:click="prevStep" class="group flex items-center gap-3 px-6 py-3.5 bg-white border border-2 border-slate-300 rounded-2xl font-extrabold text-slate-600 hover:border-blue-400 hover:text-blue-600 shadow-sm transition-all active:scale-95">
                <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                Sebelumnya
            </button>
        @else
            <div></div>
        @endif

        @if($currentStep < $totalSteps)
            <button wire:click="nextStep" class="group flex items-center gap-3 px-8 py-3.5 bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95">
                Selanjutnya
                <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        @else
            <button wire:click="save" wire:loading.attr="disabled" class="group flex items-center gap-3 px-10 py-3.5 bg-emerald-500 text-white rounded-2xl font-black hover:bg-emerald-600 shadow-xl shadow-emerald-200 transition-all active:scale-95 disabled:opacity-50">
                <span wire:loading.remove>SIMPAN PENDAFTARAN</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    MEMPROSES...
                </span>
            </button>
        @endif
    </div>

    <!-- Quick Add School Modal -->
    @if($showQuickSchoolModal)
        <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-sm font-black text-slate-900 tracking-tight uppercase">Tambahkan Sekolah jika tidak ada di Pilihan Sekolah</h3>
                    <button wire:click="$set('showQuickSchoolModal', false)" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="p-8 space-y-5">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Sekolah</label>
                        <input type="text" wire:model="new_school_nama" placeholder="Contoh: SD Negeri 1..." class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        @error('new_school_nama') <p class="text-[10px] font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NPSN (Opsional)</label>
                        <input type="number" wire:model="new_school_npsn" placeholder="Kosongkan jika tidak tahu" class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-300 focus:border-blue-500 rounded-2xl font-bold text-sm transition-all">
                        @error('new_school_npsn') <p class="text-[10px] font-bold text-red-500 ml-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="p-6 bg-slate-50 border-t border-slate-200 flex gap-3">
                    <button wire:click="$set('showQuickSchoolModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button wire:click="saveQuickSchool" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">Simpan & Pilih</button>
                </div>
            </div>
        </div>
    @endif

    <!-- Preview Modal -->
    <div x-show="showPreview" 
         class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col relative" @click.away="showPreview = false">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pratinjau Dokumen</h3>
                <button @click="showPreview = false" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-50 overflow-auto flex items-center justify-center p-4">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-lg shadow-lg">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full rounded-lg border-0 bg-white" frameborder="0"></iframe>
                </template>
            </div>
            <div class="p-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
                <a :href="previewUrl" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>
