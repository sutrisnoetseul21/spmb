{{-- Quick Add School Modal --}}
@if($showQuickSchoolModal)
    <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300">
            <div class="p-6 border-b border-slate-200 flex items-center justify-between bg-blue-50/30">
                <h3 class="text-sm font-black text-slate-900 tracking-tight uppercase">Tambahkan Sekolah</h3>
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

{{-- Preview Modal --}}
<div x-show="showPreview"
     class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
     x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
     x-cloak>
    <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col relative" @click.away="showPreview = false">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
            <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pratinjau Dokumen</h3>
            <button @click="showPreview = false" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 bg-slate-50 overflow-auto flex items-center justify-center p-4">
            <template x-if="previewType === 'image'"><img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-lg shadow-lg"></template>
            <template x-if="previewType === 'pdf'"><iframe :src="previewUrl" class="w-full h-full rounded-lg border-0 bg-white" frameborder="0"></iframe></template>
        </div>
        <div class="p-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
            <a :href="previewUrl" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Buka di Tab Baru
            </a>
        </div>
    </div>
</div>

{{-- ===== VERIFICATION CONFIRMATION MODAL ===== --}}
@if($showVerificationModal)
<div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-sm animate-in fade-in duration-300">
    <div class="bg-white w-full max-w-lg max-h-[95vh] flex flex-col rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border border-slate-100">

        {{-- Modal Header --}}
        <div class="bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] px-6 sm:px-8 pt-6 pb-5 text-white shrink-0">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black leading-tight">Konfirmasi Verifikasi</h3>
                        <p class="text-blue-100 text-xs font-medium mt-0.5">{{ $student->nama_lengkap }}</p>
                    </div>
                </div>
                <button wire:click="$set('showVerificationModal', false)" class="p-2 bg-white/20 hover:bg-white/30 rounded-xl transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="px-6 sm:px-8 py-5 space-y-5 flex-1 overflow-y-auto">

            {{-- Status Selection --}}
            <div class="space-y-3">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Pilih Status Baru</label>
                <div class="space-y-2">
                    <label class="relative flex items-center p-3 rounded-2xl border-2 cursor-pointer transition-all {{ $verificationStatus === 'verified' ? 'border-emerald-500 bg-emerald-50/50' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50' }}">
                        <input type="radio" wire:model.live="verificationStatus" value="verified" class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500 shrink-0">
                        <span class="ml-3 flex flex-col">
                            <span class="text-sm font-black {{ $verificationStatus === 'verified' ? 'text-emerald-700' : 'text-slate-700' }}">✓ Terverifikasi (Draft → Verified)</span>
                            <span class="text-xs font-medium text-slate-400">Data dinyatakan valid dan lolos verifikasi.</span>
                        </span>
                    </label>
                    <label class="relative flex items-center p-3 rounded-2xl border-2 cursor-pointer transition-all {{ $verificationStatus === 'draft' ? 'border-amber-500 bg-amber-50/50' : 'border-slate-100 hover:border-slate-200 bg-slate-50/50' }}">
                        <input type="radio" wire:model.live="verificationStatus" value="draft" class="w-4 h-4 text-amber-600 border-slate-300 focus:ring-amber-500 shrink-0">
                        <span class="ml-3 flex flex-col">
                            <span class="text-sm font-black {{ $verificationStatus === 'draft' ? 'text-amber-700' : 'text-slate-700' }}">↩ Kembalikan ke Draft</span>
                            <span class="text-xs font-medium text-slate-400">Data memerlukan perbaikan lebih lanjut.</span>
                        </span>
                    </label>
                </div>
            </div>

            {{-- Penomoran Panitia saat Verifikasi --}}
            @if($verificationStatus === 'verified' && $isMandiriNumber)
            <div class="p-4 bg-gradient-to-br from-blue-50/50 to-indigo-50/30 rounded-2xl border-2 border-blue-100/50 space-y-3 animate-in fade-in duration-300">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="text-base">📋</span>
                        <span class="text-[10px] font-black text-blue-900 uppercase tracking-wider">Ubah ke No. Panitia</span>
                    </div>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" wire:model.live="changeToPanitiaNumber" class="sr-only peer">
                        <div class="w-9 h-5 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-blue-600"></div>
                    </label>
                </div>
                
                @if($changeToPanitiaNumber)
                <div class="grid grid-cols-2 gap-3 pt-2 border-t border-blue-100/50">
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-slate-500 uppercase tracking-widest block">No. Saat Ini</span>
                        <span class="text-xs font-black text-slate-600 bg-white px-2 py-1.5 rounded-xl border border-slate-100 block truncate shadow-sm">{{ $student->no_pendaftaran }}</span>
                    </div>
                    <div class="space-y-1">
                        <span class="text-[9px] font-black text-blue-500 uppercase tracking-widest block">No. Panitia Baru</span>
                        @if($isAutoNumbering)
                            <span class="text-xs font-black text-blue-700 bg-blue-100/50 px-2 py-1.5 rounded-xl border border-blue-200/50 block truncate animate-pulse shadow-sm">
                                {{ $newPanitiaNumber ?: 'Mencari...' }}
                            </span>
                        @else
                            <input type="text" wire:model="newPanitiaNumber" class="w-full px-2 py-1.5 bg-white border border-slate-250 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 rounded-xl font-bold text-xs transition-all shadow-sm">
                            @error('newPanitiaNumber') <p class="text-[9px] font-bold text-rose-500 mt-1">{{ $message }}</p> @enderror
                        @endif
                    </div>
                </div>
                <p class="text-[9px] font-medium text-blue-600/90 leading-relaxed flex items-start gap-1">
                    <svg class="w-3 h-3 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 11.517 1.367l-.517.259v2.25H12c.382 0 .728.217.894.548l.067.135a.75.75 0 01-1.342.67L11.25 16v-4.75zm1.5-3.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zM21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Otomatis sinkron saat proses verifikasi.</span>
                </p>
                @endif
            </div>
            @endif

            {{-- Reason --}}
            <div class="space-y-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Alasan / Catatan</label>
                <textarea
                    wire:model="verificationReason"
                    rows="2"
                    class="w-full px-4 py-3 bg-slate-50 border-2 border-slate-200 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 rounded-2xl font-bold text-sm transition-all placeholder:text-slate-300"
                    placeholder="Catatan opsional..."
                ></textarea>
                @error('verificationReason') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
            </div>

            {{-- Checkbox Confirmation --}}
            <div class="space-y-2 pb-2">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest block ml-1">Konfirmasi Panitia</label>
                @if($verificationStatus === 'verified')
                    <label class="flex items-start gap-3 p-3 bg-emerald-50 rounded-2xl border border-emerald-100 cursor-pointer hover:bg-emerald-100/50 transition-all">
                        <input type="checkbox" wire:model="verificationCheckboxes" value="verified_correct" class="mt-0.5 w-4 h-4 text-emerald-600 rounded border-emerald-300 focus:ring-emerald-500 shrink-0">
                        <span class="text-[10px] sm:text-[11px] font-bold text-emerald-700 leading-relaxed">Data siswa sudah dicek dengan benar dan sesuai berkas asli.</span>
                    </label>
                @else
                    <label class="flex items-start gap-3 p-3 bg-amber-50 rounded-2xl border border-amber-100 cursor-pointer hover:bg-amber-100/50 transition-all">
                        <input type="checkbox" wire:model="verificationCheckboxes" value="return_to_draft" class="mt-0.5 w-4 h-4 text-amber-600 rounded border-amber-300 focus:ring-amber-500 shrink-0">
                        <span class="text-[10px] sm:text-[11px] font-bold text-amber-700 leading-relaxed">Data ini perlu dikembalikan ke Draft untuk perbaikan.</span>
                    </label>
                @endif
                @error('verificationCheckboxes') <p class="text-[10px] font-bold text-rose-500 ml-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="bg-slate-50 px-6 sm:px-8 py-4 flex gap-3 border-t border-slate-100 shrink-0">
            <button wire:click="$set('showVerificationModal', false)" class="flex-1 px-4 py-3 sm:py-3.5 bg-white border-2 border-slate-200 text-slate-600 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">
                Batal
            </button>
            <button
                wire:click="processVerification"
                wire:loading.attr="disabled"
                wire:target="processVerification"
                class="flex-[2] px-4 py-3 sm:py-3.5 {{ $verificationStatus === 'verified' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-200' : 'bg-amber-500 hover:bg-amber-600 shadow-amber-200' }} text-white rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest shadow-lg transition-all flex items-center justify-center gap-2 disabled:opacity-60">
                <span wire:loading.remove wire:target="processVerification">
                    {{ $verificationStatus === 'verified' ? 'Proses' : 'Ke Draft' }}
                </span>
                <span wire:loading wire:target="processVerification" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Proses...
                </span>
            </button>
        </div>
    </div>
</div>
@endif

{{-- Verification Success Modal --}}
@if($showSuccessVerificationModal)
<div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-sm animate-in fade-in duration-300">
    <div class="bg-white w-full max-w-xl rounded-[2.5rem] shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border border-slate-100">
        
        <!-- Success Banner -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 px-8 py-10 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-6 -mt-6 w-24 h-24 bg-emerald-400/30 rounded-full blur-xl"></div>
            <div class="absolute bottom-0 left-0 -ml-6 -mb-6 w-24 h-24 bg-emerald-400/30 rounded-full blur-xl"></div>
            
            <div class="relative z-10 space-y-4">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mx-auto shadow-2xl border border-white/30 animate-bounce">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-white tracking-tight">Verifikasi Berhasil!</h3>
                    <p class="text-emerald-50 font-bold text-sm leading-relaxed max-w-md mx-auto mt-1">
                        Siswa <span class="underline decoration-2 underline-offset-4">{{ $student->nama_lengkap }}</span> telah diverifikasi oleh Panitia.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Actions Content -->
        <div class="p-8 bg-white">
            <p class="text-center text-slate-400 font-black text-[10px] uppercase tracking-[0.2em] mb-6">Pilih Tindakan Selanjutnya</p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ url('/daftar-peserta') }}" class="group relative flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-[2rem] transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-200 border-2 border-white/20 active:scale-95 shadow-lg shadow-blue-100/50">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all duration-300 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-center leading-tight">Kembali Ke<br>Daftar Peserta</span>
                </a>

                <a href="{{ route('admin.students.print', $student->id) }}" target="_blank" class="group relative flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-rose-600 text-white rounded-[2rem] transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-orange-200 border-2 border-white/20 active:scale-95 shadow-lg shadow-orange-100/50">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all duration-300 shadow-inner">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                    </div>
                    <span class="text-[10px] font-black uppercase tracking-widest text-center leading-tight">Cetak Bukti<br>Pendaftaran</span>
                </a>
            </div>
        </div>
        
        <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
            <a href="{{ url('/daftar-peserta') }}" class="text-[10px] font-black text-slate-500 uppercase tracking-widest hover:text-slate-700">Tutup</a>
        </div>
    </div>
</div>
@endif

{{-- ===== STEP CHANGES CONFIRMATION MODAL ===== --}}
@if($showChangesConfirmModal)
<div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
    <div class="bg-white w-full max-w-lg max-h-[90vh] flex flex-col rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border border-slate-100">

        {{-- Modal Header --}}
        <div class="bg-gradient-to-br from-amber-500 to-orange-600 px-6 sm:px-8 pt-6 pb-5 text-white shrink-0">
            <div class="flex items-center justify-between mb-2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black leading-tight">Konfirmasi Perubahan</h3>
                        <p class="text-amber-100 text-xs font-medium mt-0.5 font-sans">Terdapat perubahan data pada step ini</p>
                    </div>
                </div>
                <button wire:click="cancelStepChanges" class="p-2 bg-white/20 hover:bg-white/30 rounded-xl transition-colors shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        {{-- Modal Body --}}
        <div class="px-6 sm:px-8 py-5 flex-1 overflow-y-auto space-y-4">
            <p class="text-sm font-bold text-slate-500">Berikut adalah daftar field yang telah Anda ubah. Sistem akan menyimpan perubahan ini dan mencatatnya ke dalam log histori siswa.</p>
            
            <div class="overflow-x-auto border border-slate-100 rounded-2xl shadow-inner bg-slate-50/50">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-100/80 border-b border-slate-200">
                            <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest">Field / Data</th>
                            <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest">Sebelumnya</th>
                            <th class="px-4 py-3 text-[10px] font-black text-slate-500 uppercase tracking-widest">Sesudah</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs font-bold text-slate-600 divide-y divide-slate-100">
                        @foreach($pendingStepChanges as $change)
                            <tr>
                                <td class="px-4 py-3 text-slate-900 font-extrabold">{{ $change['label'] }}</td>
                                <td class="px-4 py-3 text-rose-600 bg-rose-50/20 break-all max-w-[150px]">{{ $change['old_value'] }}</td>
                                <td class="px-4 py-3 text-emerald-600 bg-emerald-50/20 break-all max-w-[150px]">{{ $change['new_value'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Modal Footer --}}
        <div class="bg-slate-50 px-6 sm:px-8 py-4 flex gap-3 border-t border-slate-100 shrink-0">
            <button wire:click="cancelStepChanges" class="flex-1 px-4 py-3 sm:py-3.5 bg-white border-2 border-slate-200 text-slate-600 rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">
                Lanjut Edit
            </button>
            <button
                wire:click="confirmStepChanges"
                wire:loading.attr="disabled"
                wire:target="confirmStepChanges"
                class="flex-[2] px-4 py-3 sm:py-3.5 bg-gradient-to-r from-amber-500 to-orange-600 text-white rounded-xl font-black text-[10px] sm:text-xs uppercase tracking-widest shadow-lg shadow-orange-100 hover:brightness-110 active:scale-95 transition-all flex items-center justify-center gap-2">
                <span wire:loading.remove wire:target="confirmStepChanges">
                    Simpan Perubahan
                </span>
                <span wire:loading wire:target="confirmStepChanges" class="flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                    Menyimpan...
                </span>
            </button>
        </div>
    </div>
</div>
@endif
