<x-filament-widgets::widget>
    @php
        $school = $this->getSchool();
        $year = $this->getAcademicYear();
    @endphp

    <div class="p-6 bg-gradient-to-r from-amber-500 to-orange-600 rounded-xl shadow-lg text-white">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="text-center md:text-left">
                <h2 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}!</h2>
                <p class="text-amber-100 mt-1">
                    @if($school)
                        Sistem PPDB Online <strong>{{ $school->nama_sekolah }}</strong> ({{ $school->npsn }})
                    @else
                        Panel Kendali Pusat (Superadmin)
                    @endif
                </p>
            </div>
            
            <div class="flex items-center gap-3 bg-white/20 px-4 py-2 rounded-lg backdrop-blur-sm border border-white/30">
                <div class="text-right">
                    <p class="text-xs uppercase tracking-wider text-amber-100 font-semibold">Tahun Pelajaran Aktif</p>
                    <p class="text-lg font-bold leading-tight">{{ $year ? $year->nama : 'Belum Diatur' }}</p>
                </div>
                <div class="p-2 bg-white/20 rounded-md">
                    <x-heroicon-o-calendar class="w-6 h-6" />
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
