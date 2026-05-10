<x-filament-panels::page>
    @if(!$activeYear)
        <div class="p-4 bg-warning-50 text-warning-800 rounded-xl ring-1 ring-warning-200">
            <p>Silakan aktifkan Tahun Pelajaran terlebih dahulu di menu Tahun Pelajaran.</p>
        </div>
    @elseif(!$schedule)
        <div class="p-12 bg-white dark:bg-gray-900 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 text-center">
            <x-filament::icon
                icon="heroicon-o-calendar"
                class="mx-auto h-12 w-12 text-gray-400"
            />
            <h2 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">Belum ada Jadwal SPMB</h2>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Silakan buat jadwal untuk Tahun Pelajaran <span class="font-bold">{{ $activeYear->nama }}</span></p>
        </div>
    @else
        <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10 overflow-hidden">
            <div class="p-6 border-b border-gray-200 dark:border-white/10 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white">Jadwal & Waktu Pelaksanaan</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tahun Pelajaran <span class="font-bold text-primary-600">{{ $activeYear->nama }}</span></p>
                </div>
                <div>
                    @if($schedule->is_aktif)
                        <span class="inline-flex items-center rounded-md bg-success-50 px-2 py-1 text-xs font-medium text-success-700 ring-1 ring-inset ring-success-600/20">Aktif</span>
                    @else
                        <span class="inline-flex items-center rounded-md bg-danger-50 px-2 py-1 text-xs font-medium text-danger-700 ring-1 ring-inset ring-danger-600/20">Non-Aktif</span>
                    @endif
                </div>
            </div>
            
            <div class="divide-y divide-gray-200 dark:divide-white/10">
                @php
                    $formatDate = fn($d) => $d ? \Carbon\Carbon::parse($d)->translatedFormat('d F Y') : '-';
                @endphp
                
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2 mt-1">
                        <x-filament::icon icon="heroicon-m-document-text" class="w-5 h-5 text-primary-500" />
                        Pendaftaran
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        @php
                            $regDates = collect([$schedule->tgl_pendaftaran_1, $schedule->tgl_pendaftaran_2, $schedule->tgl_pendaftaran_3, $schedule->tgl_pendaftaran_4])->filter();
                            if ($regDates->isNotEmpty()) {
                                $months = $regDates->map(fn($d) => $d->format('m-Y'))->unique();
                                if ($months->count() === 1) {
                                    $days = $regDates->map(fn($d) => $d->format('j'));
                                    $lastDay = $days->pop();
                                    echo ($days->isNotEmpty() ? $days->implode(', ') . ' dan ' : '') . $lastDay . ' ' . $regDates->first()->translatedFormat('F Y');
                                } else {
                                    echo $regDates->map(fn($d) => $d->translatedFormat('d F Y'))->implode(', ');
                                }
                            } else {
                                echo '-';
                            }
                        @endphp
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2 mt-1">
                        <x-filament::icon icon="heroicon-m-map-pin" class="w-5 h-5 text-primary-500" />
                        Jadwal Ukur Jarak
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        @php
                            $distDates = collect([$schedule->tgl_ukur_jarak_1, $schedule->tgl_ukur_jarak_2])->filter();
                            if ($distDates->isNotEmpty()) {
                                $months = $distDates->map(fn($d) => $d->format('m-Y'))->unique();
                                if ($months->count() === 1) {
                                    $days = $distDates->map(fn($d) => $d->format('j'));
                                    $lastDay = $days->pop();
                                    echo ($days->isNotEmpty() ? $days->implode(', ') . ' dan ' : '') . $lastDay . ' ' . $distDates->first()->translatedFormat('F Y');
                                } else {
                                    echo $distDates->map(fn($d) => $d->translatedFormat('d F Y'))->implode(', ');
                                }
                            } else {
                                echo '-';
                            }
                        @endphp
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2 mt-1">
                        <x-filament::icon icon="heroicon-m-clipboard-document-check" class="w-5 h-5 text-primary-500" />
                        Analisis & Pengesahan
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        {{ $formatDate($schedule->tgl_analisis_mulai) }} <span class="text-gray-400 mx-2">s/d</span> {{ $formatDate($schedule->tgl_analisis_selesai) }}
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2 mt-1">
                        <x-filament::icon icon="heroicon-m-megaphone" class="w-5 h-5 text-primary-500" />
                        Pengumuman Hasil
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        {{ $formatDate($schedule->tgl_pengumuman) }}
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-start hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2 mt-1">
                        <x-filament::icon icon="heroicon-m-identification" class="w-5 h-5 text-primary-500" />
                        Daftar Ulang
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        @php
                            $reRegDates = collect([$schedule->tgl_daftar_ulang_1, $schedule->tgl_daftar_ulang_2])->filter();
                            if ($reRegDates->isNotEmpty()) {
                                $months = $reRegDates->map(fn($d) => $d->format('m-Y'))->unique();
                                if ($months->count() === 1) {
                                    $days = $reRegDates->map(fn($d) => $d->format('j'));
                                    $lastDay = $days->pop();
                                    echo ($days->isNotEmpty() ? $days->implode(', ') . ' dan ' : '') . $lastDay . ' ' . $reRegDates->first()->translatedFormat('F Y');
                                } else {
                                    echo $reRegDates->map(fn($d) => $d->translatedFormat('d F Y'))->implode(', ');
                                }
                            } else {
                                echo '-';
                            }
                        @endphp
                    </div>
                </div>

                <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-center hover:bg-gray-50 dark:hover:bg-white/5 transition">
                    <div class="font-medium text-gray-900 dark:text-white flex items-center gap-2">
                        <x-filament::icon icon="heroicon-m-academic-cap" class="w-5 h-5 text-primary-500" />
                        Awal Tahun Pelajaran
                    </div>
                    <div class="md:col-span-2 text-gray-700 dark:text-gray-300 font-medium">
                        {{ $formatDate($schedule->tgl_awal_tahun) }}
                    </div>
                </div>
            </div>
            
            @if($schedule->keterangan)
            <div class="p-6 bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10">
                <div class="text-sm text-gray-600 dark:text-gray-400">
                    <strong class="text-gray-900 dark:text-white">Catatan:</strong> {{ $schedule->keterangan }}
                </div>
            </div>
            @endif
        </div>
    @endif
</x-filament-panels::page>
