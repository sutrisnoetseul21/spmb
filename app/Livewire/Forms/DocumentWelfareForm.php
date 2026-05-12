<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class DocumentWelfareForm extends Form
{
    public $berkas_pendukung_jalur = [null];
    public $documents_data = []; // Repeater: jenis_dokumen, file_path
    public $punya_kip = false;
    public $nomor_kip;
    public $penerima_kip = true;
    public $alasan_menolak_pip;
    public $welfares_data = []; // Repeater: jenis, nomor_kartu, nama_di_kartu

    public function rules()
    {
        return [];
    }
}
