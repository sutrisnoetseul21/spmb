<?php

namespace App\Livewire\Forms;

use Livewire\Form;

class ParentDataForm extends Form
{
    public $nama_ayah;
    public $nik_ayah;
    public $tahun_lahir_ayah;
    public $pendidikan_ayah;
    public $pekerjaan_ayah;
    public $penghasilan_ayah;
    
    public $nama_ibu;
    public $nik_ibu;
    public $tahun_lahir_ibu;
    public $pendidikan_ibu;
    public $pekerjaan_ibu;
    public $penghasilan_ibu;
    
    public $nama_wali;
    public $nik_wali;
    public $tahun_lahir_wali;
    public $pendidikan_wali;
    public $pekerjaan_wali;
    public $penghasilan_wali;

    public function rules()
    {
        return [
            'nama_ayah' => 'required|string|max:255',
            'pendidikan_ayah' => 'nullable',
            'pekerjaan_ayah' => 'nullable',
            'penghasilan_ayah' => 'nullable',
            'nama_ibu' => 'required|string|max:255',
            'pendidikan_ibu' => 'nullable',
            'pekerjaan_ibu' => 'nullable',
            'penghasilan_ibu' => 'nullable',
        ];
    }

    public function copyToWali($type)
    {
        if ($type === 'ayah') {
            $this->nama_wali = $this->nama_ayah;
            $this->nik_wali = $this->nik_ayah;
            $this->tahun_lahir_wali = $this->tahun_lahir_ayah;
            $this->pendidikan_wali = $this->pendidikan_ayah;
            $this->pekerjaan_wali = $this->pekerjaan_ayah;
            $this->penghasilan_wali = $this->penghasilan_ayah;
        } else {
            $this->nama_wali = $this->nama_ibu;
            $this->nik_wali = $this->nik_ibu;
            $this->tahun_lahir_wali = $this->tahun_lahir_ibu;
            $this->pendidikan_wali = $this->pendidikan_ibu;
            $this->pekerjaan_wali = $this->pekerjaan_ibu;
            $this->penghasilan_wali = $this->penghasilan_ibu;
        }
    }
}
