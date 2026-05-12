<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\DistanceMeasurement;
use App\Models\SchoolInfo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UkurJarakPrintController extends Controller
{
    public function __invoke(Request $request, DistanceMeasurement $measurement): View
    {
        $user = $request->user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $query = DistanceMeasurement::query()
            ->with([
                'schoolInfo',
                'schoolOfOrigin',
                'creator',
            ])
            ->whereKey($measurement->getKey());

        if ($user?->school_info_id !== null) {
            $query->where('school_info_id', $user->school_info_id);
        }

        if ($activeYear) {
            $query->where('academic_year_id', $activeYear->id);
        }

        $measurement = $query->firstOrFail();

        // Get school info
        $school = $measurement->schoolInfo ?? SchoolInfo::first();

        return view('print.ukur-jarak', [
            'measurement' => $measurement,
            'school' => $school,
        ]);
    }
}
