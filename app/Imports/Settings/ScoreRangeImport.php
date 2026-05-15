<?php

namespace App\Imports\Settings;

use App\Models\ScoreRange;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ScoreRangeImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['min_score'])) continue;
            
            ScoreRange::updateOrCreate(
                ['id' => $row['id']],
                [
                    'name' => $row['name'],
                    'min_score' => $row['min_score'],
                    'max_score' => $row['max_score'],
                    'academic_year_id' => $row['academic_year_id'],
                    'school_info_id' => $row['school_info_id'],
                ]
            );
        }
    }
}
