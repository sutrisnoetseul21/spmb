<?php

use App\Http\Controllers\DailyReportPrintController;
use App\Http\Controllers\AnnouncementPrintController;
use App\Http\Controllers\SummaryReportPrintController;
use App\Http\Controllers\StudentPrintController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Helper: Mendapatkan data berdasarkan currentSchool (atau semua)
// ============================================================

/**
 * Register semua route publik (bisa dipanggil dari domain atau /s/{slug})
 */
function registerPublicRoutes(): void
{
    // --- BERANDA ---
    Route::get('/', function () {
        return view('welcome');
    });

    // --- INFORMASI ---
    Route::get('/informasi', function () {
        return view('informasi');
    });

    // --- REKAPITULASI ---
    Route::get('/rekapitulasi', function () {
        return view('rekapitulasi');
    });

    // --- KUOTA PENDAFTARAN ---
    Route::get('/kuota-pendaftaran', function () {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        $schools = collect();
        if ($activeYear) {
            $query = \App\Models\SchoolInfo::whereHas('academicYears', function ($q) use ($activeYear) {
                $q->where('academic_years.id', $activeYear->id);
            })->with(['admissionPaths' => function ($q) use ($activeYear) {
                $q->where('academic_year_id', $activeYear->id)->where('status', true);
            }]);

            if ($currentSchool) {
                $query->where('id', $currentSchool->id);
            }

            $schools = $query->orderBy('nama_sekolah')->get();
        }

        return view('kuota-pendaftaran', compact('schools', 'activeYear'));
    });

    // --- PERINGKAT ---
    Route::get('/peringkat', function (\Illuminate\Http\Request $request) {
        if (!get_setting('enable_peringkat', true)) {
            abort(404, 'Halaman peringkat saat ini sedang dinonaktifkan.');
        }
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        $schools = collect();
        $paths = collect();
        $selectedSchool = null;
        $rankingPerJalur = collect();
        $searchResult = null;

        if ($activeYear) {
            $schoolQuery = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id))
                ->orderBy('nama_sekolah');

            if ($currentSchool) {
                $schoolQuery->where('id', $currentSchool->id);
            }

            $schools = $schoolQuery->get();
        }

        // Auto-select school jika mode per-sekolah
        $sekolahId = $request->input('sekolah');
        if (!$sekolahId && $currentSchool) {
            $sekolahId = $currentSchool->id;
        }

        if ($sekolahId && $activeYear) {
            $selectedSchool = \App\Models\SchoolInfo::find($sekolahId);
            $paths = \App\Models\AdmissionPath::where('status', true)
                ->where('academic_year_id', $activeYear->id)
                ->where('school_info_id', $sekolahId)
                ->get();

            $pathsToRank = $paths;
            if ($request->filled('jalur')) {
                $pathsToRank = $paths->where('id', $request->jalur);
            }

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

    // --- STATISTIK ---
    Route::get('/statistik', function () {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        $totalDT = 0;
        $totalPendaftar = 0;
        $distribusiJalur = collect();
        $top5 = collect();

        if ($activeYear) {
            $schoolQuery = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id));

            if ($currentSchool) {
                $schoolQuery->where('id', $currentSchool->id);
            }

            $schools = $schoolQuery->get();
            $totalDT = $schools->sum('daya_tampung');

            // Pendaftar
            $pendaftarQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve']);

            if ($currentSchool) {
                $pendaftarQuery->where('school_info_id', $currentSchool->id);
            }

            $totalPendaftar = $pendaftarQuery->count();

            // Distribusi per jalur
            $pathQuery = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)->where('status', true);
            if ($currentSchool) {
                $pathQuery->where('school_info_id', $currentSchool->id);
            }
            $paths = $pathQuery->get();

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

            // Top 5 sekolah terpopuler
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

    // --- LOGIN PANITIA ---
    Route::get('/login-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'showLoginForm'])->name('login-panitia');
    Route::post('/login-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'login']);
    Route::post('/logout-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'logout'])->name('logout-panitia');

    // --- FRONTEND PANITIA ROUTES ---
    Route::middleware(['auth', 'role:input_peserta'])->group(function () {
        Route::get('/dashboard-panitia', function () {
            return view('dashboard-panitia');
        })->name('dashboard-panitia');
        
        Route::get('/pendaftaran', function () {
            return view('pendaftaran');
        })->name('pendaftaran');

        Route::get('/pendaftaranv2', function () {
            return view('pendaftaranv2');
        })->name('pendaftaranv2');

        Route::get('/pendaftaranv3', function () {
            return view('pendaftaranv3');
        })->name('pendaftaranv3');
        
        Route::get('/daftar-peserta', function () {
            return view('daftar-peserta');
        })->name('daftar-peserta');
    });
}

// ============================================================
// Route Group: Domain-based (Production) — middleware deteksi domain
// ============================================================
Route::middleware('school.resolve')->group(function () {
    registerPublicRoutes();
});

// ============================================================
// Route Group: Path-based /s/{slug} (Development/Testing)
// ============================================================
Route::prefix('/s/{schoolSlug}')->middleware('school.resolve')->group(function () {
    registerPublicRoutes();
});

// ============================================================
// Route: Admin Print (tidak terpengaruh multi-domain)
// ============================================================
Route::middleware('auth')->get('/admin/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');

Route::middleware('auth')->get('/admin/laporan-harian/print', DailyReportPrintController::class)
    ->name('admin.daily-report.print');

Route::middleware('auth')->get('/admin/laporan/print', SummaryReportPrintController::class)
    ->name('admin.summary-report.print');

Route::middleware('auth')->get('/admin/pengumuman/print', AnnouncementPrintController::class)
    ->name('admin.announcement.print');
