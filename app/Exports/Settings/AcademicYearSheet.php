<?php

namespace App\Exports\Settings;

use App\Models\AcademicYear;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AcademicYearSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return AcademicYear::select('id', 'nama', 'tahun_mulai', 'tahun_selesai', 'is_aktif', 'created_at', 'updated_at')->get();
    }

    public function title(): string
    {
        return 'Tahun_Pelajaran';
    }

    public function headings(): array
    {
        return ['id', 'nama', 'tahun_mulai', 'tahun_selesai', 'is_aktif', 'created_at', 'updated_at'];
    }
}
