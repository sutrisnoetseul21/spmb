<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\SchoolInfo;
use App\Models\AppSetting;
use App\Models\DistanceMeasurement;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use App\Livewire\Forms\RegistrationDataForm;
use App\Livewire\Forms\PersonalDataForm;
use App\Livewire\Forms\AddressContactForm;
use App\Livewire\Forms\ParentDataForm;
use App\Livewire\Forms\PeriodicDataForm;
use App\Livewire\Forms\AcademicDataForm;
use App\Livewire\Forms\DocumentWelfareForm;

class FrontendRegistrationV3 extends Component
{
    use WithFileUploads;

    public RegistrationDataForm $regForm;
    public PersonalDataForm $personalForm;
    public AddressContactForm $addressForm;
    public ParentDataForm $parentForm;
    public PeriodicDataForm $periodicForm;
    public AcademicDataForm $academicForm;
    public DocumentWelfareForm $docForm;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps = 7;
    
    // Ukur Jarak Integration (Specific to Panitia)
    public $has_measured_distance = null;
    public $search_ukur_jarak = '';
    public $distance_measurement_id = null;
    public $selected_measurement = null;
    
    // Panitia Input Jarak Manual (when has_measured_distance is false)
    public $temp_jarak_meter;
    public $temp_bukti_jarak;

    // File Uploads (Step 1)
    public $berkas_rapor;
    public $berkas_tka;

    // File Uploads untuk Berkas Dokumen (indexed by document row index)
    public $uploadedFiles = [];
    
    // Popup State
    public $showConfirmModal = false;
    public $showSuccessModal = false;
    public $newStudentId = null;
    
    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;
    public $selectedDasarSeleksi;

    // Static data (loaded once in mount)
    public $admissionPaths = [];
    public $registrationDatesFormatted = [];
    public $schedule = null;
    public $allSchoolsOfOrigin = [];
    public $allMeasurements = [];
    
    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;

    // System Settings
    public $isAutoNumbering = false;
    public $autoNumberPrefix = '';
    public bool $hasPermission = true;

    // Cached Bobot (loaded once in mount, not per-request)
    // Cached Bobot (loaded once in mount, not per-request)
    public float $bobotRapot = 25;
    public float $bobotTka = 75;
    public $skor_prestasi = [];

    public function mount(): void
    {
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['registrasi'] ?? false)) {
                $this->hasPermission = false; return;
            }
        }

        $school = app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first();
        $year = AcademicYear::where('is_aktif', true)->first();

        $this->school_info_id = $school?->id;
        $this->school_name = $school?->nama_sekolah ?? '-';
        $this->academic_year_id = $year?->id;
        $this->academic_year_name = $year?->nama ?? '-';
        
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $year?->id)->first();
        $registrationDates = [];
        if ($schedule) {
            if ($schedule->tgl_pendaftaran_1) $registrationDates[] = $schedule->tgl_pendaftaran_1->format('Y-m-d');
            if ($schedule->tgl_pendaftaran_2) $registrationDates[] = $schedule->tgl_pendaftaran_2->format('Y-m-d');
            if ($schedule->tgl_pendaftaran_3) $registrationDates[] = $schedule->tgl_pendaftaran_3->format('Y-m-d');
            if ($schedule->tgl_pendaftaran_4) $registrationDates[] = $schedule->tgl_pendaftaran_4->format('Y-m-d');
        }

        $today = now()->format('Y-m-d');
        $this->regForm->tanggal_mendaftar = $today;
        $this->regForm->status_seleksi = 'verified'; // Default for panitia

        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->autoNumberPrefix = ''; // Prefix now depends on path
        $this->regForm->no_pendaftaran = $this->isAutoNumbering ? 'Otomatis (Sistem)' : '';

        // Cache bobot kalkulasi agar tidak query DB setiap interaksi
        $this->bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $this->bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

        $skorPrestasiRaw = AppSetting::where('key', 'skor_prestasi')->first()?->value;
        if ($skorPrestasiRaw) {
            $this->skor_prestasi = json_decode($skorPrestasiRaw, true) ?? [];
        } else {
            $this->skor_prestasi = [
                'Internasional' => ['Juara 1' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 2' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 3' => ['Perorangan' => 100, 'Beregu' => 100]],
                'Nasional' => ['Juara 1' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 2' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 3' => ['Perorangan' => 100, 'Beregu' => 100]],
                'Provinsi' => ['Juara 1' => ['Perorangan' => 4.0, 'Beregu' => 3.0], 'Juara 2' => ['Perorangan' => 3.5, 'Beregu' => 2.5], 'Juara 3' => ['Perorangan' => 3.0, 'Beregu' => 2.0]],
                'Kabupaten/Kota' => ['Juara 1' => ['Perorangan' => 2.5, 'Beregu' => 1.75], 'Juara 2' => ['Perorangan' => 2.0, 'Beregu' => 1.5], 'Juara 3' => ['Perorangan' => 1.5, 'Beregu' => 1.25]],
                'Kecamatan' => ['Juara 1' => ['Perorangan' => 1.0, 'Beregu' => 0.75], 'Juara 2' => ['Perorangan' => 0.75, 'Beregu' => 0.5], 'Juara 3' => ['Perorangan' => 0.5, 'Beregu' => 0.25]]
            ];
        }

        if (!isset($this->skor_prestasi['Kepemimpinan Organisasi'])) {
            $this->skor_prestasi['Kepemimpinan Organisasi'] = [
                'Ketua Pratama' => ['Perorangan' => 0.5, 'Beregu' => 0.5]
            ];
        }

        // Load data statis satu kali (tidak berubah selama sesi form)
        // Hanya jalur yang aktif yang ditampilkan ke panitia
        $this->admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)
            ->where('status', true)
            ->where('academic_year_id', $this->academic_year_id)
            ->orderBy('urutan')
            ->get();

        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();
        $this->schedule = $schedule;
        if ($schedule) {
            foreach (['tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4'] as $field) {
                if ($schedule->$field) {
                    $this->registrationDatesFormatted[$schedule->$field->format('Y-m-d')] = $schedule->$field->locale('id')->isoFormat('dddd, D MMMM YYYY');
                }
            }
        }

        // Load semua data sekolah asal satu kali untuk pencarian Alpine.js client-side
        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')
            ->select('id', 'nama', 'npsn')
            ->get()
            ->toArray();

        // Load data ukur jarak yang belum terpakai untuk pencarian Alpine.js client-side
        $this->allMeasurements = DistanceMeasurement::where('school_info_id', $this->school_info_id)
            ->where('is_used', false)
            ->select('id', 'nama_lengkap', 'registration_code', 'jarak_meter')
            ->orderBy('nama_lengkap')
            ->get()
            ->toArray();

        // Inisialisasi daftar berkas wajib agar langsung tampil tanpa klik tambah
        $this->docForm->documents_data = [
            ['jenis_dokumen' => 'KK', 'file_path' => null],
            ['jenis_dokumen' => 'Akta', 'file_path' => null],
            ['jenis_dokumen' => 'Ijazah', 'file_path' => null],
            ['jenis_dokumen' => 'Pas Foto', 'file_path' => null],
        ];

        // Inisialisasi array file upload sejumlah dokumen awal
        $this->uploadedFiles = array_fill(0, count($this->docForm->documents_data), null);
    }

    // Logic Observers
    public function updated($property)
    {
        if (str_contains($property, 'academicForm')) {
            $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
        }
    }

    // Helper Methods
    public function addAchievement() {
        $this->academicForm->achievements_data[] = [
            'nama_lomba' => '',
            'tingkat' => '',
            'tahun' => date('Y'),
            'peringkat' => '',
            'jenis' => '',
            'skor' => 0,
            'file_piagam' => null
        ];
    }
    public function removeAchievement($index) { unset($this->academicForm->achievements_data[$index]); $this->academicForm->achievements_data = array_values($this->academicForm->achievements_data); $this->academicForm->calculateTotalScore(); }
    public function addBerkasJalur() { /* Deprecated */ }
    public function removeBerkasJalur($index) { /* Deprecated */ }
    public function toggleKip($status) 
    { 
        $this->docForm->punya_kip = $status; 
        if (!$status) { 
            $this->docForm->nomor_kip = null; 
            $this->docForm->penerima_kip = false; 
            // Hapus baris KIP dari documents_data jika ada
            foreach($this->docForm->documents_data as $i => $d) {
                if($d['jenis_dokumen'] === 'KIP') {
                    unset($this->docForm->documents_data[$i]);
                    unset($this->uploadedFiles[$i]);
                }
            }
            $this->docForm->documents_data = array_values($this->docForm->documents_data);
            $this->uploadedFiles = array_values($this->uploadedFiles);
        } else {
            // Tambahkan baris KIP jika belum ada
            $hasKip = false;
            foreach($this->docForm->documents_data as $d) { if($d['jenis_dokumen'] === 'KIP') $hasKip = true; }
            if (!$hasKip) {
                $this->docForm->documents_data[] = ['jenis_dokumen' => 'KIP', 'file_path' => null];
                $this->uploadedFiles[] = null;
            }
        }
    }
    public function addLainnya() { 
        $this->docForm->documents_data[] = ['jenis_dokumen' => 'Lainnya', 'file_path' => null]; 
        $this->uploadedFiles[] = null;
    }
    public function removeDocument(int $index): void { 
        // Hapus dari documents_data
        $documents = $this->docForm->documents_data;
        array_splice($documents, $index, 1);
        $this->docForm->documents_data = $documents;
        
        // Hapus juga dari uploadedFiles dengan index yang sama
        // lalu re-index agar tetap sinkron
        array_splice($this->uploadedFiles, $index, 1);
        $this->uploadedFiles = array_values($this->uploadedFiles);
    }
    public function addWelfare() { $this->docForm->welfares_data[] = ['jenis' => '01) PKH', 'nomor_kartu' => '', 'nama_di_kartu' => '']; }
    public function removeWelfare($index) { unset($this->docForm->welfares_data[$index]); $this->docForm->welfares_data = array_values($this->docForm->welfares_data); }
    public function copyParentToWali($type) { $this->parentForm->copyToWali($type); }

    public function removeFile($field, $index = null)
    {
        if ($field === 'temp_bukti_jarak') {
            if ($this->temp_bukti_jarak) {
                try {
                    if (method_exists($this->temp_bukti_jarak, 'delete')) {
                        $this->temp_bukti_jarak->delete();
                    }
                } catch (\Exception $e) {}
                $this->temp_bukti_jarak = null;
            }
        } elseif ($field === 'berkas_rapor') {
            if ($this->berkas_rapor) {
                try {
                    if (method_exists($this->berkas_rapor, 'delete')) $this->berkas_rapor->delete();
                } catch (\Exception $e) {}
                $this->berkas_rapor = null;
            }
        } elseif ($field === 'berkas_tka') {
            if ($this->berkas_tka) {
                try {
                    if (method_exists($this->berkas_tka, 'delete')) $this->berkas_tka->delete();
                } catch (\Exception $e) {}
                $this->berkas_tka = null;
            }
        } elseif ($field === 'file_piagam' && $index !== null) {
            if (isset($this->academicForm->achievements_data[$index]['file_piagam']) && $this->academicForm->achievements_data[$index]['file_piagam']) {
                try {
                    if (method_exists($this->academicForm->achievements_data[$index]['file_piagam'], 'delete')) {
                        $this->academicForm->achievements_data[$index]['file_piagam']->delete();
                    }
                } catch (\Exception $e) {}
                $this->academicForm->achievements_data[$index]['file_piagam'] = null;
            }
        } elseif ($field === 'uploadedFiles' && $index !== null) {
            if (isset($this->uploadedFiles[$index]) && $this->uploadedFiles[$index]) {
                try {
                    if (method_exists($this->uploadedFiles[$index], 'delete')) {
                        $this->uploadedFiles[$index]->delete();
                    }
                } catch (\Exception $e) {}
                $this->uploadedFiles[$index] = null;
            }
        }
    }

    // Ukur Jarak Integration Logic
    public function getUkurJarakStudentsProperty()
    {
        if (strlen($this->search_ukur_jarak) < 3) return [];
        return DistanceMeasurement::where('school_info_id', $this->school_info_id)
            ->where('is_used', false)
            ->where(function ($q) {
                $q->where('nama_lengkap', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nik', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('registration_code', 'like', '%' . $this->search_ukur_jarak . '%');
            })->take(10)->get();
    }

    public function selectUkurJarakStudent($id)
    {
        $measurement = DistanceMeasurement::find($id);
        if ($measurement) {
            $this->distance_measurement_id = $id;
            $this->selected_measurement = $measurement;
            
            // Auto-fill data dari measurement
            $this->personalForm->nama_lengkap = $measurement->nama_lengkap;
            $this->personalForm->nik = $measurement->nik;
            $this->personalForm->nisn = $measurement->nisn;
            $this->periodicForm->jarak_sekolah_meter = $measurement->jarak_meter;
            
            // Auto-fill Sekolah Asal
            $this->regForm->school_of_origin_id = $measurement->school_of_origin_id;
            $this->regForm->searchOriginSchool = $measurement->schoolOfOrigin?->nama ?? '';
        }
    }

    public function clearUkurJarakSelection()
    {
        $this->distance_measurement_id = null;
        $this->selected_measurement = null;
        $this->has_measured_distance = null;
        $this->academicForm->grade_data = []; // Reset juga agar konsisten
    }

    public function updatedRegFormAdmissionPathId($value)
    {
        if ($value && !$this->isAutoNumbering) {
            $path = AdmissionPath::find($value);
            if ($path) {
                $this->regForm->no_pendaftaran = $path->prefix_panitia ?? '';
            }
        }
    }

    // Wizard Navigation
    public function nextStep(): void { $this->validateStep(); if ($this->currentStep < $this->totalSteps) $this->currentStep++; }
    public function prevStep(): void { if ($this->currentStep > 1) $this->currentStep--; }

    public function validateStep(): void
    {
        if ($this->currentStep == 1) {
            $this->regForm->validate();
            
            // Validation for Panitia manual distance input
            $admissionPath = AdmissionPath::find($this->regForm->admission_path_id);
            if ($admissionPath?->dasar_seleksi === 'jarak' && $this->has_measured_distance === false) {
                $this->validate([
                    'temp_jarak_meter' => 'required|numeric|min:1',
                    'temp_bukti_jarak' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480'
                ], [
                    'temp_jarak_meter.required' => 'Jarak wajib diisi untuk pendaftaran ' . ($admissionPath?->nama ?? 'Jalur Jarak') . '.',
                    'temp_bukti_jarak.required' => 'Bukti pengukuran jarak wajib diunggah.'
                ]);
            }

            // Validation for Panitia scores
            if ($admissionPath?->dasar_seleksi === 'nilai') {
                $this->validate([
                    'academicForm.grade_data.rata_rata_rapor' => 'required|numeric|gt:0',
                    'academicForm.grade_data.nilai_tka_mtk' => 'required|numeric|gt:0',
                    'academicForm.grade_data.nilai_tka_bindo' => 'required|numeric|gt:0',
                ], [
                    'academicForm.grade_data.rata_rata_rapor.required' => 'Rata-rata Rapor wajib diisi.',
                    'academicForm.grade_data.rata_rata_rapor.gt' => 'Rata-rata Rapor harus lebih besar dari 0.',
                    'academicForm.grade_data.nilai_tka_mtk.required' => 'Nilai TKA Matematika wajib diisi.',
                    'academicForm.grade_data.nilai_tka_mtk.gt' => 'Nilai TKA Matematika harus lebih besar dari 0.',
                    'academicForm.grade_data.nilai_tka_bindo.required' => 'Nilai TKA Bahasa Indonesia wajib diisi.',
                    'academicForm.grade_data.nilai_tka_bindo.gt' => 'Nilai TKA Bahasa Indonesia harus lebih besar dari 0.',
                ]);
            }
            // Validasi file (Opsional untuk Panitia)
            $this->validate([
                'berkas_rapor' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'berkas_tka' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'academicForm.achievements_data.*.file_piagam' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ], [
                'berkas_rapor.max' => 'Ukuran berkas Rapor maksimal 20MB.',
                'berkas_tka.max' => 'Ukuran berkas TKA maksimal 20MB.',
                'academicForm.achievements_data.*.file_piagam.max' => 'Ukuran berkas Piagam maksimal 20MB.',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->personalForm->validate();

            // === CEK 1: Duplikat NIK/NISN di tabel students (scoped per tahun ajaran aktif) ===
            // Dicek TERPISAH per field agar masing-masing bisa tampil error sendiri.
            // Scope per academic_year_id: siswa rejected/withdrawn tahun lalu tidak terblok di tahun baru.
            $errors = [];

            $nikConflict = Student::where('academic_year_id', $this->academic_year_id)
                ->where('nik', $this->personalForm->nik)
                ->first();
            $nisnConflict = Student::where('academic_year_id', $this->academic_year_id)
                ->where('nisn', $this->personalForm->nisn)
                ->first();

            foreach ([['field' => 'nik', 'conflict' => $nikConflict], ['field' => 'nisn', 'conflict' => $nisnConflict]] as $check) {
                $conflict = $check['conflict'];
                $field    = $check['field'];
                $label    = strtoupper($field);
                if (!$conflict) continue;

                $msg = match($conflict->status_seleksi) {
                    'withdrawn' =>
                        "$label ini sebelumnya mencabut berkas (No: {$conflict->no_pendaftaran}). " .
                        "Gunakan menu Pulihkan Berkas atau hapus data terlebih dahulu.",
                    'rejected' =>
                        "$label ini sudah mengikuti seleksi tahun ini dan dinyatakan Tidak Diterima " .
                        "(No: {$conflict->no_pendaftaran}). Pendaftaran ulang hanya bisa dilakukan di tahun ajaran berikutnya.",
                    default => (function() use ($conflict, $label) {
                        $statusLabel = match($conflict->status_seleksi) {
                            'draft'    => 'Menunggu Verifikasi',
                            'verified' => 'Terverifikasi',
                            'accepted' => 'Diterima',
                            'reserve'  => 'Cadangan',
                            default    => ucfirst($conflict->status_seleksi),
                        };
                        return "$label ini sudah terdaftar atas nama: {$conflict->nama_lengkap} " .
                               "(No: {$conflict->no_pendaftaran}, Status: $statusLabel). " .
                               "Silakan cek di menu Daftar Peserta.";
                    })(),
                };
                $this->addError("personalForm.$field", $msg);
                $errors["personalForm.$field"] = $msg;
            }

            if (!empty($errors)) {
                throw \Illuminate\Validation\ValidationException::withMessages($errors);
            }

            // === CEK 2: Duplikat NIK/NISN di tabel distance_measurements ===
            // Hanya dicek jika panitia pilih input manual (has_measured_distance = false).
            // Jika has_measured_distance = true, data sudah dipilih dari daftar → skip.
            if ($this->has_measured_distance === false) {
                $dmErrors = [];

                $nikDm  = DistanceMeasurement::where('school_info_id', $this->school_info_id)
                    ->where('academic_year_id', $this->academic_year_id)
                    ->where('nik', $this->personalForm->nik)
                    ->first();
                $nisnDm = DistanceMeasurement::where('school_info_id', $this->school_info_id)
                    ->where('academic_year_id', $this->academic_year_id)
                    ->where('nisn', $this->personalForm->nisn)
                    ->first();

                foreach ([['field' => 'nik', 'dm' => $nikDm], ['field' => 'nisn', 'dm' => $nisnDm]] as $check) {
                    $dm    = $check['dm'];
                    $field = $check['field'];
                    $label = strtoupper($field);
                    if (!$dm) continue;

                    $jarak = number_format($dm->jarak_meter ?? 0, 0, ',', '.');
                    if (!$dm->is_used) {
                        $msg = "$label ini sudah ada di data Ukur Jarak " .
                            "(Kode: {$dm->registration_code}, Nama: {$dm->nama_lengkap}, Jarak: {$jarak} m). " .
                            "Anda wajib menggunakan data ini. " .
                            "Kembali ke Langkah 1, pilih 'Sudah Ukur Jarak', lalu masukkan kode: {$dm->registration_code}.";
                    } else {
                        $msg = "$label ini sudah ada di data Ukur Jarak dan sudah digunakan " .
                            "(Kode: {$dm->registration_code}). " .
                            "Periksa halaman /ukur-jarak atau hubungi Administrator.";
                    }
                    $this->addError("personalForm.$field", $msg);
                    $dmErrors["personalForm.$field"] = $msg;
                }

                if (!empty($dmErrors)) {
                    throw \Illuminate\Validation\ValidationException::withMessages($dmErrors);
                }
            }
        } elseif ($this->currentStep == 3) $this->addressForm->validate();
        elseif ($this->currentStep == 4) $this->parentForm->validate();
        elseif ($this->currentStep == 7) {
            $this->validate([
                'uploadedFiles.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:20480',
            ], [
                'uploadedFiles.*.max' => 'Ukuran berkas maksimal 20MB.',
                'uploadedFiles.*.mimes' => 'Format berkas harus JPG, PNG, WEBP, atau PDF.',
            ]);

            $errors = [];

            // Panitia: Berkas bersifat opsional (kecuali KIP jika status bantuan aktif)
            $uploadedTypes = [];
            foreach ($this->uploadedFiles as $index => $file) {
                if ($file && isset($this->docForm->documents_data[$index])) {
                    $uploadedTypes[] = $this->docForm->documents_data[$index]['jenis_dokumen'];
                }
            }

            // Validasi Panitia: Jika punya KIP, wajib upload kartu KIP
            if ($this->docForm->punya_kip && !in_array('KIP', $uploadedTypes)) {
                $errors['KIP'] = 'Kartu KIP/PIP wajib diunggah karena status bantuan aktif.';
            }

            if (!empty($errors)) {
                $msg = implode(' ', $errors);
                $this->addError('docForm.documents_data', $msg);
                throw \Illuminate\Validation\ValidationException::withMessages(['docForm.documents_data' => $msg]);
            }
        }
    }

    public function confirmSave() { $this->validateStep(); $this->showConfirmModal = true; }
    public function resetRegistration() { return redirect()->route('pendaftaran'); }

    public function save()
    {
        $this->showConfirmModal = false;
        if (!get_setting('enable_pendaftaran_panitia', true)) {
            session()->flash('error', 'Mohon maaf, penginputan pendaftaran oleh panitia saat ini sedang dinonaktifkan.'); return;
        }

        $this->validateStep();
        DB::beginTransaction();
        try {
            // === SAFETY NET: Re-check duplikat NIK/NISN sebelum insert (mencegah race condition) ===
            $conflictStudent = Student::where('academic_year_id', $this->academic_year_id)
                ->where(function ($q) {
                    $q->where('nik', $this->personalForm->nik)
                      ->orWhere('nisn', $this->personalForm->nisn);
                })->first();
            if ($conflictStudent) {
                DB::rollBack();
                $field = ($conflictStudent->nik === $this->personalForm->nik) ? 'nik' : 'nisn';
                session()->flash('error', strtoupper($field) . ' sudah terdaftar (No: ' . $conflictStudent->no_pendaftaran . '). Pendaftaran dibatalkan.');
                return;
            }

            if ($this->isAutoNumbering) {
                $pathPrefix = AdmissionPath::find($this->regForm->admission_path_id)?->prefix_panitia ?? '';
                $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                    ->where('school_info_id', $this->school_info_id)
                    ->where('no_pendaftaran', 'like', $pathPrefix . '%')
                    ->lockForUpdate()
                    ->orderBy('no_pendaftaran', 'desc')
                    ->first();
                $nextNumber = 1;
                if ($lastStudent) {
                    preg_match('/\d+/', str_replace($pathPrefix, '', $lastStudent->no_pendaftaran), $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }
                while (true) {
                    $candidateNo = $pathPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->where('school_info_id', $this->school_info_id)->exists()) {
                        $this->regForm->no_pendaftaran = $candidateNo; break;
                    }
                    $nextNumber++;
                }
            }

            
            // NEW LOGIC: Create Distance Measurement on-the-fly for Panitia
            $admissionPath = AdmissionPath::find($this->regForm->admission_path_id);
            if ($admissionPath?->dasar_seleksi === 'jarak' && $this->has_measured_distance === false) {
                // Generate a 6-digit code
                do {
                    $code = strtoupper(\Illuminate\Support\Str::random(6));
                } while (DistanceMeasurement::where('registration_code', $code)->exists());

                $newMeasurement = DistanceMeasurement::create([
                    'registration_code' => $code,
                    'nama_lengkap' => $this->personalForm->nama_lengkap,
                    'nik' => $this->personalForm->nik,
                    'nisn' => $this->personalForm->nisn,
                    'jarak_meter' => $this->temp_jarak_meter,
                    'school_of_origin_id' => $this->regForm->school_of_origin_id,
                    'school_info_id' => $this->school_info_id,
                    'academic_year_id' => $this->academic_year_id,
                    'created_by' => auth()->id(),
                    'source' => 'pendaftaran', 
                    'is_used' => true,
                ]);

                if ($this->temp_bukti_jarak) {
                    $subfolder = \Illuminate\Support\Str::slug($newMeasurement->nama_lengkap . ' ' . ($newMeasurement->nisn ?? $newMeasurement->registration_code));
                    $path = $this->temp_bukti_jarak->store('distance-docs/' . $subfolder, 'public');
                    $newMeasurement->update(['bukti_jarak' => $path]);
                }

                $this->distance_measurement_id = $newMeasurement->id;
                $this->selected_measurement = $newMeasurement;
                $this->periodicForm->jarak_sekolah_meter = $newMeasurement->jarak_meter;
            }

            $studentData = array_merge(
                $this->regForm->all(), $this->personalForm->all(), $this->addressForm->all(), $this->periodicForm->all(),
                [
                    'school_info_id' => $this->school_info_id, 'academic_year_id' => $this->academic_year_id,
                    'created_by' => auth()->id(), 'password' => bcrypt($this->personalForm->nisn),
                    'punya_kip' => $this->docForm->punya_kip, 'nomor_kip' => $this->docForm->nomor_kip,
                    'penerima_kip' => $this->docForm->penerima_kip, 'alasan_menolak_pip' => $this->docForm->alasan_menolak_pip,
                    'distance_measurement_id' => $this->distance_measurement_id,
                ]
            );
            unset($studentData['searchOriginSchool']);

            // Data Cleansing: Convert empty strings to null for numeric columns
            $numericFields = ['tinggi_badan', 'berat_badan', 'lingkar_kepala', 'jarak_sekolah_meter', 'waktu_tempuh_menit', 'jumlah_saudara_kandung', 'anak_ke'];
            foreach ($numericFields as $field) {
                if (isset($studentData[$field]) && $studentData[$field] === '') {
                    $studentData[$field] = null;
                }
            }

            $student = Student::create($studentData);

            if ($this->distance_measurement_id) {
                $syncData = ['is_used' => true];
                // Auto-Sync: lengkapi data ukur jarak yang kosong dengan data dari form pendaftaran
                $measurement = DistanceMeasurement::find($this->distance_measurement_id);
                if ($measurement) {
                    if (empty($measurement->nik) && !empty($this->personalForm->nik)) {
                        $syncData['nik'] = $this->personalForm->nik;
                    }
                    if (empty($measurement->nisn) && !empty($this->personalForm->nisn)) {
                        $syncData['nisn'] = $this->personalForm->nisn;
                    }
                }
                DistanceMeasurement::where('id', $this->distance_measurement_id)->update($syncData);
            }

            // Data Cleansing untuk form Orang Tua
            $parentData = $this->parentForm->all();
            $parentNumericFields = ['nik_ayah', 'tahun_lahir_ayah', 'penghasilan_ayah', 'nik_ibu', 'tahun_lahir_ibu', 'penghasilan_ibu', 'nik_wali', 'tahun_lahir_wali', 'penghasilan_wali'];
            foreach ($parentNumericFields as $field) {
                if (isset($parentData[$field]) && $parentData[$field] === '') {
                    $parentData[$field] = null;
                }
            }
            $student->parent()->create($parentData);

            $student->grade()->create($this->academicForm->grade_data);
            foreach ($this->academicForm->achievements_data as $ach) {
                unset($ach['file_piagam']);
                if (!isset($ach['jenis'])) {
                    $ach['jenis'] = 'Perorangan';
                }
                $student->achievements()->create($ach);
            }
            foreach ($this->docForm->welfares_data as $wel) { $student->welfares()->create($wel); }

            $subfolder = \Illuminate\Support\Str::slug($student->nama_lengkap . ' ' . $student->nisn);
            $folder = 'student-docs/' . $subfolder;

            foreach ($this->docForm->documents_data as $index => $doc) {
                $file = $this->uploadedFiles[$index] ?? null;
                if ($file) {
                    $path = $this->storeCompressedFile($file, $folder, $student, $doc['jenis_dokumen']);
                    $student->documents()->create(['jenis_dokumen' => $doc['jenis_dokumen'], 'file_path' => $path]);
                }
            }

            // Berkas Jalur logic
            if ($this->has_measured_distance && $this->distance_measurement_id) {
                if ($this->selected_measurement && $this->selected_measurement->bukti_jarak) {
                    $student->documents()->create(['jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)', 'file_path' => $this->selected_measurement->bukti_jarak, 'status' => 'valid']);
                }
            } else {
                if ($this->temp_bukti_jarak) {
                    $filePath = $this->storeCompressedFile($this->temp_bukti_jarak, $folder, $student, 'Bukti Jarak (Surat Domisili/KK)');
                    $student->documents()->create(['jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)', 'file_path' => $filePath]);
                }
            }

            // Simpan Rapor & TKA
            if ($this->berkas_rapor) {
                $path = $this->storeCompressedFile($this->berkas_rapor, $folder, $student, 'Rapor');
                $student->documents()->create(['jenis_dokumen' => 'Rapor', 'file_path' => $path]);
            }
            if ($this->berkas_tka) {
                $path = $this->storeCompressedFile($this->berkas_tka, $folder, $student, 'Hasil TKA');
                $student->documents()->create(['jenis_dokumen' => 'Hasil TKA', 'file_path' => $path]);
            }

            // Simpan Piagam Prestasi
            foreach ($this->academicForm->achievements_data as $index => $ach) {
                if (!empty($ach['file_piagam'])) {
                    $path = $this->storeCompressedFile($ach['file_piagam'], $folder, $student, 'Piagam Prestasi ' . ($index + 1));
                    $student->documents()->create(['jenis_dokumen' => 'Piagam Prestasi ' . ($index + 1), 'file_path' => $path]);
                }
            }

            DB::commit();
            $this->newStudentId = $student->id; $this->showSuccessModal = true;
        } catch (\Exception $e) {
            DB::rollBack(); session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function saveQuickSchool()
    {
        $this->validate(['new_school_nama' => 'required|min:3', 'new_school_npsn' => 'nullable|numeric|digits:8']);
        $school = SchoolOfOrigin::create(['nama' => $this->new_school_nama, 'npsn' => $this->new_school_npsn, 'school_info_id' => $this->school_info_id, 'academic_year_id' => $this->academic_year_id]);
        $this->regForm->school_of_origin_id = $school->id; $this->regForm->searchOriginSchool = $school->nama;
        $this->showQuickSchoolModal = false; $this->reset(['new_school_nama', 'new_school_npsn']);

        // Refresh daftar sekolah agar sekolah baru muncul di pencarian
        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')->select('id', 'nama', 'npsn')->get()->toArray();
    }

    public function selectSchool($id, $nama) { $this->regForm->school_of_origin_id = $id; $this->regForm->searchOriginSchool = $nama; }
    public function clearSchool() { $this->regForm->school_of_origin_id = null; $this->regForm->searchOriginSchool = ''; }

    public function render()
    {
        // Update dasar seleksi berdasarkan jalur yang dipilih
        $this->selectedDasarSeleksi = collect($this->admissionPaths)->firstWhere('id', $this->regForm->admission_path_id)['dasar_seleksi'] ?? null;

        return view('livewire.frontend-registration-v3', [
            'admissionPaths' => $this->admissionPaths,
            'registrationDates' => $this->registrationDatesFormatted,
            'isBlocked' => auth()->check() && auth()->user()->hasAnyRole(['panitia', 'input_peserta']) && !get_setting('enable_pendaftaran_panitia', true),
            'schedule' => $this->schedule
        ]);
    }

    private function storeCompressedFile($file, $folder, $student, $type = 'berkas')
    {
        $extension = strtolower($file->extension());
        $baseFileName = \Illuminate\Support\Str::slug($type) . '-' . \Illuminate\Support\Str::slug(explode(' ', $student->nama_lengkap)[0]) . '-' . $student->nisn . '-' . time();
        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $image = \Intervention\Image\ImageManager::gd()->read($file->getRealPath());
                if ($image->width() > 1200) $image->scale(width: 1200);
                $path = $folder . '/' . $baseFileName . '.jpg';
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$image->toJpeg(75));
                return $path;
            } catch (\Exception $e) {}
        }
        return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public');
    }
}
