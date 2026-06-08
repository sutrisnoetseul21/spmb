<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\SchoolInfo;

class WithdrawnReportPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Get all withdrawn students, ordered by oldest to newest based on updated_at
        $students = Student::with(['admissionPath'])
            ->where('status_seleksi', 'withdrawn')
            ->orderBy('updated_at', 'asc')
            ->get();

        // Get the default school info (or the first one) for the Kop Surat
        $school = SchoolInfo::first();

        return view('print.withdrawn-report', [
            'students' => $students,
            'school' => $school,
        ]);
    }
}
