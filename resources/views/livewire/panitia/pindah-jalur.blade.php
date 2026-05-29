<div class="relative min-h-[600px]">
    @if(!$hasPermission)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
            <div class="relative inline-block">
                <div class="w-32 h-32 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                    <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                    </svg>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-amber-400 rounded-full border-4 border-white flex items-center justify-center text-slate-900 font-black animate-bounce">
                    !
                </div>
            </div>
            
            <div class="max-w-md mx-auto">
                <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Akses Tidak Diizinkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Pindah Jalur</span>. 
                    Silakan hubungi Administrator untuk mendapatkan akses.
                </p>
            </div>
            
            <div class="pt-6 flex justify-center gap-4">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
<div class="bg-white rounded-2xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden" x-data="{ openModal: @entangle('showModal') }">
    <!-- Header & Search Section -->
    <div class="bg-gradient-to-br from-[#0f5bd7] via-[#1497de] to-[#14b8a6] p-6 sm:p-8 text-white text-center">
        <h2 class="text-xl sm:text-2xl font-extrabold mb-2 tracking-tight">
            Pindah Jalur Pendaftaran
        </h2>
        <p class="text-blue-100 text-sm mb-6 max-w-lg mx-auto">Cari siswa yang sudah terverifikasi untuk memindahkan jalur pendaftarannya secara manual dan aman.</p>
        
        <div class="flex flex-wrap justify-center gap-3">
            <div class="relative w-full max-w-lg group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-blue-300 group-focus-within:text-blue-500">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    class="w-full pl-11 pr-4 py-3.5 bg-white text-slate-900 border-2 border-transparent focus:border-amber-400 focus:ring-4 focus:ring-amber-400/20 rounded-xl font-bold text-sm placeholder:text-slate-400 placeholder:font-medium transition-all shadow-lg"
                    placeholder="Cari nama, NISN, atau nomor pendaftaran..."
                >
            </div>
            <button 
                type="button" 
                class="px-6 py-3.5 bg-amber-400 hover:bg-amber-500 text-slate-900 font-extrabold text-sm rounded-xl uppercase tracking-wider shadow-lg transform active:scale-95 transition-all" 
                wire:click="$set('search', '')"
            >
                Reset
            </button>
        </div>
    </div>

    <!-- Alert Success/Error -->
    @if(session()->has('success'))
        <div class="m-6 p-4 bg-emerald-50 border border-emerald-100 rounded-xl flex items-center gap-3 text-emerald-700 animate-in fade-in duration-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm font-bold">{{ session('success') }}</p>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="m-6 p-4 bg-rose-50 border border-rose-100 rounded-xl flex items-center gap-3 text-rose-700 animate-in fade-in duration-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
            <p class="text-sm font-bold">{{ session('error') }}</p>
        </div>
    @endif

    <!-- Table Section -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">No. Daftar / NISN</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Nama Lengkap</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Jalur Saat Ini</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-xs font-extrabold text-slate-500 uppercase tracking-widest text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($students as $student)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-extrabold text-blue-600">{{ $student->no_pendaftaran }}</div>
                            <div class="text-[10px] text-slate-400 font-bold tracking-wider">{{ $student->nisn }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-slate-900">{{ $student->nama_lengkap }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold bg-slate-100 text-slate-600 border border-slate-200 uppercase tracking-tight">
                                {{ $student->admissionPath?->nama ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClass = match($student->status_seleksi) {
                                    'verified' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'reserve' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'withdrawn' => 'bg-rose-50 text-rose-700 border-rose-200',
                                    default => 'bg-slate-50 text-slate-500 border-slate-200',
                                };
                                $statusLabel = match($student->status_seleksi) {
                                    'verified' => 'Terverifikasi',
                                    'accepted' => 'Diterima',
                                    'reserve' => 'Cadangan',
                                    'withdrawn' => 'Cabut Berkas',
                                    default => $student->status_seleksi,
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold border {{ $statusClass }} uppercase tracking-tight">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button 
                                type="button" 
                                wire:click="openMoveModal({{ $student->id }})"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-400 hover:bg-amber-500 text-slate-900 rounded-lg text-[11px] font-black uppercase tracking-wider shadow-sm transform hover:-translate-y-0.5 transition-all"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/></svg>
                                Pindah Jalur
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center bg-slate-50/50">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-white shadow-sm border border-slate-200 text-slate-300 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <h3 class="text-base font-extrabold text-slate-900 mb-1">Tidak menemukan siswa</h3>
                            <p class="text-sm text-slate-500 max-w-xs mx-auto">Coba gunakan kata kunci lain atau pastikan status siswa sudah terverifikasi.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Footer -->
    <div class="px-6 py-6 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-sm font-bold text-slate-600 text-center md:text-left">
            Menampilkan <span class="text-blue-600">{{ $students->firstItem() ?? 0 }}</span> sampai <span class="text-blue-600">{{ $students->lastItem() ?? 0 }}</span> dari <span class="text-blue-600">{{ $students->total() }}</span> siswa
        </div>

        <div class="flex items-center gap-2">
            {{ $students->links() }}
        </div>
    </div>

    <!-- Modal Pindah Jalur (Alpine.js + Livewire) -->
    <div 
        x-show="openModal" 
        x-cloak
        class="fixed inset-0 z-[100] overflow-y-auto" 
        aria-labelledby="modal-title" role="dialog" aria-modal="true"
    >
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div 
                x-show="openModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" 
                @click="openModal = false"
                aria-hidden="true"
            ></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Content -->
            <div 
                x-show="openModal"
                x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                class="inline-block align-middle bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:max-w-lg sm:w-full border border-slate-200"
            >
                @if($this->selectedStudent)
                <div class="bg-white px-6 pt-8 pb-6 sm:px-8 sm:pt-10">
                    <div class="flex items-center justify-between mb-8">
                        <div>
                            <h3 class="text-xl font-black text-slate-900 leading-tight">Konfirmasi Pindah Jalur</h3>
                            <p class="text-slate-500 text-sm font-medium mt-1">Siswa: {{ $this->selectedStudent->nama_lengkap }}</p>
                        </div>
                        <button @click="openModal = false" class="p-2 bg-slate-100 text-slate-400 hover:text-slate-600 rounded-xl transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <div class="space-y-6">
                        <!-- Student Mini Info -->
                        <div class="p-4 bg-blue-50 rounded-2xl border border-blue-100 grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black text-blue-400 uppercase tracking-widest block">No. Daftar</label>
                                <span class="text-xs font-bold text-blue-700">{{ $this->selectedStudent->no_pendaftaran }}</span>
                            </div>
                            <div>
                                <label class="text-[10px] font-black text-blue-400 uppercase tracking-widest block">Jalur Sekarang</label>
                                <span class="text-xs font-bold text-blue-700">{{ $this->selectedStudent->admissionPath?->nama ?? '-' }}</span>
                            </div>
                        </div>

                        <!-- Target Path -->
                        <div class="space-y-2">
                            <label class="text-xs font-extrabold text-slate-700 ml-1">Pilih Jalur Tujuan</label>
                            <select wire:model="targetPathId" class="w-full px-4 py-3 bg-slate-50 border-slate-200 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all">
                                <option value="">-- Pilih Jalur Baru --</option>
                                @foreach($this->availablePaths as $path)
                                    <option value="{{ $path->id }}">{{ $path->nama }}</option>
                                @endforeach
                            </select>
                            @error('targetPathId') <p class="text-[10px] font-bold text-rose-500 ml-1 mt-1">{{ $message }}</p> @enderror

                            <!-- Distance Measurement Logic -->
                            @php
                                $newPath = $targetPathId ? \App\Models\AdmissionPath::find($targetPathId) : null;
                                $needsDistance = $newPath && $newPath->dasar_seleksi === 'jarak' && $this->selectedStudent && !$this->selectedStudent->distance_measurement_id;
                            @endphp

                            @if($needsDistance)
                                    <div class="mt-4 animate-in zoom-in-95 duration-300">
                                        @if($autoMatchedDistanceId)
                                            <!-- Perfect Match Alert -->
                                            <div class="p-5 bg-blue-50/80 rounded-2xl border-2 border-blue-200">
                                                <div class="flex gap-3">
                                                    <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 flex-shrink-0">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                    </div>
                                                    <div>
                                                        <h4 class="text-[11px] font-black text-blue-800 uppercase tracking-widest mb-1">Data Jarak Ditemukan Otomatis</h4>
                                                        <p class="text-[11px] font-bold text-slate-600">Sistem menemukan kecocokan NIK, NISN, Nama, dan Asal Sekolah (Kode: <span class="font-black text-blue-700">{{ $autoMatchedDistanceCode }}</span>). Data ini otomatis terpilih, pastikan kembali sebelum memindahkan jalur.</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <!-- Need Manual Input / Partial Match Warning -->
                                            <div class="p-5 bg-emerald-50/50 rounded-2xl border border-emerald-200">
                                                <div class="mb-4">
                                                    <h4 class="text-xs font-black text-emerald-700 uppercase tracking-widest flex items-center gap-2 mb-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        Siswa Belum Memiliki Data Jarak
                                                    </h4>
                                                    <p class="text-[11px] font-bold text-slate-500">Jalur {{ $newPath?->nama }} mewajibkan data jarak. Silakan input jarak secara manual.</p>
                                                </div>

                                                @if($partialMatchWarning)
                                                    <div class="mb-4 p-3 bg-rose-50 border-2 border-rose-200 rounded-xl flex gap-3 animate-in fade-in">
                                                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                                        <p class="text-[10px] font-bold text-rose-700 leading-relaxed">{{ $partialMatchWarning }}</p>
                                                    </div>
                                                @endif

                                                <div class="space-y-4">
                                                    <div class="space-y-2">
                                                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Jarak ke Sekolah (Meter)</label>
                                                        <input type="number" wire:model="temp_jarak_meter" placeholder="Contoh: 1500" class="w-full px-4 py-3 bg-white border-2 border-slate-200 rounded-xl font-bold text-sm text-slate-700 focus:border-emerald-500 focus:ring-emerald-200 transition-all">
                                                        @error('temp_jarak_meter') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                                                    </div>
                                                    <div class="space-y-2">
                                                        <label class="text-[10px] font-black text-slate-500 uppercase tracking-widest ml-1">Upload Surat Domisili/KK/SS Maps (Opsional)</label>
                                                        <div class="relative" 
                                                            x-data="{ isUploading: false, progress: 0 }" 
                                                            x-on:livewire-upload-start="isUploading = true" 
                                                            x-on:livewire-upload-finish="isUploading = false" 
                                                            x-on:livewire-upload-error="isUploading = false" 
                                                            x-on:livewire-upload-progress="progress = $event.detail.progress"
                                                            x-on:paste.window="
                                                                const items = $event.clipboardData.items;
                                                                for (let i = 0; i < items.length; i++) {
                                                                    if (items[i].type.indexOf('image') !== -1) {
                                                                        const blob = items[i].getAsFile();
                                                                        const file = new File([blob], 'screenshot_' + new Date().getTime() + '.png', { type: blob.type });
                                                                        @this.upload('temp_bukti_jarak', file);
                                                                    }
                                                                }
                                                            ">
                                                            <div class="flex items-center justify-center w-full">
                                                                <label class="flex flex-col items-center justify-center w-full h-36 border-4 border-slate-100 border-dashed rounded-3xl cursor-pointer bg-slate-50/50 hover:bg-white hover:border-emerald-400 transition-all group relative overflow-hidden">
                                                                    <div class="flex flex-col items-center justify-center pt-5 pb-6 text-center px-6">
                                                                        @if ($temp_bukti_jarak)
                                                                            @if (str_starts_with($temp_bukti_jarak->getMimeType(), 'image/'))
                                                                                <img src="{{ $temp_bukti_jarak->temporaryUrl() }}" class="w-16 h-16 object-cover rounded-xl mb-2 shadow-sm border-2 border-white ring-1 ring-slate-200">
                                                                            @else
                                                                                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center mb-2 shadow-sm border border-emerald-50">
                                                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
                                                                                </div>
                                                                            @endif
                                                                            <p class="text-[9px] font-black text-slate-800 uppercase tracking-widest line-clamp-1 max-w-[150px]">{{ $temp_bukti_jarak->getClientOriginalName() }}</p>
                                                                        @else
                                                                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center text-slate-300 mb-2 shadow-sm border border-slate-100 group-hover:text-emerald-500 group-hover:scale-110 transition-all">
                                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                                                            </div>
                                                                            <p class="text-[10px] font-black text-slate-600 uppercase tracking-widest mb-1 group-hover:text-emerald-600 transition-colors">Pilih File / Paste (Ctrl+V)</p>
                                                                            <p class="text-[9px] text-slate-400 font-bold">JPG, PNG, PDF max 2MB</p>
                                                                        @endif
                                                                    </div>
                                                                    <input type="file" wire:model="temp_bukti_jarak" class="hidden" accept=".jpg,.jpeg,.png,.pdf" />
                                                                </label>
                                                            </div>
                                                            <!-- Progress Bar -->
                                                            <div x-show="isUploading" class="absolute bottom-0 left-0 right-0 h-1.5 bg-slate-200 rounded-b-3xl overflow-hidden">
                                                                <div class="h-full bg-emerald-500 transition-all duration-300" :style="`width: ${progress}%`"></div>
                                                            </div>
                                                        </div>
                                                        @error('temp_bukti_jarak') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                            @endif
                        </div>

                        <!-- Reason -->
                        <div class="space-y-2">
                            <label class="text-xs font-extrabold text-slate-700 ml-1">Alasan Pindah Jalur</label>
                            <textarea 
                                wire:model="reason" 
                                class="w-full px-4 py-3 bg-slate-50 border-slate-200 rounded-xl font-bold text-slate-700 focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all" 
                                rows="3" 
                                placeholder="Jelaskan alasan memindahkan jalur siswa ini..."
                            ></textarea>
                            @error('reason') <p class="text-[10px] font-bold text-rose-500 ml-1 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Checkboxes -->
                        <div class="space-y-3 pt-2">
                            <label class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-100 transition-all">
                                <input type="checkbox" wire:model="confirmation" class="mt-1 w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <span class="text-xs font-bold text-slate-600 leading-relaxed">Yakin ingin memindahkan jalur pendaftaran siswa ini?</span>
                            </label>
                            @error('confirmation') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror

                            <label class="flex items-start gap-3 p-3 bg-slate-50 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-100 transition-all">
                                <input type="checkbox" wire:model="agreement" class="mt-1 w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <span class="text-xs font-bold text-slate-600 leading-relaxed">Pindah jalur ini dilakukan atas persetujuan calon peserta didik/orang tua.</span>
                            </label>
                            @error('agreement') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-6 sm:px-8 flex flex-col-reverse sm:flex-row gap-3">
                    <button @click="openModal = false" type="button" class="flex-1 px-6 py-3 bg-white border border-slate-200 rounded-xl text-xs font-black text-slate-600 hover:bg-slate-100 transition-all uppercase tracking-widest">
                        Batal
                    </button>
                    <button wire:click="save" type="button" class="flex-[2] px-6 py-3 bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] rounded-xl text-xs font-black text-white shadow-xl shadow-blue-200 hover:brightness-110 transition-all uppercase tracking-widest">
                        Pindahkan Jalur
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Migration History Section -->
    <div class="mt-12 bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden animate-in fade-in slide-in-from-bottom-4 duration-700">
        <div class="p-6 border-b border-slate-200 flex items-center gap-3 bg-slate-50/50">
            <div class="w-10 h-10 rounded-xl bg-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-black text-slate-900 tracking-tight">Riwayat Perpindahan Jalur</h3>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Log audit pemindahan jalur manual</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50/30 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Waktu / Panitia</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Siswa</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Perubahan Jalur</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest">Alasan</th>
                        <th class="px-6 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($histories as $history)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-xs font-black text-slate-700">{{ $history->created_at->format('d M Y H:i') }}</div>
                                <div class="text-[10px] font-bold text-blue-500 uppercase tracking-tighter">{{ $history->user?->name ?? 'System' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">{{ $history->student?->nama_lengkap }}</div>
                                        <div class="text-[10px] font-bold text-slate-400">{{ $history->student?->no_pendaftaran }}</div>
                                    </div>
                                    @if($history->student?->status_seleksi === 'withdrawn')
                                        <span class="px-2 py-0.5 bg-rose-100 text-rose-600 rounded text-[9px] font-black border border-rose-200 uppercase">Cabut Berkas</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-500 rounded text-[9px] font-black border border-slate-200 uppercase">{{ $history->oldPath?->nama ?? '-' }}</span>
                                    <svg class="w-3 h-3 text-slate-300" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3"/></svg>
                                    <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded text-[9px] font-black border border-blue-100 uppercase">{{ $history->newPath?->nama ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-[11px] font-medium text-slate-600 max-w-xs italic">{{ $history->alasan }}</p>
                            </td>
                            <td class="px-6 py-4 text-center whitespace-nowrap space-x-2">
                                <a 
                                    href="{{ route('admin.path-change.print', $history->id) }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[10px] font-black uppercase tracking-wider shadow-sm transition-all"
                                >
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.75 19.77m10.56-5.941l-.72 5.882M10.5 18.796h3M11.25 16.5h1.5M9.75 21h4.5M3 16.5h18M6.375 4.5h11.25a2.25 2.25 0 012.25 2.25v8.25a2.25 2.25 0 01-2.25 2.25H6.375A2.25 2.25 0 014.125 15V6.75a2.25 2.25 0 012.25-2.25z"/></svg>
                                    Cetak Surat
                                </a>

                                @if(auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
                                    <button 
                                        wire:click="revertPath({{ $history->id }})"
                                        wire:confirm="Yakin ingin membatalkan perpindahan jalur ini dan mengembalikan siswa ke jalur sebelumnya?"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-[10px] font-black uppercase tracking-wider shadow-sm transition-all"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/></svg>
                                        Batalkan
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400 font-bold italic text-sm">Belum ada riwayat perpindahan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200">
            {{ $histories->links() }}
        </div>
    </div>
    </div>
    @endif

    <!-- Success Options Modal -->
    @if($showSuccessModal)
        <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-emerald-500">
                <div class="p-8 text-center space-y-4">
                    <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-500 shadow-inner">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-slate-900 mb-2">Perpindahan Berhasil!</h3>
                        <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Proses pindah jalur telah tersimpan di sistem. Apa yang ingin Anda lakukan selanjutnya?</p>
                    </div>
                </div>
                
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-3 justify-center items-stretch">
                    <!-- Option 1: Ke Beranda -->
                    <button type="button" wire:click="resetPindahJalur" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-200 hover:-translate-y-1 active:scale-95 group border border-emerald-400/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Ke<br>Beranda</span>
                    </button>

                    <!-- Option 2: Cetak Surat -->
                    @if($savedHistoryId)
                    <a href="{{ route('admin.path-change.print', $savedHistoryId) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-2xl hover:from-orange-500 hover:to-orange-600 transition-all shadow-lg shadow-orange-200 hover:-translate-y-1 active:scale-95 group border border-orange-300/50">
                        <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                        </div>
                        <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Cetak Surat<br>Pindah Jalur</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
