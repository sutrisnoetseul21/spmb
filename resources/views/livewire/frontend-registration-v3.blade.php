<div class="bg-white rounded-[2rem] shadow-2xl shadow-blue-900/10 border border-slate-100 overflow-hidden" x-data="{ showPreview: false, previewUrl: '', previewType: '' }">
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
    @include('livewire.registration.header')

    {{-- Main Form Content --}}
    <div class="p-6 sm:p-10 lg:p-12">
        
        @if($currentStep == 1)
            @include('livewire.registration.steps.step1')
        @endif

        @if($currentStep == 2)
            @include('livewire.registration.steps.step2')
        @endif

        @if($currentStep == 3)
            @include('livewire.registration.steps.step3')
        @endif

        @if($currentStep == 4)
            @include('livewire.registration.steps.step4')
        @endif

        @if($currentStep == 5)
            @include('livewire.registration.steps.step5')
        @endif

        @if($currentStep == 6)
            @include('livewire.registration.steps.step6')
        @endif

        @if($currentStep == 7)
            @include('livewire.registration.steps.step7')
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
    @include('livewire.registration.footer')

    {{-- Modals --}}
    @include('livewire.registration.modals')
    @endif
</div>
