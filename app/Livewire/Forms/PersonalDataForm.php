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
    public $jumlah_saudara_kandung = 0;
    public $anak_ke = 1;
    public $no_hp;
    public $email;

    public function rules()
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => [
                'required', 'numeric', 'digits:10',
                function ($attribute, $value, $fail) {
                    $exists = Student::where('nisn', $value)->first();
                    if ($exists) {
                        $fail('NISN ini sudah terdaftar dengan No Pendaftaran: ' . $exists->no_pendaftaran);
                    }
                }
            ],
            'nik' => [
                'required', 'numeric', 'digits:16',
                function ($attribute, $value, $fail) {
                    $exists = Student::where('nik', $value)->first();
                    if ($exists) {
                        $fail('NIK ini sudah terdaftar dengan No Pendaftaran: ' . $exists->no_pendaftaran);
                    }
                }
            ],
            'no_kk' => 'nullable|numeric|digits:16',
            'email' => [
                'required',
                'email',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $exists = Student::where('email', $value)->first();
                        if ($exists) {
                            $fail("Email ini sudah digunakan oleh No Pendaftaran: " . $exists->no_pendaftaran);
                        }
                    }
                },
            ],
            'jenis_kelamin' => 'required|in:L,P',
            'agama' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $cutOffDate = \Carbon\Carbon::parse('2026-07-01');
                    $birthDate = \Carbon\Carbon::parse($value);
                    $age = $birthDate->diffInYears($cutOffDate);
                    
                    // Maksimal 15 tahun
                    if ($age > 15) {
                        $fail('Usia pendaftar tidak boleh lebih dari 15 tahun pada tanggal 1 Juli 2026.');
                    }
                    
                    // Minimal 9 tahun
                    if ($age < 9) {
                        $fail('Usia pendaftar tidak boleh kurang dari 9 tahun pada tanggal 1 Juli 2026.');
                    }
                }
            ],
            'anak_ke' => 'required|numeric|min:1',
            'no_hp' => 'required|string',
        ];
    }
}
