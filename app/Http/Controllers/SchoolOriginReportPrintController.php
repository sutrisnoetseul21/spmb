<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolInfo;
use App\Models\AcademicYear;
use App\Models\SchoolOfOrigin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolOriginReportPrintController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $schoolId = $user?->school_info_id ?: $request->integer('school_info_id');
        
        if (!$schoolId) {
            $schoolId = SchoolInfo::first()?->id;
        }
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        // Get all students for this school and year, except withdrawn
        $students = Student::query()
            ->with(['schoolOfOrigin', 'admissionPath'])
            ->where('status_seleksi', '!=', 'withdrawn')
            ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected']) // Show all processed/active students
            ->when($schoolId, fn ($q) => $q->where('school_info_id', $schoolId))
            ->when($activeYear, fn ($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        // Group by school of origin
        // We group by the school name to handle cases where schoolOfOrigin might be missing but we want to group "Unknown"
        $groupedReport = $students->groupBy(function ($student) {
            return $student->schoolOfOrigin?->nama ?? 'SEKOLAH TIDAK TERDEFINISI';
        })->sortKeys();

        // Summary stats
        $totalSiswa = $students->count();
        $totalSekolah = $groupedReport->count();

        $tanggalCetak = \Carbon\Carbon::now()->locale('id')->translatedFormat('d F Y');

        // Fetch official announcement date for the signature
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)
            ->whereNull('school_info_id')
            ->first();
        
        $tanggalLaporan = $schedule?->tgl_pengumuman 
            ? \Carbon\Carbon::parse($schedule->tgl_pengumuman)->locale('id')->translatedFormat('d F Y')
            : $tanggalCetak;

        return view('print.school-origin-report', [
            'selectedSchool' => $schoolId ? SchoolInfo::find($schoolId) : null,
            'activeYear' => $activeYear,
            'groupedReport' => $groupedReport,
            'stats' => [
                'total_siswa' => $totalSiswa,
                'total_sekolah' => $totalSekolah,
            ],
            'tanggalCetak' => $tanggalLaporan
        ]);
    }
}
