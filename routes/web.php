<?php

use App\Http\Controllers\DailyReportPrintController;
use App\Http\Controllers\AnnouncementPrintController;
use App\Http\Controllers\SummaryReportPrintController;
use App\Http\Controllers\StudentPrintController;
use App\Http\Controllers\UkurJarakPrintController;
use App\Http\Controllers\PathChangePrintController;
use App\Http\Controllers\CabutBerkasPrintController;
use App\Http\Controllers\PathChangeReportPrintController;
use App\Http\Controllers\WithdrawnReportPrintController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Route Group: Domain-based (Production) — middleware deteksi domain
// ============================================================
Route::middleware('school.resolve')->group(function () {
    
    // --- BERANDA ---
    Route::get('/', function () {
        return view('welcome');
    });

    // --- INFORMASI ---
    Route::get('/informasi', function () {
        return view('informasi');
    });

    // --- LOGIN SISWA BARU (PORTAL) ---
    Route::get('/login-siswa', function () {
        return view('login-siswa');
    })->name('login-siswa');

    // Google OAuth Routes
    Route::get('/auth/google', [\App\Http\Controllers\StudentAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [\App\Http\Controllers\StudentAuthController::class, 'handleGoogleCallback']);
    Route::match(['get', 'post'], '/logout-siswa', [\App\Http\Controllers\StudentAuthController::class, 'logout'])->name('logout-siswa');

    // --- DASHBOARD SISWA (PORTAL MANDIRI) ---
    // Akses diatur di dalam komponen Livewire (cek session & auth guard)
    Route::get('/dashboard-siswa', function () {
        return view('student-dashboard-page');
    })->name('student.dashboard');

    // --- REKAPITULASI ---
    Route::get('/rekapitulasi', function () {
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        $totalDT = 0;
        $totalPendaftar = 0;
        $totalWithdrawn = 0;
        $distribusiJalur = collect();

        if ($activeYear) {
            $schoolQuery = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id));

            if ($currentSchool) {
                $schoolQuery->where('id', $currentSchool->id);
            }

            $schools = $schoolQuery->get();
            
            // Total Daya Tampung (DT) - Sum of quotas of all active paths
            $pathQuery = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
                ->where('status', true);
            if ($currentSchool) {
                $pathQuery->where('school_info_id', $currentSchool->id);
            }
            $totalDT = $pathQuery->sum('kuota');

            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)->whereNull('school_info_id')->first();
            $scheduledDates = [];
            if ($schedule) {
                if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
                if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
                if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
                if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
            }

            // Pendaftar Aktif (Terverifikasi, Diterima, Ditolak, Cadangan)
            $pendaftarQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

            // Pendaftar Cabut Berkas (Withdrawn)
            $withdrawnQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->where('status_seleksi', 'withdrawn')
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

            // Total Pendaftar Masuk (Aktif + Cabut Berkas)
            $pendaftarMasukQuery = \App\Models\Student::where('academic_year_id', $activeYear->id)
                ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve', 'withdrawn'])
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

            if ($currentSchool) {
                $pendaftarQuery->where('school_info_id', $currentSchool->id);
                $withdrawnQuery->where('school_info_id', $currentSchool->id);
                $pendaftarMasukQuery->where('school_info_id', $currentSchool->id);
            }

            $totalPendaftar = $pendaftarQuery->count();
            $totalWithdrawn = $withdrawnQuery->count();
            $totalPendaftarMasuk = $pendaftarMasukQuery->count();

            // Distribusi per jalur
            $pathQuery2 = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
                ->where('status', true)
                ->orderBy('urutan', 'asc');
            if ($currentSchool) {
                $pathQuery2->where('school_info_id', $currentSchool->id);
            }
            $paths = $pathQuery2->get();

            $pathGroups = $paths->groupBy('nama');
            foreach ($pathGroups as $nama => $group) {
                $totalKuota = $group->sum('kuota');
                $avgPersen = round($group->avg('kuota_persen'));
                $pathIds = $group->pluck('id');
                $count = \App\Models\Student::whereIn('admission_path_id', $pathIds)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates))
                    ->count();

                $distribusiJalur->push([
                    'nama' => $nama,
                    'persen' => $avgPersen,
                    'kuota' => $totalKuota,
                    'pendaftar' => $count,
                ]);
            }
        }

        return view('rekapitulasi', compact('totalDT', 'totalPendaftarMasuk', 'totalPendaftar', 'totalWithdrawn', 'distribusiJalur', 'activeYear'));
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
                $q->where('academic_year_id', $activeYear->id);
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
            $paths = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
                ->where('school_info_id', $sekolahId)
                ->orderBy('urutan', 'asc')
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

    // --- DATA PENDAFTAR ---
    Route::get('/data-pendaftar', function (\Illuminate\Http\Request $request) {
        if (!get_setting('enable_data_pendaftar', true)) {
            abort(404, 'Halaman data pendaftar saat ini sedang dinonaktifkan.');
        }
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : null;

        $schools = collect();
        $paths = collect();
        $selectedSchool = null;
        $rankingPerJalur = collect();
        $withdrawnStudents = collect();

        if ($activeYear) {
            $schoolQuery = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id))
                ->orderBy('nama_sekolah');

            if ($currentSchool) {
                $schoolQuery->where('id', $currentSchool->id);
            }

            $schools = $schoolQuery->get();
        }

        // Auto-select school jika mode per-sekolah atau fallback ke sekolah pertama (1 sekolah saja)
        $sekolahId = $request->input('sekolah');
        if (!$sekolahId) {
            $sekolahId = $currentSchool->id ?? (\App\Models\SchoolInfo::first()?->id);
        }

        $totalKuota = 0;
        $totalPendaftar = 0;
        $totalAktif = 0;
        $totalCabut = 0;

        if ($sekolahId && $activeYear) {
            $selectedSchool = \App\Models\SchoolInfo::find($sekolahId);
            $paths = \App\Models\AdmissionPath::where('academic_year_id', $activeYear->id)
                ->where('school_info_id', $sekolahId)
                ->orderBy('urutan', 'asc')
                ->orderBy('urutan', 'asc')
                ->get();

            // Total Kuota
            $totalKuota = $paths->sum('kuota');

            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)->whereNull('school_info_id')->first();
            $scheduledDates = [];
            if ($schedule) {
                if ($schedule->tgl_pendaftaran_1) $scheduledDates[] = $schedule->tgl_pendaftaran_1->toDateString();
                if ($schedule->tgl_pendaftaran_2) $scheduledDates[] = $schedule->tgl_pendaftaran_2->toDateString();
                if ($schedule->tgl_pendaftaran_3) $scheduledDates[] = $schedule->tgl_pendaftaran_3->toDateString();
                if ($schedule->tgl_pendaftaran_4) $scheduledDates[] = $schedule->tgl_pendaftaran_4->toDateString();
            }

            // Total Pendaftar, Aktif, Cabut
            $baseQuery = \App\Models\Student::where('school_info_id', $sekolahId)
                ->where('academic_year_id', $activeYear->id)
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

            $totalPendaftar = (clone $baseQuery)->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve', 'withdrawn'])->count();
            $totalAktif = (clone $baseQuery)->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])->count();
            $totalCabut = (clone $baseQuery)->where('status_seleksi', 'withdrawn')->count();

            $pathsToRank = $paths;
            if ($request->filled('jalur')) {
                $pathsToRank = $paths->where('id', $request->jalur);
            }

            foreach ($pathsToRank as $path) {
                $query = \App\Models\Student::with('schoolOfOrigin')
                    ->where('admission_path_id', $path->id)
                    ->whereIn('status_seleksi', ['verified', 'accepted', 'rejected', 'reserve'])
                    ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

                if ($path->dasar_seleksi === 'nilai') {
                    $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                          ->orderBy('students.no_pendaftaran', 'asc')
                          ->select('students.*', 'student_grades.skor_akhir');
                } else {
                    $query->orderBy('students.no_pendaftaran', 'asc');
                }

                $students = $query->get();

                $rankingPerJalur->push(['path' => $path, 'students' => $students]);
            }

            // Ambil data Cabut Berkas (withdrawn) secara terpisah
            $withdrawnQuery = \App\Models\Student::with(['schoolOfOrigin', 'admissionPath'])
                ->where('school_info_id', $sekolahId)
                ->where('academic_year_id', $activeYear->id)
                ->where('status_seleksi', 'withdrawn')
                ->when(!empty($scheduledDates), fn($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('DATE(tanggal_mendaftar)'), $scheduledDates));

            if ($request->filled('jalur')) {
                $withdrawnQuery->where('admission_path_id', $request->jalur);
            }

            $withdrawnStudents = $withdrawnQuery->orderBy('students.no_pendaftaran', 'asc')->get();
        }

        return view('data-pendaftar', compact(
            'schools', 'paths', 'selectedSchool', 'rankingPerJalur', 'activeYear',
            'totalKuota', 'totalPendaftar', 'totalAktif', 'totalCabut', 'withdrawnStudents'
        ));
    });

    // --- PENGUMUMAN ---
    Route::get('/pengumuman', function (\Illuminate\Http\Request $request) {
        $isEnabled = get_setting('enable_pengumuman', true);
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : \App\Models\SchoolInfo::first();
        
        $schedule = null;
        if ($activeYear) {
            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear->id)
                ->where(function($q) use ($currentSchool) {
                    if ($currentSchool) {
                        $q->where('school_info_id', $currentSchool->id)->orWhereNull('school_info_id');
                    } else {
                        $q->whereNull('school_info_id');
                    }
                })
                ->orderBy('school_info_id', 'desc')
                ->first();
        }
        
        $tanggalPengumuman = $schedule?->tgl_pengumuman;

        if (!$isEnabled) {
            return view('pengumuman-disabled', [
                'isEnabled' => false,
                'activeYear' => $activeYear,
                'tanggalPengumuman' => $tanggalPengumuman,
                'result' => null,
                'currentSchool' => $currentSchool,
                'schedule' => $schedule,
            ]);
        }

        $result = null;
        if ($request->filled('no_pendaftaran')) {
            $student = \App\Models\Student::where('no_pendaftaran', $request->no_pendaftaran)->first();

            if ($student) {
                $path = $student->admissionPath;
                $school = $student->schoolInfo;
                $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

                // Calculate ranking
                $ranking = 1;
                $totalPendaftar = 0;

                if ($path && $activeYear) {
                    $query = \App\Models\Student::where('admission_path_id', $path->id)
                        ->whereIn('status_seleksi', ['verified', 'accepted', 'reserve'])
                        ->where('academic_year_id', $activeYear->id);

                    if ($path->dasar_seleksi === 'nilai') {
                        $query->leftJoin('student_grades', 'students.id', '=', 'student_grades.student_id')
                              ->orderByRaw('student_grades.skor_akhir IS NULL ASC, student_grades.skor_akhir DESC');
                    } else {
                        $query->orderByRaw('jarak_sekolah_meter IS NULL ASC, jarak_sekolah_meter ASC');
                    }

                    $allStudents = $query->get();
                    $totalPendaftar = $allStudents->count();

                    $foundIndex = $allStudents->search(fn($s) => $s->id === $student->id);
                    $ranking = $foundIndex !== false ? $foundIndex + 1 : $ranking;
                }

                // Determine result status
                $statusDisplay = $student->status_seleksi;

                if ($student->status_seleksi === 'accepted') {
                    $status = 'diterima';
                } elseif ($student->status_seleksi === 'reserve') {
                    $status = 'cadangan';
                } elseif (in_array($student->status_seleksi, ['verified', 'pending'])) {
                    $status = ($ranking <= $path->kuota) ? 'diterima' : 'tidak';
                } else {
                    $status = $student->status_seleksi;
                }

                $result = [
                    'nama_lengkap' => $student->nama_lengkap,
                    'no_pendaftaran' => $student->no_pendaftaran,
                    'school_name' => $school->nama_sekolah ?? '-',
                    'path_name' => $path->nama ?? '-',
                    'ranking' => $ranking,
                    'total_pendaftar' => $totalPendaftar,
                    'skor' => $path->dasar_seleksi === 'jarak'
                        ? ($student->jarak_sekolah_meter ? number_format((float) $student->jarak_sekolah_meter) . ' m' : 'N/A')
                        : ($student->skorAkhir ?? 'N/A'),
                    'skor_raw' => $path->dasar_seleksi === 'jarak'
                        ? ((float) $student->jarak_sekolah_meter ?? 0)
                        : ($student->skorAkhir ?? 0),
                    'dasar_seleksi' => $path->dasar_seleksi ?? 'nilai',
                    'status' => $status,
                    'status_display' => $statusDisplay,
                ];
            }
        }

        return view('pengumuman-active', [
            'isEnabled' => $isEnabled,
            'activeYear' => $activeYear,
            'tanggalPengumuman' => $tanggalPengumuman,
            'result' => $result,
            'currentSchool' => $currentSchool,
            'schedule' => $schedule,
        ]);
    });

    // --- STATISTIK (Redirected to Rekapitulasi) ---
    Route::get('/statistik', function () {
        return redirect(public_url('/rekapitulasi'));
    });

    // --- LOGIN PANITIA ---
    Route::get('/login-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'showLoginForm'])->name('login-panitia');
    Route::post('/login-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'login'])->middleware('throttle:login');
    Route::match(['get', 'post'], '/logout-panitia', [\App\Http\Controllers\FrontendAuthController::class, 'logout'])->name('logout-panitia');

    // --- PENDAFTARAN SISWA MANDIRI ---
    Route::get('/pendaftaran-siswa', function () {
        return view('pendaftaran-siswa');
    })->name('pendaftaran-siswa');

    Route::get('/pendaftaran-siswa/edit/{student}', function (\App\Models\Student $student) {
        return view('pendaftaran-siswa-edit', ['student' => $student]);
    })->name('pendaftaran-siswa.edit');

    // --- FRONTEND PANITIA ROUTES ---
    Route::middleware(['auth', 'role:input_peserta|superadmin|admin_sekolah'])->group(function () {
        Route::get('/dashboard-panitia', function () {
            return view('dashboard-panitia');
        })->name('dashboard-panitia');

        Route::get('/pendaftaran', function () {
            return view('pendaftaranv3');
        })->name('pendaftaran');

        Route::get('/pendaftaranv2', function () {
            return view('pendaftaranv2');
        })->name('pendaftaranv2');

        Route::get('/pendaftaran/edit/{student}', function (\App\Models\Student $student) {
            return view('pendaftaran-edit', ['student' => $student]);
        })->name('pendaftaran.edit');

        Route::get('/pendaftaran/view/{student}', function (\App\Models\Student $student) {
            return view('pendaftaran-view', ['student' => $student]);
        })->name('pendaftaran.view');

        Route::get('/pendaftaran/verifikasi/{student}', function (\App\Models\Student $student) {
            return view('pendaftaran-verifikasi', ['student' => $student]);
        })->name('pendaftaran.verifikasi');

        Route::get('/pendaftaran/berkas', function () {
            return view('pendaftaran-berkas-index');
        })->name('pendaftaran.berkas.index');

        Route::get('/pendaftaran/berkas/{student}', function (\App\Models\Student $student) {
            return view('pendaftaran-berkas', ['student' => $student]);
        })->name('pendaftaran.berkas');


        Route::get('/daftar-peserta', function () {
            return view('daftar-peserta');
        })->name('daftar-peserta');

        Route::get('/pindah-jalur', function () {
            return view('panitia.pindah-jalur');
        })->name('pindah-jalur');

        Route::get('/verifikasi-pengumuman', function () {
            return view('panitia.verifikasi-pengumuman');
        })->name('verifikasi-pengumuman');

        Route::get('/ukur-jarak', function () {
            return view('panitia.ukur-jarak');
        })->name('ukur-jarak');

        Route::get('/live-ranking', function () {
            return view('panitia.live-ranking');
        })->name('live-ranking');

        Route::get('/asal-sekolah', function () {
            return view('panitia.asal-sekolah');
        })->name('asal-sekolah');

        Route::get('/rekap-laporan', function () {
            return view('panitia.rekap-laporan');
        })->name('rekap-laporan');

        Route::get('/cabut-berkas', function () {
            return view('panitia.cabut-berkas');
        })->name('cabut-berkas');

        Route::get('/cetak-berkas', function () {
            return view('panitia.cetak-berkas');
        })->name('cetak-berkas');

        Route::get('/profil-panitia', function () {
            return view('panitia.profile');
        })->name('panitia.profile');

        Route::get('/pengaturan-spmb', function () {
            return view('panitia.pengaturan-spmb');
        })->name('pengaturan-spmb')->middleware('role:superadmin|admin_sekolah');

        Route::get('/pengaturan-aplikasi', function () {
            return view('panitia.pengaturan-aplikasi');
        })->name('pengaturan-aplikasi')->middleware('role:superadmin|admin_sekolah');

        Route::get('/backup/download', function (\Illuminate\Http\Request $request) {
            $path = $request->query('path');
            if (!$path || !\Illuminate\Support\Facades\Storage::disk('backups')->exists($path)) {
                abort(404, 'File backup tidak ditemukan.');
            }
            return \Illuminate\Support\Facades\Storage::disk('backups')->download($path);
        })->name('backup.download')->middleware('role:superadmin|admin_sekolah');

        Route::get('/backup/export-excel', function () {
            return Excel::download(new \App\Exports\MasterBackupExport, 'MASTER_BACKUP_SPMB_' . date('Ymd_His') . '.xlsx');
        })->name('backup.excel')->middleware('role:superadmin|admin_sekolah');

        Route::post('/editor-upload', function (\Illuminate\Http\Request $request) {
            if ($request->hasFile('file')) {
                $path = $request->file('file')->store('editor-attachments', 'public');
                return response()->json(['url' => asset('storage/' . $path)]);
            }
            return response()->json(['error' => 'No file uploaded.'], 400);
        })->name('editor.upload');
    });

    Route::middleware(['auth', 'role:superadmin'])->group(function () {
        Route::get('/informasi-sekolah', function () {
            return view('informasi-sekolah');
        })->name('informasi-sekolah');

        Route::get('/jalur-pendaftaran', function () {
            return view('jalur-pendaftaran');
        })->name('jalur-pendaftaran');
    });
});

// ============================================================
// Route: Admin Print (tidak terpengaruh multi-domain)
// ============================================================
Route::middleware('auth')->get('/adminspmb/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');

Route::middleware('auth')->get('/adminspmb/ukur-jarak/{measurement}/print', UkurJarakPrintController::class)
    ->name('admin.students.print-ukur-jarak');

Route::middleware('auth')->get('/adminspmb/path-change/{history}/print', PathChangePrintController::class)
    ->name('admin.path-change.print');

Route::middleware('auth')->get('/adminspmb/path-change-report/print', PathChangeReportPrintController::class)
    ->name('admin.path-change-report.print');

Route::middleware('auth')->get('/adminspmb/withdrawn-report/print', WithdrawnReportPrintController::class)
    ->name('admin.withdrawn-report.print');

Route::middleware('auth')->get('/adminspmb/cabut-berkas/{student}/print', CabutBerkasPrintController::class)
    ->name('admin.cabut-berkas.print');

Route::middleware('auth')->get('/adminspmb/laporan-harian/print', DailyReportPrintController::class)
    ->name('admin.daily-report.print');

Route::middleware('auth')->get('/adminspmb/laporan/print', SummaryReportPrintController::class)
    ->name('admin.summary-report.print');

Route::middleware('auth')->get('/adminspmb/pengumuman/print', AnnouncementPrintController::class)
    ->name('admin.announcement.print');

Route::middleware('auth')->get('/adminspmb/asal-sekolah/print', \App\Http\Controllers\SchoolOriginReportPrintController::class)
    ->name('admin.school-origin-report.print');
