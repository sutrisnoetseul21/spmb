<div x-data x-init="$watch('$wire.currentStep', () => { window.scrollTo({ top: 0, behavior: 'smooth' }); })" class="relative bg-white rounded-3xl shadow-2xl shadow-slate-200/60 border border-slate-100 overflow-hidden {{ $isMandiriDisabled ? 'min-h-[600px]' : '' }}">
    
    @if($isMandiriDisabled)
        @include('livewire.mandiri-registration.partials.status-disabled')
    @elseif($isAlreadyRegistered)
        @include('livewire.mandiri-registration.partials.status-already-registered')
    @else
        {{-- Stepper Navigation --}}
        @include('livewire.mandiri-registration.partials.header')

        {{-- Step Content Container --}}
        <div class="p-6 sm:p-10 lg:p-12">
            @if($currentStep == 1)
                <div wire:key="mandiri-reg-step-1">@include('livewire.mandiri-registration.partials.step1')</div>
            @elseif($currentStep == 2)
                <div wire:key="mandiri-reg-step-2">@include('livewire.mandiri-registration.partials.step2')</div>
            @elseif($currentStep == 3)
                <div wire:key="mandiri-reg-step-3">@include('livewire.mandiri-registration.partials.step3')</div>
            @elseif($currentStep == 4)
                <div wire:key="mandiri-reg-step-4">@include('livewire.mandiri-registration.partials.step4')</div>
            @elseif($currentStep == 5)
                <div wire:key="mandiri-reg-step-5">@include('livewire.mandiri-registration.partials.step5')</div>
            @elseif($currentStep == 6)
                <div wire:key="mandiri-reg-step-6">@include('livewire.mandiri-registration.partials.step6')</div>
            @elseif($currentStep == 7)
                <div wire:key="mandiri-reg-step-7">@include('livewire.mandiri-registration.partials.step7')</div>
            @endif

            @if(session()->has('error'))
                <div class="mt-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center gap-3 text-rose-700">
                    <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                    <p class="text-sm font-bold">{{ session('error') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-8 p-5 bg-rose-50 border border-rose-100 rounded-2xl flex items-start gap-4 text-rose-700 animate-in slide-in-from-top-2 duration-300">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-black uppercase tracking-wider mb-2">Ada kesalahan input:</h4>
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-xs font-bold flex items-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-rose-400 rounded-full"></span>
                                    {{ $error }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>

        {{-- Wizard Actions Footer --}}
        @include('livewire.mandiri-registration.partials.footer')

        {{-- Quick Add School Modal --}}
        @include('livewire.mandiri-registration.partials.modals')

    @endif
</div>
