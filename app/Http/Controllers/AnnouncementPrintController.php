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
        $schoolId = $user?->school_info_id ?: ($request->integer('school_info_id') ?: null);
        $selectedStatus = $request->string('status')->toString() ?: 'accepted';
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $paths = AdmissionPath::query()
            ->where('status', true)
            ->when($schoolId, fn ($query) => $query->where('school_info_id', $schoolId))
            ->when($activeYear, fn ($query) => $query->where('academic_year_id', $activeYear->id))
            ->orderBy('nama')
            ->get();

        abort_if($paths->isEmpty(), 404);

        $totalRanked = 0;
        $acceptedCount = 0;
        $reserveCount = 0;
        $displayedCount = 0;

        $pathReports = $paths->map(function (AdmissionPath $path) use (&$totalRanked, &$displayedCount) {
            $students = Student::query()
                ->with(['grade', 'schoolInfo', 'admissionPath'])
                ->where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['accepted', 'rejected'])
                ->orderByRaw("FIELD(status_seleksi, 'accepted', 'rejected')")
                ->get()
                ->map(function (Student $student, int $index) {
                    return [
                        'student' => $student,
                        'ranking' => $index + 1,
                        'status' => $student->status_seleksi === 'accepted' ? 'Lulus' : 'Tidak Lulus',
                        'nilai_akhir' => $student->grade?->skor_akhir,
                        'jarak_sekolah_meter' => $student->jarak_sekolah_meter,
                    ];
                });

            $totalRanked += $students->count();
            $displayedCount += $students->count();

            return [
                'path' => $path,
                'total_ranked' => $students->count(),
                'accepted_count' => $students->where('status', 'Lulus')->count(),
                'reserve_count' => 0,
                'displayed_count' => $students->count(),
                'students' => $students,
            ];
        });

        return view('print.announcement-report', [
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'selectedStatus' => $selectedStatus,
            'activeYear' => $activeYear,
            'paths' => $paths,
            'pathReports' => $pathReports,
            'totalRanked' => $totalRanked,
            'acceptedCount' => $acceptedCount,
            'reserveCount' => $reserveCount,
            'displayedCount' => $displayedCount,
        ]);
    }
}
