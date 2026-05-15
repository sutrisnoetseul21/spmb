<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use App\Exports\Settings\AppSettingSheet;
use App\Exports\Settings\SchoolInfoSheet;
use App\Exports\Settings\AcademicYearSheet;
use App\Exports\Settings\AdmissionPathSheet;
use App\Exports\Settings\PpdbScheduleSheet;
use App\Exports\Settings\DistanceRangeSheet;
use App\Exports\Settings\ScoreRangeSheet;

class FullSettingsExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new AppSettingSheet(),
            new SchoolInfoSheet(),
            new AcademicYearSheet(),
            new AdmissionPathSheet(),
            new PpdbScheduleSheet(),
            new DistanceRangeSheet(),
            new ScoreRangeSheet(),
        ];
    }
}
