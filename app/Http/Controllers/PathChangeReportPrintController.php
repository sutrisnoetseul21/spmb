<?php

namespace App\Http\Controllers;

use App\Models\PathChangeHistory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use App\Models\SchoolInfo;

class PathChangeReportPrintController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Get all path change histories, ordered by oldest to newest
        $histories = PathChangeHistory::with([
            'student',
            'oldPath',
            'newPath',
        ])
        ->orderBy('created_at', 'asc')
        ->get();

        // Get the default school info (or the first one) for the Kop Surat
        $school = SchoolInfo::first();

        return view('print.path-change-report', [
            'histories' => $histories,
            'school' => $school,
        ]);
    }
}
