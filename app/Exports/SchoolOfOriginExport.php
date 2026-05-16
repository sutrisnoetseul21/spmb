<?php

namespace App\Exports;

use App\Models\SchoolOfOrigin;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SchoolOfOriginExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $schoolInfoId;

    public function __construct($schoolInfoId = null)
    {
        $this->schoolInfoId = $schoolInfoId;
    }

    public function collection()
    {
        $query = SchoolOfOrigin::query();

        if ($this->schoolInfoId === -1) {
            // Return empty collection for template
            return collect();
        }

        if ($this->schoolInfoId) {
            $query->where('school_info_id', $this->schoolInfoId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Nama Sekolah',
            'NPSN',
            'Alamat',
            'Kecamatan',
            'Kabupaten/Kota'
        ];
    }

    public function map($school): array
    {
        return [
            $school->nama,
            $school->npsn,
            $school->alamat,
            $school->kecamatan,
            $school->kabupaten_kota,
        ];
    }
}
