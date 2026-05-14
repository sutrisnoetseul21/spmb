<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Models\Student;
use App\Models\DistanceMeasurement;
use App\Livewire\Panitia\RekapLaporan;
use App\Models\SchoolInfo;

class MasterBackupExport implements WithMultipleSheets
{
    use Exportable;

    public function sheets(): array
    {
        $schoolId = auth()->user()->school_info_id ?: SchoolInfo::first()?->id;

        // 1. Data Peserta
        $studentIds = Student::where('school_info_id', $schoolId)->pluck('id')->toArray();

        // 2. Data Ukur Jarak
        $measurementIds = DistanceMeasurement::where('school_info_id', $schoolId)->pluck('id')->toArray();

        // 3. Rekap Laporan
        $rekapComponent = new RekapLaporan();
        // Since getReportData uses properties from the Livewire component, we need to ensure they are null or properly initialized
        $rekapComponent->admission_path_id = null;
        $rekapComponent->selected_date = null;
        
        $rekapData = $rekapComponent->getReportData();

        return [
            new ParticipantsExport($studentIds),
            new DistanceMeasurementExport($measurementIds),
            new Sheets\RekapSummarySheet($rekapData['summary'], $rekapData['pathRecaps']),
            new Sheets\RekapDailySheet($rekapData['dailyStats'], $rekapData['paths']),
            new Sheets\RekapDistributionSheet($rekapData['distributionStats']),
        ];
    }
}
