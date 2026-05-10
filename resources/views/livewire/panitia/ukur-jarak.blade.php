<div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
    
    <!-- Form Header -->
    <div class="p-6 md:p-8 border-b border-slate-100 bg-slate-50/50">
        <h2 class="text-xl font-bold text-slate-800">Form Identitas & Jarak</h2>
        <p class="text-sm text-slate-500 mt-1">Masukkan data siswa dan hasil pengukuran dari sistem peta/pengukuran manual.</p>
    </div>

    <!-- Alert Messages -->
    <div class="px-6 md:px-8 pt-6">
        @if(session()->has('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm mb-4">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span class="text-xs font-bold">{{ session('success') }}</span>
            </div>
        @endif
        @if(session()->has('error'))
            <div class="p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500 shadow-sm mb-4">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                <span class="text-xs font-bold">{{ session('error') }}</span>
            </div>
        @endif
    </div>

    <!-- Form Content -->
    @if($isBlocked)
        <div class="p-12 text-center space-y-6 animate-in fade-in zoom-in duration-500">
            <div class="w-24 h-24 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
                <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div class="max-w-md mx-auto">
                <h3 class="text-xl font-black text-slate-900 mb-2 tracking-tight uppercase">Fitur Dinonaktifkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Mohon maaf, pengambilan data ukuran jarak melalui portal panitia saat ini ditutup sementara oleh Admin.
                </p>
            </div>
            <div class="pt-4">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-slate-900 text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    @else
    <form wire:submit="save" class="p-6 md:p-8 pt-0 space-y-6">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nama Siswa -->
            <div class="space-y-2 md:col-span-2">
                <label class="block text-sm font-bold text-slate-700">Nama Lengkap Siswa</label>
                <input type="text" wire:model="nama_siswa" placeholder="Masukkan nama sesuai KK/Ijazah" 
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-medium text-sm transition-all @error('nama_siswa') border-red-300 bg-red-50 @enderror">
                @error('nama_siswa') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</span> @enderror
            </div>

            <!-- NISN -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">NISN (Opsional)</label>
                <input type="text" wire:model="nisn" placeholder="10 Digit Angka" maxlength="10"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-medium text-sm transition-all @error('nisn') border-red-300 bg-red-50 @enderror">
                @error('nisn') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</span> @enderror
            </div>

            <!-- NIK -->
            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">NIK (Sesuai KK) <span class="text-rose-500">*</span></label>
                <input type="text" wire:model="nik" placeholder="16 Digit Angka" maxlength="16"
                    class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-medium text-sm transition-all @error('nik') border-red-300 bg-red-50 @enderror">
                @error('nik') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</span> @enderror
            </div>

            <!-- Sekolah Asal -->
            <div class="space-y-2 md:col-span-2">
                <label class="block text-sm font-bold text-slate-700">Sekolah Asal (SD/MI) <span class="text-rose-500">*</span></label>
                @if($school_of_origin_id)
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
                    <div class="flex items-center gap-2">
                        <div class="flex-1 relative" x-data="{ open: false }" @click.away="open = false">
                            <input type="text" 
                                wire:model.live.debounce.300ms="searchOriginSchool"
                                @focus="open = true"
                                placeholder="Ketik Nama Sekolah..."
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-medium text-sm transition-all @error('school_of_origin_id') border-red-300 bg-red-50 @enderror">
                            
                            <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border border-slate-200 rounded-2xl shadow-xl max-h-64 overflow-y-auto">
                                @forelse($schoolsOfOrigin as $school)
                                    <button type="button" wire:click="selectSchool({{ $school->id }}, '{{ addslashes($school->nama) }}')" @click="open = false" class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-colors border-b border-slate-50 last:border-0 group">
                                        <div class="font-bold text-slate-700 text-sm group-hover:text-blue-700">{{ $school->nama }}</div>
                                        <div class="text-[10px] font-bold text-slate-400 mt-0.5">NPSN: {{ $school->npsn ?? '-' }}</div>
                                    </button>
                                @empty
                                    <div class="p-4 text-center text-xs font-bold text-slate-400">Sekolah tidak ditemukan</div>
                                @endforelse
                            </div>
                        </div>
                        <button type="button" wire:click="$set('showQuickSchoolModal', true)" class="p-3.5 bg-slate-100 text-slate-600 border border-slate-300 rounded-xl hover:bg-blue-600 hover:text-white transition-all shadow-sm" title="Tambah Sekolah Baru">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                        </button>
                    </div>
                @endif
                @error('school_of_origin_id') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider block mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Jarak ke Sekolah -->
            <div class="space-y-2 md:col-span-2">
                <label class="block text-sm font-bold text-slate-700">Hasil Jarak ke Sekolah</label>
                <div class="relative">
                    <input type="number" wire:model="jarak_meter" placeholder="0" min="0"
                        class="w-full pl-4 pr-20 py-3 bg-slate-50 border border-slate-200 focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-xl font-bold text-lg transition-all text-slate-800 @error('jarak_meter') border-red-300 bg-red-50 @enderror">
                    <div class="absolute inset-y-0 right-0 flex items-center pr-4 pointer-events-none">
                        <span class="text-sm font-black text-slate-400 uppercase tracking-widest">Meter</span>
                    </div>
                </div>
                @error('jarak_meter') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider">{{ $message }}</span> @enderror
            </div>

            <!-- Upload Bukti -->
            <div class="space-y-2 md:col-span-2 mt-4">
                <label class="block text-sm font-bold text-slate-700">Upload Bukti Jarak</label>
                <p class="text-xs text-slate-500 mb-2">Lampirkan Surat Domisili, Kartu Keluarga, atau Tangkapan Layar Peta (Format: JPG/PNG/PDF, Max: 2MB).</p>
                
                <div class="relative border-2 border-dashed border-slate-300 rounded-2xl p-8 hover:bg-slate-50 hover:border-blue-400 transition-colors text-center group cursor-pointer @error('bukti_jarak') border-red-300 bg-red-50 @enderror">
                    <input type="file" wire:model="bukti_jarak" accept=".jpg,.jpeg,.png,.pdf" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                    
                    <div class="flex flex-col items-center justify-center space-y-3">
                        <div class="w-12 h-12 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div>
                            @if($bukti_jarak)
                                <span class="text-sm font-bold text-blue-600">{{ $bukti_jarak->getClientOriginalName() }}</span>
                            @else
                                <span class="text-sm font-bold text-slate-600">Klik atau Drag file ke sini</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Loading Indicator -->
                    <div wire:loading wire:target="bukti_jarak" class="absolute inset-0 bg-white/80 backdrop-blur-sm z-20 flex items-center justify-center rounded-2xl">
                        <div class="flex items-center gap-2">
                            <div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                            <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Mengunggah...</span>
                        </div>
                    </div>
                </div>
                @error('bukti_jarak') <span class="text-[10px] font-bold text-red-500 uppercase tracking-wider block mt-1">{{ $message }}</span> @enderror
                
                @if($existing_bukti_url && !$bukti_jarak)
                    <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-2xl">
                        <p class="text-[10px] font-black text-blue-500 uppercase tracking-widest mb-3">Dokumen Tersimpan</p>
                        @if(in_array(strtolower($existing_bukti_ext), ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ $existing_bukti_url }}" alt="Bukti" class="max-h-48 rounded-xl border border-blue-200 shadow-sm mx-auto">
                        @else
                            <a href="{{ $existing_bukti_url }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-blue-600 text-xs font-bold rounded-xl border border-blue-200 hover:bg-blue-600 hover:text-white transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Lihat Dokumen PDF Saat Ini
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-6 border-t border-slate-100 flex justify-end">
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-200 active:scale-95 transition-all flex items-center justify-center gap-2">
                <svg wire:loading.remove wire:target="save" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <div wire:loading wire:target="save" class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                <span wire:loading.remove wire:target="save">Simpan Data Jarak</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>
        </div>
    </form>
    @endif

    <!-- Success Modal -->
    <div x-show="$wire.showSuccessModal" 
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden p-8 text-center relative" @click.away="$wire.resetForm()">
            <!-- Icon Success -->
            <div class="w-20 h-20 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>

            <h3 class="text-2xl font-black text-slate-900 mb-2">Data Berhasil Disimpan!</h3>
            <p class="text-slate-500 font-medium mb-8 leading-relaxed">
                Data ukuran jarak atas nama <span class="text-slate-900 font-bold">{{ $nama_siswa }}</span> telah berhasil dicatat ke dalam sistem.
            </p>

            <div class="grid grid-cols-1 gap-3">
                @if($savedStudentId)
                <a href="{{ route('admin.students.print-ukur-jarak', $savedStudentId) }}" target="_blank" 
                   class="w-full py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-sm uppercase tracking-widest transition-all flex items-center justify-center gap-2 shadow-lg shadow-indigo-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4"/></svg>
                    Cetak Bukti Ukur
                </a>
                @endif

                <button type="button" wire:click="resetForm"
                   class="w-full py-4 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-2xl font-black text-sm uppercase tracking-widest transition-all flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    Ukur Jarak Lagi
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Add School Modal -->
    @if($showQuickSchoolModal)
        <div class="fixed inset-0 z-[110] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
                <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                    <h3 class="text-sm font-black text-slate-900 tracking-tight uppercase">Tambah Sekolah Baru</h3>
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
                    <button type="button" wire:click="$set('showQuickSchoolModal', false)" class="flex-1 py-3.5 bg-white border border-slate-200 text-slate-500 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                    <button type="button" wire:click="saveQuickSchool" class="flex-1 py-3.5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-blue-100 active:scale-95 transition-all">Simpan & Pilih</button>
                </div>
            </div>
        </div>
    @endif
</div>
