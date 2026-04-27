<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class StudentPrintController extends Controller
{
    public function __invoke(Request $request, Student $student): View
    {
        $user = $request->user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = Student::query()
            ->with([
                'schoolInfo',
                'academicYear',
                'admissionPath',
                'schoolOfOrigin',
                'createdBy',
                'parent',
                'grade',
                'documents',
                'achievements',
                'welfares',
            ])
            ->whereKey($student->getKey());

        if ($user?->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        if ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }

        $student = $query->firstOrFail();

        return view('print.student-registration', [
            'student' => $student,
        ]);
    }
}
