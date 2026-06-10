<?php

namespace App\Exports\Sheets;

use App\Models\PathChangeHistory;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class PindahJalurSheet implements FromQuery, WithHeadings, WithMapping, WithTitle
{
    protected $schoolId;

    public function __construct($schoolId)
    {
        $this->schoolId = $schoolId;
    }

    public function query()
    {
        $query = PathChangeHistory::query()
            ->with(['student', 'oldPath', 'newPath'])
            ->orderBy('created_at', 'asc');
            
        // Assuming PathChangeHistory doesn't have school_info_id, we filter via student
        if ($this->schoolId) {
            $query->whereHas('student', function($q) {
                $q->where('school_info_id', $this->schoolId);
            });
        }
        
        return $query;
    }

    public function headings(): array
    {
        return [
            'Waktu Pindah',
            'No. Pendaftaran',
            'Nama Lengkap',
            'Jalur Lama',
            'Jalur Baru',
            'Keterangan / Alasan',
        ];
    }

    public function map($history): array
    {
        return [
            $history->created_at ? $history->created_at->format('d/m/Y H:i:s') : '',
            $history->student?->no_pendaftaran,
            $history->student?->nama_lengkap,
            $history->oldPath?->nama,
            $history->newPath?->nama,
            $history->reason,
        ];
    }

    public function title(): string
    {
        return 'Pindah Jalur';
    }
}
