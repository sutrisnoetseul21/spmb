<?php

use App\Http\Controllers\StudentPrintController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->get('/admin/students/{student}/print', StudentPrintController::class)
    ->name('admin.students.print');
