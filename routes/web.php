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

Route::middleware('auth')->get('/admin/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');

Route::middleware('auth')->get('/admin/laporan-harian/print', DailyReportPrintController::class)
    ->name('admin.daily-report.print');

Route::middleware('auth')->get('/admin/laporan/print', SummaryReportPrintController::class)
    ->name('admin.summary-report.print');

Route::middleware('auth')->get('/admin/pengumuman/print', AnnouncementPrintController::class)
    ->name('admin.announcement.print');
