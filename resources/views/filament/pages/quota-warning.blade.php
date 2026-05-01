@php
    $user = auth()->user();
    $school = $user?->school_info_id
        ? \App\Models\SchoolInfo::find($user->school_info_id)
        : \App\Models\SchoolInfo::first();
    $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

    $dayaTampung = $school?->daya_tampung ?? 0;

    $totalKuota = \App\Models\AdmissionPath::where('school_info_id', $school?->id)
        ->where('academic_year_id', $activeYear?->id)
        ->sum('kuota');

    $isOver = $totalKuota > $dayaTampung;
    $selisihKuota = max($totalKuota - $dayaTampung, 0);
@endphp

<div class="mb-4 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm">
    <div class="flex items-center gap-2">
        <span class="font-semibold text-gray-700 dark:text-gray-200">Daya Tampung:</span>
        <span class="inline-flex items-center rounded-lg bg-warning-50 px-2.5 py-1 font-bold text-warning-700 ring-1 ring-warning-200 dark:bg-warning-500/10 dark:text-warning-300 dark:ring-warning-500/20">
            {{ number_format($dayaTampung) }}
        </span>
    </div>

    <div class="flex items-center gap-2">
        <span class="font-semibold text-gray-700 dark:text-gray-200">Total Kuota Jalur:</span>
        <span @class([
            'inline-flex items-center rounded-lg px-2.5 py-1 font-bold ring-1',
            'bg-primary-50 text-primary-700 ring-primary-200 dark:bg-primary-500/10 dark:text-primary-300 dark:ring-primary-500/20' => !$isOver,
            'bg-danger-50 text-danger-700 ring-danger-200 dark:bg-danger-500/10 dark:text-danger-300 dark:ring-danger-500/20' => $isOver,
        ])>
            {{ number_format($totalKuota) }}
        </span>
    </div>

    @if($isOver)
        <div class="inline-flex items-center gap-1.5 rounded-lg bg-danger-50 px-3 py-1.5 text-xs font-semibold text-danger-700 ring-1 ring-danger-200 dark:bg-danger-500/10 dark:text-danger-300 dark:ring-danger-500/20">
            <span class="flex h-4 w-4 items-center justify-center">
                <x-heroicon-m-exclamation-triangle class="h-4 w-4" />
            </span>
            <span>Kuota Melebihi Daya Tampung {{ number_format($selisihKuota) }} Siswa</span>
        </div>
    @endif
</div>
