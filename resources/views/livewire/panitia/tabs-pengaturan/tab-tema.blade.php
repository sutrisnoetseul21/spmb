<div class="p-8 space-y-6" wire:key="tab-tema">
    <div>
        <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest border-b border-slate-100 pb-2 flex items-center gap-2 mb-6">
            <span class="w-2 h-2 bg-indigo-500 rounded-full"></span>
            Pilih Tema Tampilan Aplikasi
        </h4>
        <p class="text-xs text-slate-500 font-semibold mb-8">Tema berpengaruh pada warna header, banner, dan aksen seluruh halaman. Tema <strong>Ocean Blue</strong> adalah tampilan default yang sudah berjalan.</p>
    </div>

    {{-- Grid Tema --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

        {{-- Tema 1: ocean-blue (DEFAULT) --}}
        @php $currentTheme = get_setting('app_theme', 'ocean-blue'); @endphp

        {{-- Ocean Blue --}}
        <button wire:click="saveTheme('ocean-blue')"
            class="relative group text-left rounded-3xl border-2 p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 focus:outline-none
                {{ $currentTheme === 'ocean-blue' ? 'border-[#0077b6] shadow-lg shadow-blue-100 ring-2 ring-[#0077b6]/30' : 'border-slate-200 hover:border-blue-300' }}">
            {{-- Preview --}}
            <div class="h-20 rounded-2xl mb-4 overflow-hidden relative" style="background: linear-gradient(135deg, #0077b6 0%, #00b4d8 50%, #48cae4 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/20 backdrop-blur rounded-xl px-4 py-1.5 text-white text-xs font-black tracking-wider">PORTAL SPMB</div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-5" style="background: #ffcc00; opacity: 0.9;"></div>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-black text-slate-800 text-sm">🌊 Ocean Blue</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Default</p>
                </div>
                @if($currentTheme === 'ocean-blue')
                    <span class="flex items-center justify-center w-7 h-7 bg-[#0077b6] rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
            </div>
        </button>

        {{-- Forest Green --}}
        <button wire:click="saveTheme('forest-green')"
            class="relative group text-left rounded-3xl border-2 p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 focus:outline-none
                {{ $currentTheme === 'forest-green' ? 'border-[#059669] shadow-lg shadow-green-100 ring-2 ring-[#059669]/30' : 'border-slate-200 hover:border-green-300' }}">
            <div class="h-20 rounded-2xl mb-4 overflow-hidden relative" style="background: linear-gradient(135deg, #065f46 0%, #10b981 50%, #34d399 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/20 backdrop-blur rounded-xl px-4 py-1.5 text-white text-xs font-black tracking-wider">PORTAL SPMB</div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-5" style="background: #fbbf24; opacity: 0.9;"></div>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-black text-slate-800 text-sm">🌿 Forest Green</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Hijau Emerald</p>
                </div>
                @if($currentTheme === 'forest-green')
                    <span class="flex items-center justify-center w-7 h-7 bg-[#059669] rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
            </div>
        </button>

        {{-- Royal Purple --}}
        <button wire:click="saveTheme('royal-purple')"
            class="relative group text-left rounded-3xl border-2 p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 focus:outline-none
                {{ $currentTheme === 'royal-purple' ? 'border-[#7c3aed] shadow-lg shadow-purple-100 ring-2 ring-[#7c3aed]/30' : 'border-slate-200 hover:border-purple-300' }}">
            <div class="h-20 rounded-2xl mb-4 overflow-hidden relative" style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 50%, #a78bfa 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/20 backdrop-blur rounded-xl px-4 py-1.5 text-white text-xs font-black tracking-wider">PORTAL SPMB</div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-5" style="background: #fbbf24; opacity: 0.9;"></div>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-black text-slate-800 text-sm">💜 Royal Purple</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Ungu Elegan</p>
                </div>
                @if($currentTheme === 'royal-purple')
                    <span class="flex items-center justify-center w-7 h-7 bg-[#7c3aed] rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
            </div>
        </button>

        {{-- Crimson Red --}}
        <button wire:click="saveTheme('crimson-red')"
            class="relative group text-left rounded-3xl border-2 p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 focus:outline-none
                {{ $currentTheme === 'crimson-red' ? 'border-[#dc2626] shadow-lg shadow-red-100 ring-2 ring-[#dc2626]/30' : 'border-slate-200 hover:border-red-300' }}">
            <div class="h-20 rounded-2xl mb-4 overflow-hidden relative" style="background: linear-gradient(135deg, #7f1d1d 0%, #dc2626 50%, #f87171 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/20 backdrop-blur rounded-xl px-4 py-1.5 text-white text-xs font-black tracking-wider">PORTAL SPMB</div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-5" style="background: #fbbf24; opacity: 0.9;"></div>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-black text-slate-800 text-sm">❤️ Crimson Red</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Merah Maroon</p>
                </div>
                @if($currentTheme === 'crimson-red')
                    <span class="flex items-center justify-center w-7 h-7 bg-[#dc2626] rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
            </div>
        </button>

        {{-- Midnight Dark --}}
        <button wire:click="saveTheme('midnight-dark')"
            class="relative group text-left rounded-3xl border-2 p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-1 focus:outline-none
                {{ $currentTheme === 'midnight-dark' ? 'border-[#818cf8] shadow-lg shadow-indigo-100 ring-2 ring-[#818cf8]/30' : 'border-slate-200 hover:border-indigo-300' }}">
            <div class="h-20 rounded-2xl mb-4 overflow-hidden relative" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/10 backdrop-blur rounded-xl px-4 py-1.5 text-white text-xs font-black tracking-wider border border-white/20">PORTAL SPMB</div>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-5" style="background: #818cf8; opacity: 0.9;"></div>
            </div>
            <div class="flex items-center justify-between">
                <div>
                    <p class="font-black text-slate-800 text-sm">🌙 Midnight Dark</p>
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mt-0.5">Dark Mode</p>
                </div>
                @if($currentTheme === 'midnight-dark')
                    <span class="flex items-center justify-center w-7 h-7 bg-[#818cf8] rounded-full text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                @endif
            </div>
        </button>

    </div>

    {{-- Info Box --}}
    <div class="mt-6 p-4 bg-amber-50 border border-amber-200 rounded-2xl flex items-start gap-3">
        <span class="text-xl mt-0.5">💡</span>
        <div>
            <p class="text-xs font-black text-amber-800 uppercase tracking-widest mb-1">Cara Kerja Tema</p>
            <p class="text-xs text-amber-700 font-semibold leading-relaxed">Klik tema yang diinginkan — perubahan langsung tersimpan dan diterapkan ke seluruh halaman (header, banner, warna aksen). Tema <strong>Ocean Blue</strong> adalah tampilan default bawaan aplikasi. Halaman <em>print</em> dan <em>Filament Admin</em> tidak terpengaruh tema.</p>
        </div>
    </div>
</div>
