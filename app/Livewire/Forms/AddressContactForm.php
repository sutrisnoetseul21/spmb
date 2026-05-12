<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class AddressContactForm extends Form
{
    public $alamat_jalan;
    public $dusun;
    public $rt;
    public $rw;
    public $desa_kelurahan;
    public $kecamatan;
    public $kabupaten_kota;
    public $provinsi;
    public $kodepos;
    public $tempat_tinggal = '01) Bersama orang tua';
    public $mode_transportasi = 'Bersepeda';

    public function rules()
    {
        return [
            'alamat_jalan' => 'required|string',
            'desa_kelurahan' => 'required|string',
            'kecamatan' => 'required|string',
            'kabupaten_kota' => 'required|string',
        ];
    }
}
