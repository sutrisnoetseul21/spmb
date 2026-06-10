<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SpmbExport implements WithMultipleSheets
{
    use Exportable;

    protected $schoolId;

    public function __construct($schoolId)
    {
        $this->schoolId = $schoolId;
    }

    public function sheets(): array
    {
        return [
            new Sheets\RekapitulasiSheet($this->schoolId),
            new Sheets\CalonSiswaSheet($this->schoolId),
            new Sheets\CabutBerkasSheet($this->schoolId),
            new Sheets\PindahJalurSheet($this->schoolId),
            new Sheets\StatistikPengumumanSheet($this->schoolId),
            new Sheets\RincianPengumumanSheet($this->schoolId),
        ];
    }
}
