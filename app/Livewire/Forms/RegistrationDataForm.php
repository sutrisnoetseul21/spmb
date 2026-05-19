<?php

namespace App\Livewire\Forms;

use App\Models\Student;
use Livewire\Form;

class RegistrationDataForm extends Form
{
    public $no_pendaftaran;
    public $tanggal_mendaftar;
    public $admission_path_id;
    public $school_of_origin_id;
    public $status_seleksi = 'draft';
    public $searchOriginSchool = '';

    public function rules()
    {
        return [
            'admission_path_id' => 'required',
            'school_of_origin_id' => 'required',
            'tanggal_mendaftar' => 'required|date',
            'no_pendaftaran' => [
                'nullable',
                function ($attribute, $value, $fail) {
                    if ($value && $value !== 'Otomatis (Sistem)') {
                        $query = Student::where('no_pendaftaran', $value)
                            ->where('academic_year_id', $this->getComponent()->academic_year_id);

                        // Jika dalam mode edit/verifikasi, kecualikan student itu sendiri
                        $comp = $this->getComponent();
                        if (isset($comp->student) && $comp->student instanceof Student) {
                            $query->where('id', '!=', $comp->student->id);
                        }

                        if ($query->exists()) {
                            $fail('Nomor Pendaftaran ini sudah digunakan oleh pendaftar lain.');
                        }
                    }
                },
            ],
        ];
    }
}
