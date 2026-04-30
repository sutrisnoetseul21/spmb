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

Route::middleware('auth')->get('/admin/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');

Route::middleware('auth')->get('/admin/laporan-harian/print', DailyReportPrintController::class)
    ->name('admin.daily-report.print');

Route::middleware('auth')->get('/admin/laporan/print', SummaryReportPrintController::class)
    ->name('admin.summary-report.print');

Route::middleware('auth')->get('/admin/pengumuman/print', AnnouncementPrintController::class)
    ->name('admin.announcement.print');
