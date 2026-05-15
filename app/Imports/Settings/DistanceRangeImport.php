<?php

namespace App\Imports\Settings;

use App\Models\DistanceRange;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DistanceRangeImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (!isset($row['min_distance'])) continue;
            
            DistanceRange::updateOrCreate(
                ['id' => $row['id']],
                [
                    'name' => $row['name'],
                    'min_distance' => $row['min_distance'],
                    'max_distance' => $row['max_distance'],
                    'academic_year_id' => $row['academic_year_id'],
                    'school_info_id' => $row['school_info_id'],
                ]
            );
        }
    }
}
