<div class="relative min-h-[600px]">
    @if(!$hasPermission)
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden p-12 text-center space-y-8 animate-in fade-in zoom-in duration-500">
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
                    Mohon maaf, akun Anda tidak memiliki izin untuk mengakses fitur <span class="text-rose-600 font-black tracking-widest uppercase text-xs px-2 py-1 bg-rose-50 rounded-lg">Pengaturan SPMB</span>. 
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
<div class="space-y-6">
    <!-- Tab Navigation -->
    <div class="bg-white p-2 rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 flex flex-wrap gap-2 sticky top-20 z-40 backdrop-blur-md bg-white/90">
        @php
            $tabs = [
                ['id' => 'informasi', 'label' => 'Profil Sekolah', 'icon' => '🏫'],
                ['id' => 'sistem', 'label' => 'Penomoran', 'icon' => '🛠️'],
                ['id' => 'jadwal', 'label' => 'Jadwal SPMB', 'icon' => '📅'],
                ['id' => 'jalur', 'label' => 'Jalur & Kuota', 'icon' => '🎯'],
                ['id' => 'seleksi', 'label' => 'Range dan Bobot', 'icon' => '⚙️'],
                ['id' => 'sekolah_asal', 'label' => 'Sekolah Asal', 'icon' => '🏢'],
                ['id' => 'pengumuman', 'label' => 'Pengumuman', 'icon' => '📢'],
                ['id' => 'dashboard_siswa', 'label' => 'Dashboard Siswa', 'icon' => '👨‍🎓'],
                ['id' => 'tab_baru', 'label' => 'Fitur Baru', 'icon' => '🚀'],
            ];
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
        <div class="p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('success') }}</span>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex items-center gap-3 animate-in fade-in slide-in-from-top-2 duration-500">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
            <span class="text-xs font-bold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Content Sections -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 overflow-hidden">
        @if($activeTab === 'informasi')
            @include('livewire.panitia.partials.tab-informasi')
        @elseif($activeTab === 'sistem')
            @include('livewire.panitia.partials.tab-sistem')
        @elseif($activeTab === 'jadwal')
            @include('livewire.panitia.partials.tab-jadwal')
        @elseif($activeTab === 'jalur')
            @include('livewire.panitia.partials.tab-jalur')
        @elseif($activeTab === 'seleksi')
            @include('livewire.panitia.partials.tab-seleksi')
        @elseif($activeTab === 'sekolah_asal')
            @include('livewire.panitia.partials.tab-sekolah-asal')
        @elseif($activeTab === 'pengumuman')
            @include('livewire.panitia.partials.tab-pengumuman')
        @elseif($activeTab === 'dashboard_siswa')
            @include('livewire.panitia.partials.tab-dashboard-siswa')
        @elseif($activeTab === 'tab_baru')
            @include('livewire.panitia.partials.tab-fitur')
        @endif
    </div>

    @include('livewire.panitia.partials.modals')
</div>
@endif
</div>
