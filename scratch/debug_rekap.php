<?php

require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();
echo "Active Year: " . ($activeYear ? $activeYear->nama : "None") . "\n";

if ($activeYear) {
    $schools = \App\Models\SchoolInfo::whereHas('academicYears', fn ($q) => $q->where('academic_years.id', $activeYear->id))->get();
    echo "Schools count: " . $schools->count() . "\n";
    foreach($schools as $school) {
        echo "- " . $school->nama_sekolah . " (DT: " . $school->daya_tampung . ")\n";
    }

    $totalDT = $schools->sum('daya_tampung');
    echo "Total DT: " . $totalDT . "\n";
}
