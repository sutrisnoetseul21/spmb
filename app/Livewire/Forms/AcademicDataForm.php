<?php

namespace App\Livewire\Forms;

use App\Models\AppSetting;
use Livewire\Form;

class AcademicDataForm extends Form
{
    public $grade_data = [
        'rata_rata_rapor' => 0,
        'nilai_tka' => 0,
        'nilai_tka_mtk' => 0,
        'nilai_tka_bindo' => 0,
        'skor_prestasi' => 0,
        'skor_akhir' => 0,
    ];
    
    public $achievements_data = []; // Repeater: nama_lomba, tingkat, tahun, peringkat, skor, file_piagam

    public function rules()
    {
        return [];
    }

    public function calculateTotalScore()
    {
        $bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

        // Sum achievements
        $skorPrestasi = array_reduce($this->achievements_data, fn ($carry, $item) => $carry + (float)($item['skor'] ?? 0), 0);
        $this->grade_data['skor_prestasi'] = $skorPrestasi;

        // TKA Average
        $mtk = (float)($this->grade_data['nilai_tka_mtk'] ?? 0);
        $bindo = (float)($this->grade_data['nilai_tka_bindo'] ?? 0);
        $tkaAvg = ($mtk + $bindo) / 2;
        $this->grade_data['nilai_tka'] = round($tkaAvg, 2);

        $rapor = (float)($this->grade_data['rata_rata_rapor'] ?? 0) * ($bobotRapot / 100);
        $tka = $tkaAvg * ($bobotTka / 100);

        $this->grade_data['skor_akhir'] = round($rapor + $tka + $skorPrestasi, 2);
    }
}
