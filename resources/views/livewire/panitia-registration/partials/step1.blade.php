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
            <input type="text" wire:model="regForm.no_pendaftaran" 
                   class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all {{ $isAutoNumbering ? 'bg-slate-50 cursor-not-allowed opacity-70' : '' }}" 
                   placeholder="{{ $isAutoNumbering ? 'Otomatis (Sistem)' : 'Ketik Nomor...' }}"
                   {{ $isAutoNumbering ? 'readonly' : '' }}>
        </div>
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Tanggal Mendaftar</label>
            <select wire:model="regForm.tanggal_mendaftar" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('regForm.tanggal_mendaftar') border-red-500 bg-red-50 @enderror">
                @foreach($registrationDates as $val => $label)
                    <option value="{{ $val }}">{{ $label }}</option>
                @endforeach
            </select>
            @error('regForm.tanggal_mendaftar') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-2">
            <label class="text-sm font-extrabold text-slate-700 ml-1">Sekolah Asal (SD/MI)</label>
            @if($regForm->school_of_origin_id)
                <!-- Selected State -->
                <div class="w-full px-4 py-3 bg-blue-50 border-2 border-blue-200 rounded-xl flex items-center justify-between">
                    <div class="flex items-center gap-3 overflow-hidden">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div class="truncate">
                            <p class="text-sm font-black text-slate-800 truncate">{{ $regForm->searchOriginSchool }}</p>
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
                                wire:model.live.debounce.300ms="regForm.searchOriginSchool"
                                @focus="open = true"
                                placeholder="Ketik Nama Sekolah..."
                                class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('regForm.school_of_origin_id') border-red-500 bg-red-50 @enderror">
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
            @error('regForm.school_of_origin_id') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
        </div>
    </div>

    {{-- Baris 2: Jalur Pendaftaran & Konten Dinamis (Side-by-Side) --}}
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 mb-8">
        <div class="md:col-span-4 space-y-6">
            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Jalur Pendaftaran <span class="text-rose-500">*</span></label>
                <select wire:model.live="regForm.admission_path_id" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all @error('regForm.admission_path_id') border-red-500 bg-red-50 @enderror">
                    <option value="">Pilih Jalur</option>
                    @foreach($admissionPaths as $path)
                        <option value="{{ $path->id }}">{{ $path->nama }}</option>
                    @endforeach
                </select>
                @error('regForm.admission_path_id') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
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

                @if($schedule && ($schedule->tgl_ukur_jarak_1 || $schedule->tgl_ukur_jarak_2))
                <div class="mb-6 p-4 bg-white/60 rounded-xl border border-amber-200 flex items-start gap-4">
                    <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center text-amber-600 flex-shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-amber-600 uppercase tracking-[0.2em] mb-1">Informasi Jadwal Ukur Jarak</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1">
                            @if($schedule->tgl_ukur_jarak_1)
                                <span class="text-xs font-bold text-slate-700">Hari 1: <span class="text-amber-700">{{ $schedule->tgl_ukur_jarak_1->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span></span>
                            @endif
                            @if($schedule->tgl_ukur_jarak_2)
                                <span class="text-xs font-bold text-slate-700">Hari 2: <span class="text-amber-700">{{ $schedule->tgl_ukur_jarak_2->locale('id')->isoFormat('dddd, D MMMM YYYY') }}</span></span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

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
                                <input type="number" wire:model="periodicForm.jarak_sekolah_meter" class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all" placeholder="Contoh: 1500 (untuk 1.5 km)">
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center justify-between ml-1 mb-2">
                                    <label class="text-sm font-extrabold text-slate-700">Upload Bukti Jarak (Surat Domisili/KK)</label>
                                    <button type="button" wire:click="addBerkasJalur" class="text-[10px] font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded-lg hover:bg-amber-200 transition-colors">+ Tambah File</button>
                                </div>
                                <div class="space-y-3">
                                    @foreach($docForm->berkas_pendukung_jalur as $index => $file)
                                        <div class="flex items-center gap-2">
                                            <div class="flex-1">
                                                <input type="file" wire:model="docForm.berkas_pendukung_jalur.{{ $index }}" class="w-full px-4 py-2 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-100 file:text-amber-700">
                                                <div wire:loading wire:target="docForm.berkas_pendukung_jalur.{{ $index }}" class="text-xs text-amber-600 font-bold mt-1">Mengupload...</div>
                                            </div>
                                            @if(count($docForm->berkas_pendukung_jalur) > 1)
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
                            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                        </div>
                        <div class="p-5 bg-white border-2 border-slate-200 rounded-2xl space-y-2">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                        </div>
                        <div class="p-5 bg-white border-2 border-slate-200 rounded-2xl space-y-2">
                            <label class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                            <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                        </div>
                        <div class="p-5 bg-blue-600 border border-blue-500 rounded-2xl shadow-lg shadow-blue-100 space-y-2">
                            <label class="text-[10px] font-extrabold text-blue-100 uppercase tracking-widest block">Total Skor Akhir</label>
                            <div class="text-3xl font-black text-white">{{ number_format($academicForm->grade_data['skor_akhir'], 2) }}</div>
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
                        @foreach($academicForm->achievements_data as $index => $achievement)
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 relative group">
                            <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-3 right-3 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 pr-8">
                                <div class="space-y-1">
                                    <label class="text-xs font-extrabold text-slate-600 ml-1">Nama Lomba</label>
                                    <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-extrabold text-slate-600 ml-1">Tingkat</label>
                                    <select wire:model="academicForm.achievements_data.{{ $index }}.tingkat" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                        <option value="Sekolah">Sekolah</option><option value="Kecamatan">Kecamatan</option><option value="Kabupaten">Kabupaten/Kota</option><option value="Provinsi">Provinsi</option><option value="Nasional">Nasional</option><option value="Internasional">Internasional</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-1">
                                    <label class="text-xs font-extrabold text-slate-600 ml-1">Tahun</label>
                                    <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-extrabold text-slate-600 ml-1">Peringkat</label>
                                    <select wire:model="academicForm.achievements_data.{{ $index }}.peringkat" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold">
                                        <option value="Juara 1">Juara 1</option><option value="Juara 2">Juara 2</option><option value="Juara 3">Juara 3</option><option value="Harapan">Harapan</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-xs font-extrabold text-slate-600 ml-1">Skor</label>
                                    <input type="number" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor" class="w-full px-3 py-2 bg-white border-2 border-slate-200 rounded-xl text-sm font-bold text-blue-600">
                                </div>
                            </div>
                        </div>
                        @endforeach
                        @if(empty($academicForm->achievements_data))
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
                            @foreach($docForm->berkas_pendukung_jalur as $index => $file)
                                <div class="flex items-center gap-2">
                                    <div class="flex-1">
                                        <input type="file" wire:model="docForm.berkas_pendukung_jalur.{{ $index }}" class="w-full px-4 py-2 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 file:mr-4 file:py-1 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-100 file:text-indigo-700">
                                        <div wire:loading wire:target="docForm.berkas_pendukung_jalur.{{ $index }}" class="text-xs text-indigo-600 font-bold mt-1">Mengupload...</div>
                                    </div>
                                    @if(count($docForm->berkas_pendukung_jalur) > 1)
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
