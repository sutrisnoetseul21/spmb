<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolInfo;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AnnouncementPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $schoolId = $user?->school_info_id ?: $request->integer('school_info_id');
        
        if (!$schoolId) {
            $schoolId = SchoolInfo::first()?->id;
        }
        $selectedStatus = $request->string('status')->toString() ?: 'accepted';
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $paths = AdmissionPath::query()
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->when($activeYear, fn ($query) => $query->where('academic_year_id', $activeYear->id))
            ->orderBy('urutan', 'asc')
            ->get();

        abort_if($paths->isEmpty(), 404);

        $totalKuota = 0;
        $totalPendaftar = 0;
        $totalAccepted = 0;
        $totalRejected = 0;
        $totalWithdrawn = Student::where('status_seleksi', 'withdrawn')
            ->when($schoolId, fn ($q) => $q->where('school_info_id', $schoolId))
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
            ->count();

        // Fetch official announcement date from schedule
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->whereNull('school_info_id') // Global schedule
            ->first();
            
        $allowedDates = [];
        if ($schedule) {
            if ($schedule->tgl_pendaftaran_1) $allowedDates[] = $schedule->tgl_pendaftaran_1->toDateString();
            if ($schedule->tgl_pendaftaran_2) $allowedDates[] = $schedule->tgl_pendaftaran_2->toDateString();
            if ($schedule->tgl_pendaftaran_3) $allowedDates[] = $schedule->tgl_pendaftaran_3->toDateString();
            if ($schedule->tgl_pendaftaran_4) $allowedDates[] = $schedule->tgl_pendaftaran_4->toDateString();
        }
        
        $tanggalPengumuman = $schedule?->tgl_pengumuman 
            ? \Carbon\Carbon::parse($schedule->tgl_pengumuman)->locale('id')->translatedFormat('d F Y')
            : \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y');

        $pathReports = $paths->map(function (AdmissionPath $path) use (
            &$totalKuota,
            &$totalPendaftar,
            &$totalAccepted,
            &$totalRejected,
            $allowedDates
        ) {
            $studentsQuery = Student::query()
                ->with(['grade', 'schoolInfo', 'admissionPath', 'schoolOfOrigin'])
                ->where('admission_path_id', $path->id)
                ->when(!empty($allowedDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $allowedDates));

            // Path stats
            $pendaftarCount = (clone $studentsQuery)->whereNotIn('status_seleksi', ['draft', 'withdrawn'])->count();
            $acceptedCount = (clone $studentsQuery)->where('status_seleksi', 'accepted')->count();
            $rejectedCount = (clone $studentsQuery)->where('status_seleksi', 'rejected')->count();
            $withdrawnCount = (clone $studentsQuery)->where('status_seleksi', 'withdrawn')->count();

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

            // All processed students (Accepted + Rejected) for the list
            $listStudents = $listQuery
                ->get()
                ->map(function (Student $student, int $index) {
                    return [
                        'student' => $student,
                        'ranking' => $index + 1,
                        'status' => $student->status_seleksi === 'accepted' ? 'Diterima' : 'Tidak Diterima',
                        'nilai_akhir' => $student->grade?->skor_akhir,
                        'jarak_sekolah_meter' => $student->jarak_sekolah_meter,
                    ];
                });

            $totalKuota += $path->kuota;
            $totalPendaftar += $pendaftarCount;
            $totalAccepted += $acceptedCount;
            $totalRejected += $rejectedCount;

            return [
                'path' => $path,
                'pendaftar_count' => $pendaftarCount,
                'accepted_count' => $acceptedCount,
                'rejected_count' => $rejectedCount,
                'withdrawn_count' => $withdrawnCount,
                'total_path' => $acceptedCount + $rejectedCount + $withdrawnCount,
                'students' => $listStudents,
            ];
        });

        // Date is fetched above

        return view('print.announcement-report', [
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'activeYear' => $activeYear,
            'paths' => $paths,
            'pathReports' => $pathReports,
            'stats' => [
                'total_kuota' => $totalKuota,
                'total_pendaftar' => $totalPendaftar,
                'total_accepted' => $totalAccepted,
                'total_rejected' => $totalRejected,
                'total_withdrawn' => $totalWithdrawn,
            ],
            'tanggalCetak' => $tanggalPengumuman
        ]);
    }
}
