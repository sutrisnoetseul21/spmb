<div class="bg-white rounded-[2rem] shadow-2xl shadow-blue-900/10 border border-slate-100 overflow-hidden" x-data="{ showPreview: false, previewUrl: '', previewType: '' }">
    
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

</div>
