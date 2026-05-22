<?php

namespace App\Livewire\Forms;

use App\Models\Student;
use Livewire\Form;

class PersonalDataForm extends Form
{
    public $nama_lengkap;
    public $nisn;
    public $nik;
    public $no_kk;
    public $no_reg_akta;
    public $jenis_kelamin = 'L';
    public $tempat_lahir;
    public $tanggal_lahir;
    public $agama = 'Islam';
    public $jumlah_saudara_kandung = null;
    public $anak_ke = null;
    public $no_hp;
    public $email;

    public function rules()
    {
        return [
            'nama_lengkap'  => 'required|string|max:255',
            // Validasi format saja. Cek duplikat NIK/NISN per tahun ajaran
            // ditangani langsung di masing-masing controller (FrontendRegistrationV3,
            // MandiriRegistrationV3) agar bisa scope per academic_year_id.
            'nisn'          => ['required', 'numeric', 'digits:10'],
            'nik'           => ['required', 'numeric', 'digits:16'],
            'no_kk'         => 'nullable|numeric|digits:16',
            'email'         => 'required|email|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'agama'         => 'required|string|max:255',
            'tempat_lahir'  => 'required|string|max:255',
            'tanggal_lahir' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $cutOffDate = \Carbon\Carbon::parse('2026-07-01');
                    $birthDate  = \Carbon\Carbon::parse($value);
                    $age        = $birthDate->diffInYears($cutOffDate);
                    if ($age > 15) {
                        $fail('Usia pendaftar tidak boleh lebih dari 15 tahun pada tanggal 1 Juli 2026.');
                    }
                    if ($age < 9) {
                        $fail('Usia pendaftar tidak boleh kurang dari 9 tahun pada tanggal 1 Juli 2026.');
                    }
                },
            ],
            'anak_ke' => 'nullable|numeric|min:1',
            'no_hp'   => 'required|string',
        ];
    }
}
