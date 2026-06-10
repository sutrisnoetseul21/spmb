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

class StatistikPengumumanSheet implements FromArray, WithTitle, WithStyles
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

        $paths = AdmissionPath::query()
            ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
            ->orderBy('urutan', 'asc')
            ->get();

        $data = [
            ['STATISTIK PENDAFTARAN PER JALUR'],
            [''],
            ['NO', 'JALUR PENDAFTARAN', 'PENDAFTAR', 'DITERIMA', 'DITOLAK', 'CABUT BERKAS', 'TOTAL'],
        ];

        $totalPendaftar = 0;
        $totalAccepted = 0;
        $totalRejected = 0;
        $totalWithdrawn = 0;

        foreach ($paths as $index => $path) {
            $studentsQuery = Student::query()
                ->where('admission_path_id', $path->id)
                ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
                ->when(!empty($allowedDates), fn($q) => $q->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates));

            $pendaftarCount = (clone $studentsQuery)->whereNotIn('status_seleksi', ['draft', 'withdrawn'])->count();
            $acceptedCount = (clone $studentsQuery)->where('status_seleksi', 'accepted')->count();
            $rejectedCount = (clone $studentsQuery)->where('status_seleksi', 'rejected')->count();
            $withdrawnCount = (clone $studentsQuery)->where('status_seleksi', 'withdrawn')->count();
            $totalPath = $acceptedCount + $rejectedCount + $withdrawnCount;

            $data[] = [
                $index + 1,
                $path->nama,
                $pendaftarCount,
                $acceptedCount,
                $rejectedCount,
                $withdrawnCount,
                $totalPath,
            ];

            $totalPendaftar += $pendaftarCount;
            $totalAccepted += $acceptedCount;
            $totalRejected += $rejectedCount;
            $totalWithdrawn += $withdrawnCount;
        }

        $data[] = [
            '',
            'TOTAL KESELURUHAN',
            $totalPendaftar,
            $totalAccepted,
            $totalRejected,
            $totalWithdrawn,
            $totalAccepted + $totalRejected + $totalWithdrawn,
        ];

        return $data;
    }

    public function title(): string
    {
        return 'Statistik Pengumuman';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            3 => ['font' => ['bold' => true]],
        ];
    }
}
