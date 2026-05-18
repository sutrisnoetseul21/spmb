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

    <!-- Alert Messages -->
    @if(session()->has('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3">
            <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('error') }}</span>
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
