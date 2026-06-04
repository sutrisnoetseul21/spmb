<div class="bg-white rounded-[2rem] shadow-2xl shadow-blue-900/10 border border-slate-100 overflow-hidden" x-data="{ showPreview: false, previewUrl: '', previewType: '' }" x-init="$watch('$wire.currentStep', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); })">
    @if(!$hasPermission)
        <div class="p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
            <div class="w-32 h-32 bg-rose-50 text-rose-500 rounded-full flex items-center justify-center mx-auto shadow-inner border-4 border-white ring-8 ring-rose-50/50">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
            </div>
            <div class="max-w-md mx-auto">
                <h3 class="text-2xl font-black text-slate-900 mb-3 tracking-tight uppercase">Akses Tidak Diizinkan</h3>
                <p class="text-slate-500 font-medium leading-relaxed">Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black text-xs px-2 py-1 bg-rose-50 rounded-lg">Verifikasi</span>.</p>
            </div>
            <div class="pt-6 flex justify-center">
                <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-[11px] uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    @else
        {{-- Edit Mode Banner --}}
        @if($isEditing)
        <div class="bg-amber-50 border-b border-amber-200 px-6 py-3 flex items-center gap-3">
            <svg class="w-5 h-5 text-amber-600 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
            <p class="text-xs font-bold text-amber-700">Mode Edit Aktif — Ubah data yang diperlukan, lalu klik <strong>Simpan & Lanjut</strong>.</p>
        </div>
        @endif

        {{-- Flash success --}}
        @if(session()->has('step_success'))
        <div class="mx-6 mt-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-2 text-emerald-700 text-xs font-bold">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7"/></svg>
            {{ session('step_success') }}
        </div>
        @endif

        {{-- Stepper --}}
        @include('livewire.panitia-verification.partials.header')

        {{-- Step Content --}}
        <div class="p-6 sm:p-10 lg:p-12">
            @if($currentStep == 1) <div wire:key="verification-step-1">@include('livewire.panitia-verification.partials.step1')</div> @endif
            @if($currentStep == 2) <div wire:key="verification-step-2">@include('livewire.panitia-verification.partials.step2')</div> @endif
            @if($currentStep == 3) <div wire:key="verification-step-3">@include('livewire.panitia-verification.partials.step3')</div> @endif
            @if($currentStep == 4) <div wire:key="verification-step-4">@include('livewire.panitia-verification.partials.step4')</div> @endif
            @if($currentStep == 5) <div wire:key="verification-step-5">@include('livewire.panitia-verification.partials.step5')</div> @endif
            @if($currentStep == 6) <div wire:key="verification-step-6">@include('livewire.panitia-verification.partials.step6')</div> @endif
            @if($currentStep == 7) <div wire:key="verification-step-7">@include('livewire.panitia-verification.partials.step7')</div> @endif

            @if(session()->has('error'))
            <div class="mt-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-3 text-rose-700">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <p class="text-sm font-bold">{{ session('error') }}</p>
            </div>
            @endif
        </div>

        {{-- Footer --}}
        @include('livewire.panitia-verification.partials.footer')

        {{-- Modals (verification, changes confirm, quick school) --}}
        @include('livewire.panitia-verification.partials.modals')

        {{-- DM Sync Warning Modal — x-show agar DOM tetap stabil (tidak berubah struktur) --}}
        <div
            x-show="$wire.showDmSyncWarning"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[150] overflow-y-auto flex items-center justify-center p-4"
            aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-md" wire:click="cancelDmSync"></div>
            <div class="relative z-10 w-full max-w-lg bg-white rounded-[2rem] shadow-2xl border border-slate-100 animate-in zoom-in-95 duration-300">
                <div class="p-8">
                    <div class="flex items-center gap-5 mb-6">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 border-2 border-amber-200 flex items-center justify-center text-amber-600 flex-shrink-0 shadow-sm">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-slate-900 uppercase tracking-tight">Peringatan: Data Ukur Jarak</h3>
                            <p class="text-xs font-bold text-slate-500 mt-1">Siswa ini memiliki data ukur jarak yang terhubung</p>
                        </div>
                    </div>
                    <p class="text-sm text-slate-700 mb-4 leading-relaxed">
                        Perubahan berikut akan <strong class="text-amber-700">otomatis memperbarui data Ukur Jarak</strong> yang terhubung dengan siswa ini:
                    </p>
                    <div class="rounded-2xl border border-amber-200 overflow-hidden mb-6">
                        <table class="w-full text-xs">
                            <thead class="bg-amber-50">
                                <tr>
                                    <th class="px-4 py-2.5 text-left font-black text-amber-800 uppercase tracking-widest">Field</th>
                                    <th class="px-4 py-2.5 text-left font-black text-amber-800 uppercase tracking-widest">Data Lama</th>
                                    <th class="px-4 py-2.5 text-left font-black text-amber-800 uppercase tracking-widest">Data Baru</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-amber-100">
                                @foreach($pendingDmSyncFields as $field)
                                <tr>
                                    <td class="px-4 py-2.5 font-bold text-slate-700">{{ $field['label'] }}</td>
                                    <td class="px-4 py-2.5 text-slate-500 line-through">{{ $field['lama'] ?? '-' }}</td>
                                    <td class="px-4 py-2.5 font-bold text-emerald-700">{{ $field['baru'] ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-[11px] text-slate-400 mb-6">
                        Perubahan ini akan tercatat dalam <span class="font-bold text-slate-600">log riwayat edit</span> data ukur jarak.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button type="button" wire:click="confirmDmSync"
                            class="flex-1 px-6 py-3.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-amber-200 transition-all active:scale-95">
                            ✓ Lanjutkan & Update Ukur Jarak
                        </button>
                        <button type="button" wire:click="cancelDmSync"
                            class="flex-1 px-6 py-3.5 bg-white border-2 border-slate-200 text-slate-600 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition-all active:scale-95">
                            Batal
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- File Preview Popup Modal --}}
        <div x-show="showPreview" x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[200] flex items-center justify-center p-4"
            @click.self="showPreview=false" @keydown.escape.window="showPreview=false">
            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
            <div class="relative z-10 w-full max-w-3xl max-h-[90vh] flex flex-col rounded-2xl overflow-hidden shadow-2xl">
                <div class="flex items-center justify-between bg-slate-900 px-5 py-3 flex-shrink-0">
                    <p class="text-xs font-black text-white uppercase tracking-widest" x-text="previewType === 'pdf' ? 'Dokumen PDF' : 'Pratinjau Gambar'"></p>
                    <button @click="showPreview=false" class="p-1.5 hover:bg-white/20 rounded-lg transition-colors text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div class="bg-black flex-1 overflow-hidden flex items-center justify-center min-h-[300px]">
                    <template x-if="previewType === 'image'">
                        <img :src="previewUrl" class="max-w-full max-h-[80vh] object-contain">
                    </template>
                    <template x-if="previewType === 'pdf'">
                        <iframe :src="previewUrl" class="w-full h-[80vh]" frameborder="0"></iframe>
                    </template>
                </div>
                <div class="bg-slate-900 px-5 py-3 flex justify-between items-center flex-shrink-0">
                    <a :href="previewUrl" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                        Buka di Tab Baru
                    </a>
                    <button @click="showPreview=false" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-xl text-xs font-black uppercase tracking-widest transition-all">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
