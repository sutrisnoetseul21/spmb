<?php

namespace App\Exports\Sheets;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class CabutBerkasSheet implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    protected $schoolId;

    public function __construct($schoolId)
    {
        $this->schoolId = $schoolId;
    }

    public function query()
    {
        $query = Student::query()
            ->with(['admissionPath', 'parent', 'schoolOfOrigin'])
            ->where('status_seleksi', 'withdrawn')
            ->orderBy('updated_at', 'asc');
            
        if ($this->schoolId) {
            $query->where('school_info_id', $this->schoolId);
        }
        
        return $query;
    }

    public function headings(): array
    {
        return [
            'Waktu Cabut Berkas',
            'No. Pendaftaran',
            'Nama Lengkap',
            'Sekolah Asal',
            'Jalur Pendaftaran',
            'NISN',
            'Jenis Kelamin',
            'No. HP',
        ];
    }

    public function map($student): array
    {
        return [
            $student->updated_at ? $student->updated_at->format('d/m/Y H:i:s') : '',
            $student->no_pendaftaran,
            $student->nama_lengkap,
            $student->schoolOfOrigin?->nama,
            $student->admissionPath?->nama,
            $student->nisn ? "'" . $student->nisn : '',
            $student->jenis_kelamin,
            ($student->no_hp ?? $student->no_hp_ortu) ? "'" . ($student->no_hp ?? $student->no_hp_ortu) : '',
        ];
    }

    public function title(): string
    {
        return 'Cabut Berkas';
    }
}
