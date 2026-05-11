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

<!-- Confirm Save Modal -->
@if($showConfirmModal)
    <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-amber-400">
            <div class="p-8 text-center space-y-6">
                <div class="w-20 h-20 bg-amber-50 rounded-full flex items-center justify-center mx-auto text-amber-500 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                </div>
                <div>
                    <h3 class="text-xl font-black text-slate-900 mb-2">Konfirmasi Simpan</h3>
                    <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Apakah Anda yakin seluruh data peserta <strong class="text-slate-800">{{ $nama_lengkap }}</strong> sudah diisi dengan benar dan sesuai berkas asli?</p>
                </div>
            </div>
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex gap-3">
                <button wire:click="$set('showConfirmModal', false)" class="flex-1 px-6 py-3.5 bg-white border border-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-100 transition-all">Batal</button>
                <button wire:click="save" class="flex-1 px-6 py-3.5 bg-amber-500 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-amber-600 shadow-lg shadow-amber-200 transition-all flex items-center justify-center gap-2">
                    <span wire:loading.remove wire:target="save">Ya, Sudah Benar</span>
                    <span wire:loading wire:target="save">
                        <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </span>
                </button>
            </div>
        </div>
    </div>
@endif

<!-- Success Options Modal -->
@if($showSuccessModal)
    <div class="fixed inset-0 z-[200] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm animate-in fade-in duration-300">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in zoom-in-95 duration-300 border-t-8 border-emerald-500">
            <div class="p-8 text-center space-y-4">
                <div class="w-20 h-20 bg-emerald-50 rounded-full flex items-center justify-center mx-auto text-emerald-500 shadow-inner">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="text-2xl font-black text-slate-900 mb-2">Pendaftaran Berhasil!</h3>
                    <p class="text-sm font-medium text-slate-500 leading-relaxed px-4">Data pendaftaran atas nama <strong class="text-slate-800">{{ $nama_lengkap }}</strong> telah tersimpan ke dalam sistem. Apa yang ingin Anda lakukan selanjutnya?</p>
                </div>
            </div>
            
            <div class="p-6 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row gap-3 justify-center items-stretch">
                <!-- Option 1: Registrasi Baru -->
                <button wire:click="resetRegistration" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl hover:from-blue-600 hover:to-blue-700 transition-all shadow-lg shadow-blue-200 hover:-translate-y-1 active:scale-95 group border border-blue-400/50">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Registrasi<br>Baru</span>
                </button>

                <!-- Option 2: Data Siswa -->
                <a href="{{ url('/daftar-peserta') }}" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white rounded-2xl hover:from-emerald-600 hover:to-emerald-700 transition-all shadow-lg shadow-emerald-200 hover:-translate-y-1 active:scale-95 group border border-emerald-400/50">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/></svg>
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Lihat Data<br>Siswa</span>
                </a>

                <!-- Option 3: Cetak Berkas -->
                @if($newStudentId)
                <a href="{{ route('admin.students.print', $newStudentId) }}" target="_blank" class="flex-1 flex flex-col items-center justify-center gap-3 p-5 bg-gradient-to-br from-orange-400 to-orange-500 text-white rounded-2xl hover:from-orange-500 hover:to-orange-600 transition-all shadow-lg shadow-orange-200 hover:-translate-y-1 active:scale-95 group border border-orange-300/50">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:scale-110 group-hover:bg-white/30 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z"/></svg>
                    </div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-center leading-tight">Cetak<br>Pendaftaran</span>
                </a>
                @endif
            </div>
        </div>
    </div>
@endif
