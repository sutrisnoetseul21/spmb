<!-- header -->
<div class="bg-slate-50 border-b border-slate-100 px-6 py-8 sm:px-10">
    <div class="flex items-center justify-between relative max-w-4xl mx-auto">
        <!-- Progress Line Background -->
        <div class="absolute top-5 left-0 w-full h-1 bg-slate-200 rounded-full -z-0"></div>
        <!-- Active Progress Line -->
        <div class="absolute top-5 left-0 h-1 bg-blue-600 rounded-full transition-all duration-500 -z-0" 
             style="width: {{ (($currentStep - 1) / ($totalSteps - 1)) * 100 }}%"></div>

        @for($i = 1; $i <= $totalSteps; $i++)
            <div class="relative z-10 flex flex-col items-center group">
                <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 transition-all duration-300 font-extrabold text-sm
                    {{ $currentStep == $i 
                        ? 'bg-gradient-to-br from-[#0f5bd7] to-[#14b8a6] border-blue-100 text-white shadow-lg shadow-blue-200 scale-110' 
                        : ($currentStep > $i 
                            ? 'bg-emerald-500 border-emerald-100 text-white' 
                            : 'bg-white border-2 border-slate-300 text-slate-400') }}">
                    @if($currentStep > $i)
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    @else
                        {{ $i }}
                    @endif
                </div>
                <span class="mt-3 text-[10px] sm:text-xs font-extrabold uppercase tracking-widest hidden sm:block
                    {{ $currentStep == $i ? 'text-blue-600' : ($currentStep > $i ? 'text-emerald-600' : 'text-slate-400') }}">
                    @if($i == 1) Jalur @elseif($i == 2) Data Diri @elseif($i == 3) Alamat @elseif($i == 4) Orang Tua @elseif($i == 5) Periodik @elseif($i == 6) Nilai @else Berkas @endif
                </span>
            </div>
        @endfor
    </div>
</div>
