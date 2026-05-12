<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class PeriodicDataForm extends Form
{
    public $tinggi_badan;
    public $berat_badan;
    public $lingkar_kepala;
    public $jarak_sekolah_meter;
    public $waktu_tempuh_menit;

    public function rules()
    {
        return [
            'jarak_sekolah_meter' => 'nullable|numeric',
            'waktu_tempuh_menit' => 'nullable|numeric',
        ];
    }
}
