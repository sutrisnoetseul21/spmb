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
            ->where('status', true)
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->when($activeYear, fn ($query) => $query->where('academic_year_id', $activeYear->id))
            ->orderBy('nama')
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

        $pathReports = $paths->map(function (AdmissionPath $path) use (
            &$totalKuota,
            &$totalPendaftar,
            &$totalAccepted,
            &$totalRejected
        ) {
            $studentsQuery = Student::query()
                ->with(['grade', 'schoolInfo', 'admissionPath', 'schoolOfOrigin'])
                ->where('admission_path_id', $path->id);

            // Path stats
            $pendaftarCount = (clone $studentsQuery)->whereNotIn('status_seleksi', ['draft', 'withdrawn'])->count();
            $acceptedCount = (clone $studentsQuery)->where('status_seleksi', 'accepted')->count();
            $rejectedCount = (clone $studentsQuery)->where('status_seleksi', 'rejected')->count();

            // All processed students (Accepted + Rejected) for the list
            $listStudents = (clone $studentsQuery)
                ->whereIn('status_seleksi', ['accepted', 'rejected'])
                ->orderByRaw("CASE WHEN status_seleksi = 'accepted' THEN 1 WHEN status_seleksi = 'rejected' THEN 2 ELSE 3 END")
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
                'total_path' => $acceptedCount + $rejectedCount,
                'students' => $listStudents,
            ];
        });

        // Fetch official announcement date from schedule
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->whereNull('school_info_id') // Global schedule
            ->first();
        
        $tanggalPengumuman = $schedule?->tgl_pengumuman 
            ? \Carbon\Carbon::parse($schedule->tgl_pengumuman)->locale('id')->translatedFormat('d F Y')
            : \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y');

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
