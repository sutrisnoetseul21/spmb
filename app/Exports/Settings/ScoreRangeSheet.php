<?php

namespace App\Exports\Settings;

use App\Models\ScoreRange;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ScoreRangeSheet implements FromCollection, WithTitle, WithHeadings
{
    public function collection()
    {
        return ScoreRange::select(
            'id', 'name', 'min_score', 'max_score', 'created_at', 'updated_at', 'academic_year_id', 'school_info_id'
        )->get();
    }

    public function title(): string
    {
        return 'Range_Nilai_Prestasi';
    }

    public function headings(): array
    {
        return ['id', 'name', 'min_score', 'max_score', 'created_at', 'updated_at', 'academic_year_id', 'school_info_id'];
    }
}
