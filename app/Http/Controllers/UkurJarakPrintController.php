<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\SchoolInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UkurJarakPrintController extends Controller
{
    public function __invoke(Request $request, Student $student): View
    {
        $user = $request->user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = Student::query()
            ->with([
                'schoolInfo',
                'schoolOfOrigin',
                'parent',
                'documents',
                'createdBy',
            ])
            ->whereKey($student->getKey());

        if ($user?->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        if ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }

        $student = $query->firstOrFail();

        // Get school info
        $school = $student->schoolInfo ?? SchoolInfo::first();

        return view('print.ukur-jarak', [
            'student' => $student,
            'school' => $school,
        ]);
    }
}
