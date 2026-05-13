<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$ach = \App\Models\StudentAchievement::where('student_id', 28)->where('nama_lomba', 'like', '%Silat%')->first();
if ($ach) {
    $ach->skor = 0.5;
    $ach->save();
    echo "Fixed Silat score for student 28 to 0.5\n";
    
    // Also sync the summary in student_grades
    $student = \App\Models\Student::find(28);
    if ($student && $student->grade) {
        $totalPrestasi = $student->achievements()->sum('skor');
        $student->grade->skor_prestasi = $totalPrestasi;
        
        // Recalculate skor_akhir
        $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
        
        $mtk = (float)($student->grade->nilai_tka_mtk ?? 0);
        $bindo = (float)($student->grade->nilai_tka_bindo ?? 0);
        $rapor = (float)($student->grade->rata_rata_rapor ?? 0);
        
        $tka = ($mtk + $bindo) / 2;
        $skorRapor = $rapor * ($bobotRapot / 100);
        $skorTka = $tka * ($bobotTka / 100);
        
        $student->grade->skor_akhir = round($skorRapor + $skorTka + $totalPrestasi, 2);
        $student->grade->save();
        echo "Updated student 28 total score summary.\n";
    }
} else {
    echo "Achievement 'Silat' not found for student 28.\n";
}
