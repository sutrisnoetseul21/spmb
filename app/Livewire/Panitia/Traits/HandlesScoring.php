<?php
namespace App\Livewire\Panitia\Traits;

use App\Models\AppSetting;

trait HandlesScoring
{
    public $bobot_rapot, $bobot_tka;
    public $skor_prestasi = [];
    public $mode_input_prestasi = 'otomatis';

    public function saveScoringConfig()
    {
        $this->validate([
            'bobot_rapot' => 'required|numeric|min:0|max:100',
            'bobot_tka' => 'required|numeric|min:0|max:100',
        ]);

        if ((int)$this->bobot_rapot + (int)$this->bobot_tka !== 100) {
            session()->flash('error', 'Total bobot harus 100%!');
            return;
        }

        AppSetting::updateOrCreate(['key' => 'bobot_rapot'], ['value' => $this->bobot_rapot, 'type' => 'number']);
        AppSetting::updateOrCreate(['key' => 'bobot_tka'], ['value' => $this->bobot_tka, 'type' => 'number']);

        session()->flash('success', 'Pengaturan bobot penilaian berhasil disimpan.');
    }

    public function saveSkorPrestasiConfig()
    {
        AppSetting::updateOrCreate(['key' => 'skor_prestasi'], ['value' => json_encode($this->skor_prestasi), 'type' => 'json']);
        AppSetting::updateOrCreate(['key' => 'mode_input_prestasi'], ['value' => $this->mode_input_prestasi, 'type' => 'string']);
        session()->flash('success', 'Pengaturan skor prestasi berhasil disimpan.');
    }
}
