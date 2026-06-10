<?php

namespace App\Exports\Sheets;

use App\Models\AdmissionPath;
use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\PpdbSchedule;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapitulasiSheet implements FromArray, WithTitle, WithStyles
{
    protected $schoolId;

    public function __construct($schoolId)
    {
        $this->schoolId = $schoolId;
    }

    public function array(): array
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schedule = PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->whereNull('school_info_id')
            ->first();

        $allowedDates = collect([
            $schedule?->tgl_pendaftaran_1?->toDateString(),
            $schedule?->tgl_pendaftaran_2?->toDateString(),
            $schedule?->tgl_pendaftaran_3?->toDateString(),
            $schedule?->tgl_pendaftaran_4?->toDateString(),
        ])->filter()->values()->all();

        $baseQuery = Student::query()
            ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
            ->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates);

        $totalPendaftar = $baseQuery->count();

        $paths = AdmissionPath::query()
            ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
            ->orderBy('urutan', 'asc')
            ->get();

        $data = [
            ['REKAPITULASI PENDAFTARAN'],
            [''],
            ['Total Pendaftar Keseluruhan', $totalPendaftar],
            [''],
            ['Rekapitulasi Per Jalur'],
            ['Jalur Pendaftaran', 'Jumlah Pendaftar']
        ];

        foreach ($paths as $path) {
            $count = (clone $baseQuery)->where('admission_path_id', $path->id)->count();
            $data[] = [$path->nama, $count];
        }

        return $data;
    }

    public function title(): string
    {
        return 'Rekapitulasi';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            5 => ['font' => ['bold' => true]],
            6 => ['font' => ['bold' => true], 'borders' => ['bottom' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]]],
        ];
    }
}
