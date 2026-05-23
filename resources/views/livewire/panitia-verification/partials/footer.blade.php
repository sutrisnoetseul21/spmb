<div class="px-4 py-6 sm:px-10 lg:px-12 bg-slate-50 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-4">
    {{-- Prev Button --}}
    @if($currentStep > 1)
        <button wire:click="prevStep" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-6 py-3.5 bg-white border-2 border-slate-300 rounded-2xl font-extrabold text-slate-600 hover:border-blue-400 hover:text-blue-600 shadow-sm transition-all active:scale-95">
            <svg class="w-5 h-5 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            Sebelumnya
        </button>
    @else
        <div class="hidden sm:block"></div>
    @endif

    {{-- Right Buttons --}}
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
        @if($currentStep < $totalSteps)
            @if($readonly)
                {{-- Readonly view mode step footer --}}
                <button wire:click="nextStep" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-3.5 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95">
                    Lanjut
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            @else
                @if(!$isEditing)
                    <button wire:click="enableEditing" class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3.5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl font-extrabold shadow-lg shadow-amber-200 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Data
                    </button>
                    <button wire:click="nextStep" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-3.5 bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-emerald-200 transition-all active:scale-95">
                        Sesuai & Lanjut
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                @else
                    <button wire:click="cancelEditing" class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-2xl font-extrabold transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        Batal
                    </button>
                    <button wire:click="saveAndNext" wire:loading.attr="disabled" wire:target="saveAndNext" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-3.5 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95 disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveAndNext" class="flex items-center gap-2">
                            Simpan & Lanjut
                            <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </span>
                        <span wire:loading wire:target="saveAndNext" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Menyimpan...
                        </span>
                    </button>
                @endif
            @endif
        @else
            {{-- Last Step --}}
            @if($readonly)
                <a href="{{ route('daftar-peserta') }}" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-8 py-3.5 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95">
                    Kembali ke Daftar Peserta
                </a>
            @else
                @if(!$isEditing)
                    <button wire:click="enableEditing" class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3.5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl font-extrabold shadow-lg shadow-amber-200 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg>
                        Edit Data
                    </button>
                    <button wire:click="confirmVerification" class="group w-full sm:w-auto flex items-center justify-center gap-3 px-10 py-3.5 bg-gradient-to-br from-emerald-500 to-teal-600 text-white rounded-2xl font-black hover:brightness-110 shadow-xl shadow-emerald-200 transition-all active:scale-95">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Verifikasi
                    </button>
                @else
                    <button wire:click="cancelEditing" class="w-full sm:w-auto flex items-center justify-center gap-2 px-6 py-3.5 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-2xl font-extrabold transition-all active:scale-95">
                        Batal
                    </button>
                    <button wire:click="saveLastStep" wire:loading.attr="disabled" wire:target="saveLastStep" class="flex items-center gap-3 px-8 py-3.5 bg-gradient-to-br from-blue-600 to-indigo-700 text-white rounded-2xl font-extrabold hover:brightness-110 shadow-xl shadow-blue-200 transition-all active:scale-95 disabled:opacity-60">
                        <span wire:loading.remove wire:target="saveLastStep">
                            @if($mode === 'edit')
                                Simpan Perubahan &amp; Selesai
                            @else
                                Simpan Perubahan
                            @endif
                        </span>
                        <span wire:loading wire:target="saveLastStep" class="flex items-center gap-2">
                            <svg class="animate-spin h-5 w-5" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Menyimpan...
                        </span>
                    </button>
                @endif
            @endif
        @endif
    </div>
</div>
