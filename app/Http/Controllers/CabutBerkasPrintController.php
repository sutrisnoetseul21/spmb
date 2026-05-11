<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class CabutBerkasPrintController extends Controller
{
    public function __invoke(Request $request, Student $student): View
    {
        $user = $request->user();

        // Ensure only withdrawn students can be printed
        abort_if($student->status_seleksi !== 'withdrawn', 404);

        // Scope by school if not superadmin
        if ($user?->school_info_id !== null) {
            abort_if($student->school_info_id !== $user->school_info_id, 403);
        }

        $student->load([
            'schoolInfo',
            'academicYear',
            'admissionPath',
            'schoolOfOrigin',
            'parent',
        ]);

        return view('print.surat-cabut-berkas', [
            'student' => $student,
            'school'  => $student->schoolInfo,
        ]);
    }
}
