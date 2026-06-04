<div class="bg-white rounded-[2rem] shadow-2xl shadow-blue-900/10 border border-slate-100 overflow-hidden" x-data="{ showPreview: false, previewUrl: '', previewType: '' }" @open-preview.window="showPreview = true; previewUrl = $event.detail.url; previewType = $event.detail.type" x-init="$watch('$wire.currentStep', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); })">
    @if(!$hasPermission)
        <div class="p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Registrasi</span>. 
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
        @if($isBlocked)
            <div class="p-16 text-center space-y-8 animate-in fade-in zoom-in duration-500">
                <div class="w-24 h-24 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center mx-auto shadow-inner">
                    <svg class="w-12 h-12" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <div class="max-w-md mx-auto">
                    <h3 class="text-2xl font-black text-slate-900 mb-2 tracking-tight uppercase">Fitur Pendaftaran Ditutup</h3>
                    <p class="text-slate-500 font-medium leading-relaxed">
                        Mohon maaf, penginputan data pendaftar baru melalui portal panitia saat ini ditutup sementara oleh Admin.
                    </p>
                </div>
                <div class="pt-4">
                    <a href="{{ route('dashboard-panitia') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-800 transition-all active:scale-95 shadow-xl shadow-slate-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        @else
        {{-- Header / Stepper Navigation --}}
        @include('livewire.panitia-registration.partials.header')
 
        {{-- Main Form Content --}}
        <div class="p-6 sm:p-10 lg:p-12">
            
            @if($currentStep == 1)
                <div wire:key="panitia-reg-step-1">@include('livewire.panitia-registration.partials.step1')</div>
            @endif
 
            @if($currentStep == 2)
                <div wire:key="panitia-reg-step-2">@include('livewire.panitia-registration.partials.step2')</div>
            @endif
 
            @if($currentStep == 3)
                <div wire:key="panitia-reg-step-3">@include('livewire.panitia-registration.partials.step3')</div>
            @endif
 
            @if($currentStep == 4)
                <div wire:key="panitia-reg-step-4">@include('livewire.panitia-registration.partials.step4')</div>
            @endif
 
            @if($currentStep == 5)
                <div wire:key="panitia-reg-step-5">@include('livewire.panitia-registration.partials.step5')</div>
            @endif
 
            @if($currentStep == 6)
                <div wire:key="panitia-reg-step-6">@include('livewire.panitia-registration.partials.step6')</div>
            @endif
 
            @if($currentStep == 7)
                <div wire:key="panitia-reg-step-7">@include('livewire.panitia-registration.partials.step7')</div>
            @endif
 
            {{-- Global Error Alert --}}
            @if(session()->has('error'))
                <div class="mt-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-3 text-rose-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    <p class="text-sm font-bold">{{ session('error') }}</p>
                </div>
            @endif
        </div>


        {{-- Wizard Actions Footer --}}
        @include('livewire.panitia-registration.partials.footer')
 
        {{-- Modals --}}
        @include('livewire.panitia-registration.partials.modals')
        @endif
    @endif
</div>
