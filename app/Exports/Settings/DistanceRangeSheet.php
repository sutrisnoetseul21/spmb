<?php

namespace App\Exports\Settings;

use App\Models\DistanceRange;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DistanceRangeSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return DistanceRange::select(
            'id', 'name', 'min_distance', 'max_distance', 'created_at', 'updated_at', 'academic_year_id', 'school_info_id'
        )->get();
    }

    public function title(): string
    {
        return 'Range_Jarak_Zonasi';
    }

    public function headings(): array
    {
        return ['id', 'name', 'min_distance', 'max_distance', 'created_at', 'updated_at', 'academic_year_id', 'school_info_id'];
    }
}
