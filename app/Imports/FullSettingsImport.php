<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Imports\Settings\AppSettingImport;
use App\Imports\Settings\SchoolInfoImport;
use App\Imports\Settings\AcademicYearImport;
use App\Imports\Settings\AdmissionPathImport;
use App\Imports\Settings\PpdbScheduleImport;
use App\Imports\Settings\DistanceRangeImport;
use App\Imports\Settings\ScoreRangeImport;

class FullSettingsImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Settings' => new AppSettingImport(),
            'Profil_Sekolah' => new SchoolInfoImport(),
            'Tahun_Pelajaran' => new AcademicYearImport(),
            'Jalur_Pendaftaran' => new AdmissionPathImport(),
            'Jadwal_SPMB' => new PpdbScheduleImport(),
            'Range_Jarak_Zonasi' => new DistanceRangeImport(),
            'Range_Nilai_Prestasi' => new ScoreRangeImport(),
        ];
    }
}
