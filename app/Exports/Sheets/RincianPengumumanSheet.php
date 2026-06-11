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

class RincianPengumumanSheet implements FromArray, WithTitle, WithStyles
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

        $maxPrestasiQuery = Student::query()
            ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
            ->when(!empty($allowedDates), fn($q) => $q->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates))
            ->whereIn('status_seleksi', ['accepted', 'rejected'])
            ->withCount('achievements')
            ->orderByDesc('achievements_count')
            ->first();

        $maxPrestasi = $maxPrestasiQuery ? $maxPrestasiQuery->achievements_count : 0;

        $headers = [
            'NO', 'NO. DAFTAR', 'NAMA LENGKAP', 'JENIS KELAMIN', 'ASAL SEKOLAH', 'JALUR PENDAFTARAN', 
            'JARAK (m)', 'SHTKA', 'SKHNR'
        ];

        for ($i = 1; $i <= $maxPrestasi; $i++) {
            $headers[] = "NAMA PIAGAM $i";
            $headers[] = "TINGKAT $i";
            $headers[] = "JUARA $i";
            $headers[] = "SKOR $i";
        }

        $headers[] = 'TOTAL PRESTASI';
        $headers[] = 'NPA';
        $headers[] = 'KIP/PKH';
        $headers[] = 'STATUS';

        $data = [
            ['RINCIAN HASIL SELEKSI'],
            [''],
            $headers,
        ];

        $globalIndex = 1;

        foreach ($paths as $path) {
            $studentsQuery = Student::query()
                ->with(['grade', 'schoolInfo', 'admissionPath', 'schoolOfOrigin', 'achievements'])
                ->where('admission_path_id', $path->id)
                ->when($this->schoolId, fn ($query) => $query->where('school_info_id', $this->schoolId))
                ->when(!empty($allowedDates), fn($q) => $q->whereIn(DB::raw('DATE(tanggal_mendaftar)'), $allowedDates));

            $listQuery = (clone $studentsQuery)->whereIn('status_seleksi', ['accepted', 'rejected']);

            if ($path->dasar_seleksi === 'nilai') {
                $listQuery->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                          ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                          ->orderBy('students.tanggal_lahir', 'ASC')
                          ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                          ->orderBy('students.created_at', 'ASC')
                          ->select('students.*');
            } else {
                $listQuery->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                          ->orderByRaw('students.jarak_sekolah_meter IS NULL ASC, students.jarak_sekolah_meter ASC')
                          ->orderBy('students.tanggal_lahir', 'ASC')
                          ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                          ->orderBy('students.created_at', 'ASC')
                          ->select('students.*');
            }

            $listStudents = $listQuery->get();

            $pathNameLower = strtolower($path->nama);
            $isAfirmasi = str_contains($pathNameLower, 'afirmasi');
            $isPrestasi = str_contains($pathNameLower, 'prestasi');

            foreach ($listStudents as $student) {
                
                $shtka = '-';
                $rapor = '-';
                $prestasi = '-';
                $npa = '-';
                
                if ($student->grade) {
                    $shtka = number_format((float)($student->grade->nilai_tka_mtk + $student->grade->nilai_tka_bindo) / 2, 2);
                    $rapor = $student->grade->rata_rata_rapor ?? '-';
                    $prestasi = $student->grade->skor_prestasi ?? '-';
                    $npa = $student->grade->skor_akhir ?? '-';
                }

                $jarak = $student->jarak_sekolah_meter ? number_format($student->jarak_sekolah_meter, 0, ',', '.') : '-';
                $kip = $student->punya_kip ? 'Ada' : 'Tidak';
                
                $status = $student->status_seleksi === 'accepted' ? 'Diterima' : 'Tidak Diterima';

                $row = [
                    $globalIndex++,
                    $student->no_pendaftaran,
                    strtoupper($student->nama_lengkap),
                    $student->jenis_kelamin,
                    $student->schoolOfOrigin?->nama ?? '-',
                    $path->nama,
                    $jarak,
                    $shtka,
                    $rapor,
                ];

                $achievements = $student->achievements;
                for ($i = 0; $i < $maxPrestasi; $i++) {
                    if (isset($achievements[$i])) {
                        $row[] = $achievements[$i]->nama_lomba ?? '-';
                        $row[] = $achievements[$i]->tingkat ?? '-';
                        $row[] = $achievements[$i]->peringkat ?? '-';
                        $row[] = $achievements[$i]->skor ?? '-';
                    } else {
                        $row[] = '-';
                        $row[] = '-';
                        $row[] = '-';
                        $row[] = '-';
                    }
                }

                $row[] = $prestasi;
                $row[] = $npa;
                $row[] = $kip;
                $row[] = $status;

                $data[] = $row;
            }
        }

        return $data;
    }

    public function title(): string
    {
        return 'Rincian Pengumuman';
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            3 => ['font' => ['bold' => true]],
        ];
    }
}
