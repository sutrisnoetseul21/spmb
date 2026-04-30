<?php

use App\Http\Controllers\DailyReportPrintController;
use App\Http\Controllers\AnnouncementPrintController;
use App\Http\Controllers\SummaryReportPrintController;
use App\Http\Controllers\StudentPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/informasi', function () {
    return view('informasi');
});

Route::get('/kuota-pendaftaran', function () {
    $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

    $schools = collect();
    if ($activeYear) {
        $schools = \App\Models\SchoolInfo::whereHas('academicYears', function ($q) use ($activeYear) {
            $q->where('academic_years.id', $activeYear->id);
        })->with(['admissionPaths' => function ($q) use ($activeYear) {
            $q->where('academic_year_id', $activeYear->id)->where('status', true);
        }])->orderBy('nama_sekolah')->get();
    }

    return view('kuota-pendaftaran', compact('schools', 'activeYear'));
});

Route::get('/peringkat', function (\Illuminate\Http\Request $request) {
    $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

    $schools = collect();
    $paths = collect();
    $selectedSchool = null;
    $rankingPerJalur = collect(); // collection of [path => ..., students => ...]
    $searchResult = null;

    if ($activeYear) {
        $schools = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id))
            ->orderBy('nama_sekolah')->get();
    }

    if ($request->filled('sekolah') && $activeYear) {
        $selectedSchool = \App\Models\SchoolInfo::find($request->sekolah);
        $paths = \App\Models\AdmissionPath::where('status', true)
            ->where('academic_year_id', $activeYear->id)
            ->where('school_info_id', $request->sekolah)
            ->get();

        // Filter paths if specific jalur is selected
        $pathsToRank = $paths;
        if ($request->filled('jalur')) {
            $pathsToRank = $paths->where('id', $request->jalur);
        }

        // Build ranking for each path
        foreach ($pathsToRank as $path) {
            $query = \App\Models\Student::where('admission_path_id', $path->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);

            if ($path->dasar_seleksi === 'nilai') {
                $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                      ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC')
                      ->orderBy('students.created_at', 'ASC')
                      ->select('students.*', 'student_grades.skor_akhir');
            } else {
                $query->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC')
                      ->orderBy('students.created_at', 'ASC');
            }

            $students = $query->get()->map(function ($student, $index) use ($path) {
                $student->ranking = $index + 1;
                $student->status_kuota = ($index + 1) <= $path->kuota ? 'Diterima' : 'Tidak Diterima';
                return $student;
            });

            $rankingPerJalur->push(['path' => $path, 'students' => $students]);
        }

        // Search across all paths
        if ($request->filled('cari')) {
            foreach ($rankingPerJalur as $item) {
                $found = $item['students']->first(function ($s) use ($request) {
                    return stripos($s->no_pendaftaran, $request->cari) !== false;
                });
                if ($found) {
                    $searchResult = ['student' => $found, 'path' => $item['path']];
                    break;
                }
            }
        }
    }

    return view('peringkat', compact('schools', 'paths', 'selectedSchool', 'rankingPerJalur', 'searchResult', 'activeYear'));
});

Route::get('/statistik', function () {
    $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

    $totalDT = 0;
    $totalPendaftar = 0;
    $distribusiJalur = collect();
    $top5 = collect();

    if ($activeYear) {
        // All schools in active year
        $schools = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id))
            ->get();

        $totalDT = $schools->sum('daya_tampung');

        // Total pendaftar (verified/accepted/reserve)
        $totalPendaftar = \App\Models\Student::where('academic_year_id', $activeYear->id)
            ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
            ->count();

        // Distribusi per jalur
        $paths = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
            ->where('status', true)->get();

        $pathGroups = $paths->groupBy('nama');
        foreach ($pathGroups as $nama => $group) {
            $totalKuota = $group->sum('kuota');
            $avgPersen = round($group->avg('kuota_persen'));
            $pathIds = $group->pluck('id');
            $count = \App\Models\Student::whereIn('admission_path_id', $pathIds)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
                ->count();

            $distribusiJalur->push([
                'nama' => $nama,
                'persen' => $avgPersen,
                'kuota' => $totalKuota,
                'pendaftar' => $count,
            ]);
        }

        // Top 5 sekolah terpopuler (by total pendaftar)
        $schoolIds = $schools->pluck('id');
        $top5 = $schools->map(function ($school) use ($activeYear) {
            $schoolPaths = \App\Models\AdmissionPath::where('school_info_id', $school->id)
                ->where('academic_year_id', $activeYear->id)
                ->where('status', true)->get();

            $totalKuota = $schoolPaths->sum('kuota');
            $pathIds = $schoolPaths->pluck('id');
            $pendaftar = \App\Models\Student::whereIn('admission_path_id', $pathIds)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
                ->count();

            $rasio = $totalKuota > 0 ? round($pendaftar / $totalKuota, 2) : 0;

            return [
                'nama' => $school->nama_sekolah,
                'kuota' => $totalKuota,
                'pendaftar' => $pendaftar,
                'rasio' => $rasio,
                'status' => $pendaftar >= $totalKuota ? 'Terlampaui' : 'Belum Penuh',
            ];
        })->sortByDesc('pendaftar')->take(5)->values();
    }

    $rasioGlobal = $totalDT > 0 ? round($totalPendaftar / $totalDT, 2) : 0;

    return view('statistik', compact('totalDT', 'totalPendaftar', 'rasioGlobal', 'distribusiJalur', 'top5', 'activeYear'));
});

Route::middleware('auth')->get('/admin/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');

Route::middleware('auth')->get('/admin/laporan-harian/print', DailyReportPrintController::class)
    ->name('admin.daily-report.print');

Route::middleware('auth')->get('/admin/laporan/print', SummaryReportPrintController::class)
    ->name('admin.summary-report.print');

Route::middleware('auth')->get('/admin/pengumuman/print', AnnouncementPrintController::class)
    ->name('admin.announcement.print');
