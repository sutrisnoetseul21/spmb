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

        $pathReports = $paths->map(function (AdmissionPath $path) use (
            $selectedStatus,
            &$totalRanked,
            &$acceptedCount,
            &$reserveCount,
            &$displayedCount
        ) {
            $studentsQuery = Student::query()
                ->with(['grade', 'schoolInfo', 'admissionPath'])
                ->where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);

            if ($path->dasar_seleksi === 'nilai') {
                $studentsQuery
                    ->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                    ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                    ->orderBy('students.created_at', 'ASC')
                    ->select('students.*');
            } else {
                $studentsQuery
                    ->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC')
                    ->orderBy('students.created_at', 'ASC');
            }

            $rankedStudents = $studentsQuery->get()->values();
            $pathAcceptedStudents = $rankedStudents->take($path->kuota)->values();
            $pathReserveStudents = $rankedStudents->slice($path->kuota)->values();
            $pathDisplayedStudents = $selectedStatus === 'reserve' ? $pathReserveStudents : $pathAcceptedStudents;

            $students = $pathDisplayedStudents->values()->map(function (Student $student, int $index) use ($selectedStatus, $path) {
                $absoluteRank = $selectedStatus === 'reserve'
                    ? $path->kuota + $index + 1
                    : $index + 1;

                return [
                    'student' => $student,
                    'ranking' => $absoluteRank,
                    'status' => $selectedStatus === 'reserve' ? 'Cadangan' : 'Diterima',
                    'nilai_akhir' => $student->grade?->skor_akhir,
                    'jarak_sekolah_meter' => $student->jarak_sekolah_meter,
                ];
            });

            $totalRanked += $rankedStudents->count();
            $acceptedCount += $pathAcceptedStudents->count();
            $reserveCount += $pathReserveStudents->count();
            $displayedCount += $students->count();

            return [
                'path' => $path,
                'total_ranked' => $rankedStudents->count(),
                'accepted_count' => $pathAcceptedStudents->count(),
                'reserve_count' => $pathReserveStudents->count(),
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
