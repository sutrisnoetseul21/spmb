@php
    $tabs = [
        ['key' => 'pendaftaran', 'step' => '01', 'label' => 'Pendaftaran'],
        ['key' => 'identitas', 'step' => '02', 'label' => 'Identitas'],
        ['key' => 'alamat', 'step' => '03', 'label' => 'Alamat'],
        ['key' => 'orangtua', 'step' => '04', 'label' => 'Orang Tua'],
        ['key' => 'periodik', 'step' => '05', 'label' => 'Periodik'],
        ['key' => 'akademik', 'step' => '06', 'label' => 'Akademik'],
        ['key' => 'berkas', 'step' => '07', 'label' => 'Berkas'],
    ];
    $statusPalette = ['draft'=>'bg-amber-50 text-amber-700 ring-1 ring-amber-200','verified'=>'bg-sky-50 text-sky-700 ring-1 ring-sky-200','accepted'=>'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200','rejected'=>'bg-rose-50 text-rose-700 ring-1 ring-rose-200'];
    $statusLabel = ['draft'=>'Draft','verified'=>'Terverifikasi','accepted'=>'Diterima','rejected'=>'Ditolak'];
    $selectedPath = collect($admissionPaths)->firstWhere('id', $data['admission_path_id'] ?? null)?->nama ?? '-';
    $selectedSchoolOrigin = collect($schoolsOfOrigin)->firstWhere('id', $data['school_of_origin_id'] ?? null)?->nama ?? '-';
    $currentStatus = $data['status_seleksi'] ?? 'draft';
    $fs = 'rounded-[1.5rem] border border-slate-200/80 bg-slate-50/80 p-4';
    $lb = 'mb-2 block text-[10px] font-extrabold uppercase tracking-[0.22em] text-slate-400';
    $ic = 'w-full rounded-[1.1rem] border border-slate-200 bg-white px-4 py-3.5 text-sm font-semibold text-slate-800 transition duration-200 focus:border-slate-900 focus:outline-none focus:ring-4 focus:ring-slate-900/5 disabled:cursor-default disabled:border-slate-200 disabled:bg-white disabled:text-slate-800 disabled:opacity-100';
    $sb = 'inline-flex items-center justify-center rounded-[1.15rem] bg-blue-600 px-8 py-4 text-sm font-black uppercase tracking-[0.18em] text-white transition duration-200 hover:bg-blue-700 hover:shadow-xl hover:shadow-blue-200 active:scale-[0.98]';
@endphp

<div x-data="{ activeTab: @entangle('activeTab'), showPreview: false, previewUrl: '', previewType: '' }" class="mx-auto max-w-6xl px-4 pb-8 sm:px-6 lg:px-0">
    @if (session()->has('success'))
        <div x-data="{ show: true }" 
             x-show="show" 
             x-init="setTimeout(() => show = false, 5000)"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-8"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-8"
             class="fixed right-6 top-24 z-[9999] flex items-center gap-4 rounded-[1.8rem] border border-emerald-100 bg-white p-2 pr-6 shadow-[0_20px_50px_-20px_rgba(16,185,129,0.3)] backdrop-blur-xl">
            <div class="flex h-12 w-12 items-center justify-center rounded-[1.2rem] bg-emerald-500 text-white shadow-lg shadow-emerald-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <div class="flex flex-col">
                <span class="text-[10px] font-black uppercase tracking-[0.2em] text-emerald-500 leading-none mb-1">Berhasil</span>
                <span class="text-sm font-bold text-slate-800 leading-tight">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Summary Header --}}
    <section class="relative mb-5 overflow-hidden rounded-[2rem] border border-white/20 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.18),transparent_32%),linear-gradient(135deg,#0f5bd7,#1497de_58%,#14b8a6)] p-4 text-white shadow-[0_35px_90px_-55px_rgba(20,151,222,0.65)] sm:p-5">
        <div class="relative z-10 grid gap-3 xl:grid-cols-[1.7fr_repeat(3,minmax(0,1fr))]">
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-5 backdrop-blur-sm">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/[0.14] px-3 py-1.5 text-[11px] font-black uppercase tracking-[0.28em] text-white">
                    {{ $readonly ? 'Mode View' : 'Mode Edit' }}
                </div>
                <h2 class="mt-4 text-2xl font-black tracking-tight text-white">{{ $data['nama_lengkap'] ?? 'Peserta Didik' }}</h2>
                <p class="mt-2 text-sm font-medium leading-7 text-blue-50/85">Ringkasan singkat untuk membaca data peserta dengan lebih cepat.</p>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">No Pendaftaran</div>
                <div class="mt-3 text-sm font-extrabold text-white">{{ $data['no_pendaftaran'] ?? '-' }}</div>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">Jalur</div>
                <div class="mt-3 text-sm font-extrabold text-white">{{ $selectedPath }}</div>
            </div>
            <div class="rounded-[1.5rem] border border-white/20 bg-white/[0.10] p-4 backdrop-blur-sm">
                <div class="text-[10px] font-black uppercase tracking-[0.24em] text-blue-100/75">Status</div>
                <div class="mt-3"><span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-black uppercase tracking-[0.2em] {{ $statusPalette[$currentStatus] ?? $statusPalette['draft'] }}">{{ $statusLabel[$currentStatus] ?? ucfirst($currentStatus) }}</span></div>
            </div>
        </div>
    </section>

    {{-- Tab Navigation --}}
    <section class="rounded-[1.75rem] border border-slate-200/80 bg-white/90 p-2.5 shadow-[0_24px_70px_-60px_rgba(15,23,42,0.55)] backdrop-blur sm:p-3">
        <div class="flex gap-2 overflow-x-auto pb-2">
            @foreach($tabs as $tab)
                <button type="button" @click="activeTab = '{{ $tab['key'] }}'" :class="activeTab === '{{ $tab['key'] }}' ? 'border-blue-600 bg-blue-600 text-white shadow-[0_15px_30px_-8px_rgba(37,99,235,0.45)]' : 'border-transparent bg-transparent text-slate-500 hover:bg-slate-50 hover:text-slate-900'" class="group min-w-[120px] flex-1 rounded-[1.25rem] border px-3 py-3 text-left transition duration-200">
                    <div class="flex items-center gap-2">
                        <span :class="activeTab === '{{ $tab['key'] }}' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-500'" class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[10px] font-black tracking-[0.18em]">{{ $tab['step'] }}</span>
                        <div class="min-w-0 text-xs font-black tracking-tight">{{ $tab['label'] }}</div>
                    </div>
                </button>
            @endforeach
        </div>
    </section>

    {{-- Tab Content --}}
    <section class="mt-6 rounded-[2rem] border border-slate-200/70 bg-white p-4 shadow-[0_26px_80px_-62px_rgba(15,23,42,0.45)] sm:p-6 lg:p-8">
        @include('livewire.v2-tabs.tab-pendaftaran', compact('fs','lb','ic','sb','selectedSchoolOrigin'))
        @include('livewire.v2-tabs.tab-identitas', compact('fs','lb','ic','sb'))
        @include('livewire.v2-tabs.tab-alamat', compact('fs','lb','ic','sb'))
        @include('livewire.v2-tabs.tab-orangtua', compact('fs','lb','ic','sb'))
        @include('livewire.v2-tabs.tab-periodik', compact('fs','lb','ic','sb'))
        @include('livewire.v2-tabs.tab-akademik', compact('fs','lb','ic','sb'))
        @include('livewire.v2-tabs.tab-berkas', compact('fs','lb','ic','sb'))
    </section>

    <!-- Preview Modal -->
    <div x-show="showPreview" 
         class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-slate-900/90 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-cloak>
        <div class="bg-white w-full max-w-5xl h-[90vh] rounded-3xl shadow-2xl overflow-hidden flex flex-col relative" @click.away="showPreview = false">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-white shrink-0">
                <h3 class="text-sm font-black text-slate-900 uppercase tracking-tight">Pratinjau Dokumen</h3>
                <button @click="showPreview = false" class="p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-xl transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="flex-1 bg-slate-50 overflow-auto flex items-center justify-center p-4">
                <template x-if="previewType === 'image'">
                    <img :src="previewUrl" class="max-w-full max-h-full object-contain rounded-lg shadow-lg">
                </template>
                <template x-if="previewType === 'pdf'">
                    <iframe :src="previewUrl" class="w-full h-full rounded-lg border-0 bg-white" frameborder="0"></iframe>
                </template>
            </div>
            <div class="p-4 bg-white border-t border-slate-100 flex justify-end shrink-0">
                <a :href="previewUrl" target="_blank" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    Buka di Tab Baru
                </a>
            </div>
        </div>
    </div>
</div>
