<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\SchoolInfo;

class ResolveSchoolDomain
{
    public function handle(Request $request, Closure $next)
    {
        // Selalu ambil sekolah pertama (Mode Single School)
        $school = SchoolInfo::first();

        // Bind ke container & share ke view
        app()->instance('currentSchool', $school);
        view()->share('currentSchool', $school);
        return $next($request);
    }
}
