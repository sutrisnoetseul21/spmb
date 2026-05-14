<?php

namespace App\Exports;

use App\Models\DistanceMeasurement;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;

class DistanceMeasurementExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $measurementIds;

    public function __construct(array $measurementIds = null)
    {
        $this->measurementIds = $measurementIds;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        $query = DistanceMeasurement::with(['schoolOfOrigin', 'creator']);
        
        if ($this->measurementIds !== null) {
            $query->whereIn('id', $this->measurementIds);
        }
        
        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Kode Registrasi',
            'Nama Lengkap',
            'NISN',
            'NIK',
            'Asal Sekolah',
            'Jarak (Meter)',
            'Status Terpakai',
            'Dibuat Oleh',
            'Tanggal Input'
        ];
    }

    public function map($measurement): array
    {
        return [
            $measurement->registration_code,
            $measurement->nama_lengkap,
            $measurement->nisn ? "'" . $measurement->nisn : '',
            $measurement->nik ? "'" . $measurement->nik : '',
            $measurement->schoolOfOrigin?->nama ?? '-',
            $measurement->jarak_meter,
            $measurement->is_used ? 'Ya' : 'Belum',
            $measurement->creator?->name ?? '-',
            $measurement->created_at ? $measurement->created_at->format('d/m/Y H:i') : '-',
        ];
    }

    public function title(): string
    {
        return 'Data Ukur Jarak';
    }
}
