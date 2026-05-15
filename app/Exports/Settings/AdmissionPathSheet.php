<?php

namespace App\Exports\Settings;

use App\Models\AdmissionPath;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AdmissionPathSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return AdmissionPath::select(
            'id', 'nama', 'kuota_persen', 'dasar_seleksi', 'kuota', 'status',
            'created_at', 'updated_at', 'academic_year_id', 'school_info_id'
        )->get();
    }

    public function title(): string
    {
        return 'Jalur_Pendaftaran';
    }

    public function headings(): array
    {
        return [
            'id', 'nama', 'kuota_persen', 'dasar_seleksi', 'kuota', 'status',
            'created_at', 'updated_at', 'academic_year_id', 'school_info_id'
        ];
    }
}
