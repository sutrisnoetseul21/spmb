<div class="space-y-6" x-data="{ activeTab: @entangle('activeTab') }">
    <!-- Navigation Tabs -->
    <div class="flex flex-wrap gap-3 mb-6 p-2 bg-white rounded-[2rem] border border-slate-100 shadow-sm shadow-slate-200/50">
        @php
            $tabs = [
                ['id' => 'umum', 'label' => 'Umum', 'icon' => '⚙️'],
                ['id' => 'home', 'label' => 'Tampilan Home', 'icon' => '🏠'],
                ['id' => 'informasi', 'label' => 'Hal. Informasi', 'icon' => '📄'],
                ['id' => 'tema', 'label' => 'Tema', 'icon' => '🎨'],
            ];
            
            if (auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
                $tabs[] = ['id' => 'akun', 'label' => 'Akun Panitia', 'icon' => '👤'];
            }
            if (auth()->user()->hasRole('superadmin')) {
                $tabs[] = ['id' => 'backup', 'label' => 'Backup & Restore', 'icon' => '💾'];
            }
        @endphp
        @foreach($tabs as $tab)
            <button 
                wire:click="setTab('{{ $tab['id'] }}')"
                class="flex-1 min-w-[120px] px-4 py-3 rounded-2xl transition-all flex items-center justify-center gap-2 {{ $activeTab == $tab['id'] ? 'bg-[#0f5bd7] text-white shadow-lg shadow-blue-200' : 'bg-slate-50 text-slate-600 hover:bg-slate-100' }}"
            >
                <span class="text-lg">{{ $tab['icon'] }}</span>
                <span class="text-xs font-black uppercase tracking-wider hidden sm:inline">{{ $tab['label'] }}</span>
            </button>
        @endforeach
    </div>

    <!-- Alert Success -->
    @if(session()->has('success'))
        <div wire:key="toast-success-{{ time() }}" 
             x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 4000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="fixed bottom-6 right-6 sm:bottom-10 sm:right-10 z-[100] max-w-sm w-full bg-white border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-2xl p-4 flex items-center gap-4 animate-in fade-in duration-300">
            <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-black tracking-widest uppercase text-emerald-600 mb-0.5">Berhasil Disimpan</h4>
                <p class="text-xs font-semibold text-slate-600">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 hover:bg-slate-50 p-1.5 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Alert Error -->
    @if(session()->has('error'))
        <div wire:key="toast-error-{{ time() }}" 
             x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="fixed bottom-6 right-6 sm:bottom-10 sm:right-10 z-[100] max-w-sm w-full bg-white border border-slate-100 shadow-[0_8px_30px_rgb(0,0,0,0.12)] rounded-2xl p-4 flex items-center gap-4 animate-in fade-in duration-300">
            <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-full flex items-center justify-center flex-shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div class="flex-1">
                <h4 class="text-xs font-black tracking-widest uppercase text-rose-600 mb-0.5">Terjadi Kesalahan</h4>
                <p class="text-xs font-semibold text-slate-600">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-slate-600 hover:bg-slate-50 p-1.5 rounded-xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden min-h-[400px]">
        @if($activeTab === 'umum')
            @include('livewire.panitia.tabs-pengaturan.tab-umum')
        @elseif($activeTab === 'home')
            @include('livewire.panitia.tabs-pengaturan.tab-home')
        @elseif($activeTab === 'informasi')
            @include('livewire.panitia.tabs-pengaturan.tab-informasi')
        @elseif($activeTab === 'tema')
            @include('livewire.panitia.tabs-pengaturan.tab-tema')
        @elseif($activeTab === 'akun' && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah']))
            @include('livewire.panitia.tabs-pengaturan.tab-akun')
        @elseif($activeTab === 'backup' && auth()->user()->hasRole('superadmin'))
            @include('livewire.panitia.tabs-pengaturan.tab-backup')
        @endif
    </div>

    <!-- Modals -->
    @include('livewire.panitia.tabs-pengaturan.modals')
</div>
