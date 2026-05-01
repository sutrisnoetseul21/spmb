<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SchoolInfo;

class ResolveSchoolDomain
{
    public function handle(Request $request, Closure $next)
    {
        $school = null;

        // 1. Cek domain dari request host
        $host = $request->getHost();
        if ($host !== 'localhost' && $host !== '127.0.0.1') {
            $school = SchoolInfo::where('domain', $host)->first();
        }

        // 2. Fallback: cek path-based /s/{schoolSlug}
        if (!$school && $request->route('schoolSlug')) {
            $school = SchoolInfo::where('slug', $request->route('schoolSlug'))->first();
        }

        // 3. Last Fallback: Ambil sekolah pertama jika belum ada yang terpilih (Mode Single School)
        if (!$school) {
            $school = SchoolInfo::first();
        }

        // Bind ke container & share ke view
        app()->instance('currentSchool', $school);
        view()->share('currentSchool', $school);

        return $next($request);
    }
}
