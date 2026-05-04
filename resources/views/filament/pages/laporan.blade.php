<x-filament-panels::page>
    <div class="flex flex-wrap gap-4 mb-6">
        @php
            $user = auth()->user();
            $isSuperAdmin = $user->school_info_id === null;
            $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        @endphp

        @if($isSuperAdmin)
        <div style="min-width: 240px;">
            <x-filament::input.wrapper label="Sekolah Tujuan">
                <x-filament::input.select wire:model.live="school_info_id">
                    <option value="">Semua Sekolah</option>
                    @foreach(\App\Models\SchoolInfo::orderBy('nama_sekolah')->get() as $school)
                        <option value="{{ $school->id }}">{{ $school->nama_sekolah }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
        @endif

        <div style="min-width: 220px;">
            <x-filament::input.wrapper label="Jalur Pendaftaran">
                <x-filament::input.select wire:model.live="admission_path_id">
                    <option value="">Semua Jalur</option>
                    @php
                        $selectedSchoolId = $isSuperAdmin ? $this->school_info_id : $user->school_info_id;
                        $query = \App\Models\AdmissionPath::where('status', true);
                        if ($selectedSchoolId) {
                            $query->where('school_info_id', $selectedSchoolId);
                        }
                        if ($activeYear) {
                            $query->where('academic_year_id', $activeYear->id);
                        }
                        $availablePaths = $query->get();
                    @endphp
                    @foreach($availablePaths as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>

        <div style="min-width: 220px;">
            <x-filament::input.wrapper label="Filter Tanggal">
                <x-filament::input.select wire:model.live="selected_date">
                    <option value="">Semua Tanggal (Rekapitulasi)</option>
                    @foreach($availableDates as $val => $label)
                        <option value="{{ $val }}">{{ $label }}</option>
                    @endforeach
                </x-filament::input.select>
            </x-filament::input.wrapper>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6">
        <x-filament::card>
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold tracking-tight text-gray-950 dark:text-white">
                        Total Seluruh Pendaftar
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        @if($this->school_info_id)
                            Akumulasi pendaftar di {{ \App\Models\SchoolInfo::find($this->school_info_id)?->nama_sekolah }}
                        @else
                            Akumulasi pendaftar dari semua sekolah
                        @endif
                    </p>
                </div>
                <div class="text-4xl font-bold text-primary-600">
                    {{ $totalPendaftar }}
                </div>
            </div>
        </x-filament::card>

        <x-filament::card>
            <h2 class="text-lg font-bold tracking-tight text-gray-950 dark:text-white mb-4">
                Statistik Pendaftaran Harian Per Jalur
            </h2>
            
            <div class="overflow-x-auto border rounded-lg border-gray-200 dark:border-white/10">
                <table class="w-full text-left divide-y divide-gray-200 dark:divide-white/10">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-white/5">
                            <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white">Urutan</th>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white">Tanggal</th>
                            @foreach($paths as $path)
                                <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white text-center">{{ $path->nama }}</th>
                            @endforeach
                            <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">Total Hari Ini</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                        @forelse($dailyStats as $stat)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                    <span class="inline-flex items-center rounded-md bg-primary-50 px-2 py-1 text-xs font-medium text-primary-700 ring-1 ring-inset ring-primary-700/10 dark:bg-primary-400/10 dark:text-primary-400 dark:ring-primary-400/20">
                                        {{ $stat['hari'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                    {{ $stat['tanggal'] }}
                                </td>
                                @foreach($paths as $path)
                                    <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 text-center">
                                        {{ $stat['paths'][$path->id] }}
                                    </td>
                                @endforeach
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 text-right font-bold">
                                    {{ $stat['total_hari_ini'] }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($paths) + 3 }}" class="px-4 py-8 text-sm text-gray-500 dark:text-gray-400 text-center">
                                    Belum ada data pendaftaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::card>

        <!-- Ranges Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pathStats as $pathData)
                <x-filament::card>
                    <h2 class="text-lg font-bold tracking-tight text-gray-950 dark:text-white mb-4">
                        Laporan PPDB Jalur {{ $pathData['path']->nama }}
                    </h2>
                    <div class="overflow-x-auto border rounded-lg border-gray-200 dark:border-white/10">
                        <table class="w-full text-left divide-y divide-gray-200 dark:divide-white/10">
                            <thead>
                                <tr class="bg-gray-50 dark:bg-white/5">
                                    <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white">
                                        @if($pathData['type'] === 'jarak')
                                            Range Jarak
                                        @elseif($pathData['type'] === 'nilai')
                                            Range Nilai
                                        @else
                                            Keterangan
                                        @endif
                                    </th>
                                    <th class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-white/10">
                                @forelse($pathData['stats'] as $stat)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                            {{ $stat['name'] }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300 text-right font-bold">
                                            {{ $stat['count'] }} Siswa
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-4 text-sm text-gray-500 dark:text-gray-400 text-center">
                                            Belum ada konfigurasi range.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </x-filament::card>
            @endforeach
        </div>
    </div>
</x-filament-panels::page>
