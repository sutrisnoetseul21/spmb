<?php

namespace App\Http\Controllers;

use App\Models\PathChangeHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PathChangePrintController extends Controller
{
    public function __invoke(Request $request, PathChangeHistory $history): View
    {
        $history->load([
            'student.schoolInfo',
            'student.admissionPath',
            'student.grade',
            'oldPath',
            'newPath',
            'user',
        ]);

        return view('print.surat-pindah-jalur', [
            'history' => $history,
            'student' => $history->student,
            'school'  => $history->student->schoolInfo,
        ]);
    }
}
