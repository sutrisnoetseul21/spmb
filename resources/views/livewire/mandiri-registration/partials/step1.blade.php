<div class="animate-in fade-in slide-in-from-bottom-4 duration-500">
    <div class="mb-8">
        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Pilih Jalur Pendaftaran</h3>
        <p class="text-slate-500 font-medium mt-1">Silakan pilih jalur yang sesuai dengan kualifikasi Anda.</p>
    </div>
    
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

            <div class="space-y-2">
                <label class="text-sm font-extrabold text-slate-700 ml-1">Sekolah Asal (SD/MI)</label>
                @if($distance_measurement_id && $regForm->school_of_origin_id)
                {{-- Mode Readonly: Data terisi otomatis dari Ukur Jarak --}}
                <div class="w-full px-4 py-3 bg-emerald-50 border-2 border-emerald-200 rounded-xl flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <div class="truncate">
                        <p class="text-sm font-black text-slate-800 truncate">{{ $regForm->searchOriginSchool }}</p>
                        <p class="text-[9px] font-bold text-emerald-600 uppercase tracking-widest">Terisi otomatis dari Data Ukur Jarak</p>
                    </div>
                </div>
            @elseif($regForm->school_of_origin_id)
                    <div class="w-full px-4 py-3 bg-blue-50 border-2 border-blue-200 rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-3 overflow-hidden">
                            <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <p class="text-sm font-black text-slate-800 truncate">{{ $regForm->searchOriginSchool }}</p>
                        </div>
                        <button type="button" wire:click="clearSchool" class="p-1 text-slate-400 hover:text-rose-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                @else
                    <!-- Search State: Alpine.js Client-Side Filter (Zero HTTP Requests) -->
                    <div class="relative" x-data="{
                        open: false,
                        search: '',
                        schools: @js($allSchoolsOfOrigin),
                        get filtered() {
                            if (this.search.length < 2) return [];
                            const q = this.search.toLowerCase();
                            return this.schools.filter(s => s.nama.toLowerCase().includes(q)).slice(0, 30);
                        }
                    }" @click.away="open = false">
                        <input type="text" 
                            x-model="search"
                            @focus="open = true"
                            placeholder="Ketik Nama Sekolah..."
                            class="w-full px-4 py-3 bg-white border-2 border-slate-300 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                        
                        <div x-show="open && search.length >= 2" x-cloak class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-xl max-h-64 overflow-y-auto">
                            <template x-for="school in filtered" :key="school.id">
                                <button type="button" @click="$wire.selectSchool(school.id, school.nama); open = false; search = ''" class="w-full text-left px-5 py-4 hover:bg-blue-50 transition-colors border-b border-slate-50 last:border-0 group">
                                    <div class="font-black text-slate-700 text-xs group-hover:text-blue-700" x-text="school.nama"></div>
                                    <div class="text-[9px] font-bold text-slate-400 mt-0.5" x-text="'NPSN: ' + (school.npsn || '-')"></div>
                                </button>
                            </template>
                            <div x-show="filtered.length === 0 && search.length >= 2" class="p-8 text-center space-y-3">
                                <div class="w-12 h-12 bg-slate-50 rounded-full flex items-center justify-center mx-auto text-slate-300">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                </div>
                                <p class="text-xs font-bold text-slate-500">Sekolah tidak ditemukan.</p>
                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-100">
                                    <p class="text-[10px] font-bold text-amber-700 leading-relaxed italic">
                                        Sekolah Anda belum terdaftar? Silakan hubungi **Panitia SPMB** untuk menambahkan data Sekolah Asal Anda ke dalam sistem.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div x-show="open && search.length < 2 && search.length > 0" x-cloak class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-xl">
                            <div class="p-8 text-center text-xs font-bold text-blue-500">
                                Ketik minimal 2 karakter untuk mencari...
                            </div>
                        </div>
                    </div>
                    @php
                        $noWa = get_setting('info_no_hp_pengaduan', '');
                        $noWaClean = $noWa ? preg_replace('/[^0-9]/', '', $noWa) : '';
                        $waLink = $noWaClean ? '<a href="https://wa.me/' . e($noWaClean) . '" target="_blank" rel="noopener noreferrer" class="text-emerald-600 underline underline-offset-2 hover:text-emerald-700 transition-colors not-italic font-black">' . e($noWa) . '</a>' : '';
                    @endphp
                    <p class="text-[10px] font-bold text-slate-400 mt-2 ml-1 leading-relaxed italic">
                        * Sekolah tidak ditemukan? Silakan hubungi <strong>Panitia SPMB</strong> untuk menambahkan data sekolah asal{!! $waLink ? ' atau hubungi ' . $waLink : '' !!}.
                    </p>
                @endif
                @error('regForm.school_of_origin_id') <p class="text-xs font-bold text-red-500 mt-1 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="md:col-span-8">
            @if($selectedDasarSeleksi === 'jarak' || $selectedDasarSeleksi === 'nilai')
            <div class="p-6 bg-amber-50/50 rounded-2xl border border-amber-200 animate-in fade-in duration-300 h-full">
                <h4 class="text-sm font-extrabold text-amber-700 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                    Integrasi Pengukuran Jarak
                </h4>

                @if($has_measured_distance === null)
                    <div class="space-y-4">
                        <p class="text-sm font-bold text-slate-700">Apakah Anda sudah memiliki <strong>Kode Registrasi</strong> pengukuran jarak dari panitia?</p>
                        <div class="flex items-center gap-3">
                            <button type="button" wire:click="$set('has_measured_distance', true)" class="px-5 py-2.5 bg-white border-2 border-amber-200 text-amber-700 hover:bg-amber-100 hover:border-amber-300 rounded-xl font-extrabold text-sm transition-all shadow-sm">
                                Ya, Sudah Ada
                            </button>
                            <button type="button" wire:click="$set('has_measured_distance', false)" class="px-5 py-2.5 bg-white border-2 border-slate-200 text-slate-600 hover:bg-slate-50 hover:border-slate-300 rounded-xl font-extrabold text-sm transition-all shadow-sm">
                                Belum Ada
                            </button>
                        </div>
                        @error('has_measured_distance') <p class="text-xs font-bold text-red-500 mt-2 bg-red-50 p-3 rounded-lg border border-red-100">{{ $message }}</p> @enderror
                    </div>
                @elseif($has_measured_distance === true)
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-bold text-slate-500 uppercase tracking-widest">Klaim Data Pengukuran</p>
                            <button type="button" wire:click="$set('has_measured_distance', null)" class="text-xs font-bold text-amber-600 hover:text-amber-800 underline">Ganti Pilihan</button>
                        </div>

                        @if($distance_measurement_id)
                            <div class="p-4 bg-white border-2 border-emerald-200 rounded-xl relative">
                                <div class="absolute top-4 right-4">
                                    <button type="button" wire:click="clearUkurJarakSelection" class="p-1 text-slate-400 hover:text-rose-500 transition-colors" title="Batal Pilih">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <h5 class="font-black text-slate-900">{{ $selected_measurement->nama_lengkap }}</h5>
                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-sm text-slate-600 font-medium">
                                    <span>Kode: <strong class="text-blue-600 uppercase">{{ $selected_measurement->registration_code }}</strong></span>
                                    <span>NISN: <strong class="text-slate-800">{{ $selected_measurement->nisn ?? '-' }}</strong></span>
                                </div>
                                <div class="mt-4 pt-4 border-t border-slate-100">
                                    <p class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mb-1">Hasil Jarak</p>
                                    <p class="text-xl font-black text-amber-600">{{ number_format($selected_measurement->jarak_meter, 0, ',', '.') }} <span class="text-xs uppercase">meter</span></p>
                                </div>
                            </div>
                        @else
                            <div class="relative" x-data="{ open: false }" @click.away="open = false">
                                <input type="text" 
                                    wire:model.live.debounce.500ms="search_ukur_jarak"
                                    @focus="open = true"
                                    placeholder="Masukkan 6 Digit Kode Registrasi (Contoh: AF23XB)..."
                                    maxlength="6"
                                    class="w-full px-4 py-3 bg-white border-2 border-amber-200 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all uppercase">
                                <p class="text-[10px] font-bold text-slate-400 mt-1">Maksimal 6 karakter</p>
                                
                                <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-slate-200 rounded-2xl shadow-xl max-h-64 overflow-y-auto">
                                    @forelse($this->ukurJarakStudents as $ujData)
                                        <button type="button" wire:click="selectUkurJarakStudent({{ $ujData->id }})" @click="open = false" class="w-full text-left px-4 py-3 hover:bg-amber-50 transition-colors border-b border-slate-50 last:border-0 group">
                                            <div class="flex items-center justify-between">
                                                <div class="font-bold text-slate-800 text-sm group-hover:text-amber-700">{{ $ujData->nama_lengkap }}</div>
                                                <div class="px-2 py-0.5 bg-slate-100 text-[9px] font-black rounded uppercase text-slate-500 tracking-tighter">{{ $ujData->registration_code }}</div>
                                            </div>
                                            <div class="text-[10px] font-bold text-slate-500 mt-0.5">Jarak: {{ number_format($ujData->jarak_meter, 0) }}m | Kode: {{ $ujData->registration_code }}</div>
                                        </button>
                                    @empty
                                        @if(strlen($search_ukur_jarak) >= 6)
                                            <div class="p-4 text-center text-xs font-bold text-slate-400">Kode tidak ditemukan atau sudah digunakan.</div>
                                        @else
                                            <div class="p-4 text-center text-xs font-bold text-slate-400">Ketik minimal 6 digit kode registrasi...</div>
                                        @endif
                                    @endforelse
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    @if($this->selectedDasarSeleksi === 'jarak')
                        <div class="p-6 bg-rose-50 rounded-2xl border-2 border-rose-100 animate-in shake duration-500">
                            <div class="flex items-center justify-between mb-4">
                                <p class="text-[10px] font-black text-rose-500 uppercase tracking-widest flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                    PERINGATAN PENTING
                                </p>
                                <button type="button" wire:click="$set('has_measured_distance', null)" class="text-xs font-bold text-rose-600 hover:text-rose-800 underline">Ganti Pilihan</button>
                            </div>
                            <div class="space-y-3">
                                <p class="text-xs font-black text-rose-800 leading-relaxed">
                                    Mohon maaf, pendaftaran jalur <span class="uppercase">{{ $this->selectedPathName }}</span> wajib menyertakan hasil pengukuran jarak resmi.
                                </p>
                                <div class="p-4 bg-white/60 rounded-xl border border-rose-200">
                                    <p class="text-[11px] font-bold text-slate-700 leading-relaxed">
                                        Silakan hubungi <strong>Panitia SPMB</strong> di sekolah tujuan untuk melakukan pengukuran jarak dan mendapatkan <strong>Kode Registrasi Jarak</strong> sebelum melanjutkan pendaftaran mandiri ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="p-5 bg-slate-50 rounded-2xl border-2 border-slate-200 animate-in fade-in duration-300">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    INFORMASI
                                </p>
                                <button type="button" wire:click="$set('has_measured_distance', null)" class="text-xs font-bold text-blue-600 hover:text-blue-800 underline">Ganti Pilihan</button>
                            </div>
                            <p class="text-xs font-bold text-slate-600 leading-relaxed">
                                Anda dapat melanjutkan pendaftaran jalur <span class="text-blue-600 uppercase">{{ $this->selectedPathName }}</span>. Data jarak bersifat opsional untuk jalur ini.
                            </p>
                        </div>
                    @endif
                @endif
            </div>
            @else
                <div class="h-full border-2 border-dashed border-slate-200 rounded-3xl flex items-center justify-center p-12 text-center text-slate-400 font-bold">
                    Pilih Jalur Pendaftaran untuk melanjutkan.
                </div>
            @endif
        </div>
    </div>

    {{-- Form Input Nilai (Khusus Jalur Prestasi) - Muncul setelah status jarak ditentukan --}}
    @if($this->selectedDasarSeleksi === 'nilai' && ($has_measured_distance === false || ($has_measured_distance === true && $distance_measurement_id)))
    <div class="mt-8 animate-in slide-in-from-top-4 duration-500">
        <div class="p-8 bg-blue-50/50 border-2 border-blue-200 rounded-3xl relative overflow-hidden">
            <h4 class="text-[11px] font-black text-blue-600 uppercase tracking-[0.2em] mb-6 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-blue-600 rounded-full"></span>
                DATA NILAI ( SKHNR DAN SHTKA )
            </h4>
            
            <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Rata-rata Rapor</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.rata_rata_rapor" placeholder="0.00" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                </div>
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Nilai TKA MTK</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_mtk" placeholder="0.00" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                </div>
                <div class="bg-white p-6 rounded-2xl border-2 border-slate-200 shadow-sm space-y-2">
                    <label class="text-[11px] font-black text-slate-400 uppercase tracking-widest block">Nilai TKA B.Indo</label>
                    <input type="number" step="0.01" wire:model.blur="academicForm.grade_data.nilai_tka_bindo" placeholder="0.00" class="w-full text-2xl font-black text-slate-900 border-none p-0 focus:ring-0 bg-transparent">
                </div>
                <div class="bg-blue-600 p-6 rounded-2xl shadow-xl shadow-blue-100 space-y-2 text-white">
                    <label class="text-[11px] font-black text-blue-100 uppercase tracking-widest block">Total Skor</label>
                    <div class="text-3xl font-black">{{ number_format($academicForm->grade_data['skor_akhir'] ?? 0, 2, '.', '') }}</div>
                </div>
            </div>
            <p class="mt-4 text-xs font-bold text-blue-500 italic">* Gunakan tanda <strong>titik (.)</strong> sebagai pemisah desimal (Contoh: 85.50)</p>

            {{-- Tambahan Data Prestasi (Mandiri) --}}
            <div class="mt-10 pt-8 border-t border-blue-200" x-data="{ showAchievementGuide: false }">
                <div class="flex items-center justify-between mb-8">
                    <h5 class="text-sm font-black text-slate-600 uppercase tracking-widest flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z"/></svg>
                        </div>
                        PRESTASI ( JIKA MEMILIKI )
                        <button type="button" @click="showAchievementGuide = true" class="inline-flex items-center justify-center w-6 h-6 bg-slate-100 text-slate-500 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition-all border border-slate-200 group" title="Lihat Panduan Skor">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                        </button>
                    </h5>
                    @if(count($academicForm->achievements_data) < 5)
                        <button type="button" wire:click="addAchievement" class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 text-white rounded-xl text-xs font-black hover:bg-blue-700 transition-all shadow-xl shadow-blue-100 active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            TAMBAH PRESTASI
                        </button>
                    @endif
                </div>

                {{-- Achievement Guide Modal (Mandiri Step 1) --}}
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
                </div></div>

                @php
                    $mode_input_prestasi = \App\Models\AppSetting::where('key', 'mode_input_prestasi')->value('value') ?? 'otomatis';
                @endphp

                @if(count($academicForm->achievements_data) > 0)
                    <div class="space-y-6" x-data="{ skorMap: @js($this->skor_prestasi), modeInput: '{{ $mode_input_prestasi }}' }">
                        @foreach($academicForm->achievements_data as $index => $achievement)
                            <div class="bg-white p-8 rounded-3xl border-2 border-slate-100 shadow-sm relative group animate-in zoom-in-95 duration-300"
                                x-data="{
                                    tingkat: @entangle('academicForm.achievements_data.'.$index.'.tingkat'),
                                    peringkat: @entangle('academicForm.achievements_data.'.$index.'.peringkat'),
                                    jenis: @entangle('academicForm.achievements_data.'.$index.'.jenis'),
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
                                x-init="$watch('tingkat', value => updateSkor()); $watch('peringkat', value => updateSkor()); $watch('jenis', value => updateSkor());"
                            >
                                <button type="button" wire:click="removeAchievement({{ $index }})" class="absolute top-6 right-6 p-2 text-slate-300 hover:text-rose-600 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 pr-10">
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Nama Prestasi/Lomba</label>
                                        <input type="text" wire:model="academicForm.achievements_data.{{ $index }}.nama_lomba" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold text-sm focus:border-blue-500 transition-all" placeholder="Contoh: Juara 1 Tahfidz Qur'an">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Tingkat Penyelenggaraan</label>
                                        <select wire:model.live="academicForm.achievements_data.{{ $index }}.tingkat" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold text-sm focus:border-blue-500 transition-all">
                                            <option value="">-- Pilih --</option>
                                            <option value="Kecamatan">Tingkat Kecamatan</option>
                                            <option value="Kabupaten/Kota">Tingkat Kabupaten/Kota</option>
                                            <option value="Provinsi">Tingkat Provinsi</option>
                                            <option value="Nasional">Tingkat Nasional</option>
                                            <option value="Internasional">Tingkat Internasional</option>
                                            <option value="Kepemimpinan Organisasi">Kepemimpinan Organisasi</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 pr-10">
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Jenis Prestasi</label>
                                        <select wire:model.live="academicForm.achievements_data.{{ $index }}.jenis" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold text-sm focus:border-blue-500 transition-all">
                                            <option value="">-- Pilih --</option>
                                            <option value="Perorangan">Perorangan</option>
                                            <option value="Beregu">Beregu</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Tahun Perolehan</label>
                                        <input type="number" wire:model="academicForm.achievements_data.{{ $index }}.tahun" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold text-sm focus:border-blue-500 transition-all">
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Peringkat/Juara</label>
                                        <select wire:model.live="academicForm.achievements_data.{{ $index }}.peringkat" class="w-full px-5 py-3 bg-slate-50 border-2 border-slate-100 rounded-2xl font-bold text-sm focus:border-blue-500 transition-all">
                                            <option value="">-- Pilih --</option>
                                            <option value="Juara 1">Juara 1</option>
                                            <option value="Juara 2">Juara 2</option>
                                            <option value="Juara 3">Juara 3</option>
                                            <option value="Ketua Pratama">Ketua Pratama / Pimpinan Regu Utama</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Skor Poin Tambahan</label>
                                        <input type="number" step="0.01" wire:model.blur="academicForm.achievements_data.{{ $index }}.skor" {{ $mode_input_prestasi === 'otomatis' ? 'readonly' : '' }} class="w-full px-5 py-3 {{ $mode_input_prestasi === 'otomatis' ? 'bg-slate-100 border-slate-200 text-slate-500 cursor-not-allowed' : 'bg-white border-slate-300 text-blue-700 focus:border-blue-500' }} border-2 rounded-2xl font-black text-sm transition-all">
                                    </div>
                                </div>
                                <div class="mt-8 pt-6 border-t border-slate-100">
                                    <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1 block mb-3">Upload Piagam Prestasi <span class="text-rose-500">*</span></label>
                                    @if(isset($academicForm->achievements_data[$index]['file_piagam']) && $academicForm->achievements_data[$index]['file_piagam'])
                                        <div class="p-3 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
                                            <div class="flex items-center gap-2 overflow-hidden">
                                                @if(in_array(strtolower($academicForm->achievements_data[$index]['file_piagam']->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                                                    <div class="w-8 h-8 rounded border border-emerald-100 bg-white overflow-hidden flex-shrink-0">
                                                        <img src="{{ $academicForm->achievements_data[$index]['file_piagam']->temporaryUrl() }}" class="w-full h-full object-cover">
                                                    </div>
                                                @else
                                                    <div class="w-8 h-8 rounded border border-emerald-100 bg-white flex items-center justify-center text-emerald-600 flex-shrink-0">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                    </div>
                                                @endif
                                                <span class="text-xs font-bold text-slate-700 truncate max-w-[200px]" title="{{ $academicForm->achievements_data[$index]['file_piagam']->getClientOriginalName() }}">
                                                    {{ $academicForm->achievements_data[$index]['file_piagam']->getClientOriginalName() }}
                                                </span>
                                            </div>
                                            <button type="button" wire:click="removeFile('file_piagam', {{ $index }})" class="text-[10px] font-black text-rose-600 hover:text-rose-800 uppercase tracking-wider">
                                                Hapus
                                            </button>
                                        </div>
                                    @else
                                        <x-client-uploader model="academicForm.achievements_data.{{ $index }}.file_piagam" maxSizeMb="7" accept=".jpg,.jpeg,.png,.pdf" />
                                        @error('academicForm.achievements_data.'.$index.'.file_piagam') <p class="mt-1 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="p-10 border-2 border-dashed border-blue-200 rounded-3xl text-center bg-white/30">
                        <p class="text-xs font-bold text-slate-400">Belum ada data prestasi yang ditambahkan.</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Rapor Upload -->
                <div class="p-6 bg-white/50 border-2 border-dashed border-blue-200 rounded-2xl">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Upload SKHNR <span class="text-rose-500">*</span></p>
                    @if(isset($berkas_rapor) && $berkas_rapor)
                        <div class="mt-2 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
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
                            <button type="button" wire:click="removeFile('berkas_rapor')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors flex-shrink-0">
                                Hapus
                            </button>
                        </div>
                    @else
                        <x-client-uploader model="berkas_rapor" maxSizeMb="7" accept=".jpg,.jpeg,.png,.pdf" />
                    @endif
                    @error('berkas_rapor') <p class="mt-2 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                    <p class="mt-3 text-[10px] font-bold text-slate-400 italic">* SKHNR = Surat Keterangan Nilai Raport</p>
                </div>

                <!-- TKA Upload -->
                <div class="p-6 bg-white/50 border-2 border-dashed border-blue-200 rounded-2xl">
                    <p class="text-xs font-black text-slate-500 uppercase tracking-widest mb-4">Upload SHTKA <span class="text-rose-500">*</span></p>
                    @if(isset($berkas_tka) && $berkas_tka)
                        <div class="mt-2 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between animate-in fade-in duration-300">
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
                            <button type="button" wire:click="removeFile('berkas_tka')" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg text-[10px] font-black uppercase tracking-wider transition-colors flex-shrink-0">
                                Hapus
                            </button>
                        </div>
                    @else
                        <x-client-uploader model="berkas_tka" maxSizeMb="7" accept=".jpg,.jpeg,.png,.pdf" />
                    @endif
                    @error('berkas_tka') <p class="mt-2 text-[10px] font-bold text-rose-500">{{ $message }}</p> @enderror
                    <p class="mt-3 text-[10px] font-bold text-slate-400 italic">* SHTKA = Sertifikat Hasil TKA</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
