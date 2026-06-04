<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\SchoolInfo;
use App\Models\AppSetting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\DistanceMeasurement;

class MandiriRegistrationV3 extends Component
{
    use WithFileUploads;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps = 7;
    
    // Form Objects
    public \App\Livewire\Forms\RegistrationDataForm $regForm;
    public \App\Livewire\Forms\PersonalDataForm $personalForm;
    public \App\Livewire\Forms\AddressContactForm $addressForm;
    public \App\Livewire\Forms\ParentDataForm $parentForm;
    public \App\Livewire\Forms\PeriodicDataForm $periodicForm;
    public \App\Livewire\Forms\AcademicDataForm $academicForm;
    public \App\Livewire\Forms\DocumentWelfareForm $docForm;
    
    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;

    // Static data (loaded once in mount)
    public $admissionPaths = [];
    public $schedule = null;
    public $allSchoolsOfOrigin = [];
    
    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;

    public bool $isAlreadyRegistered = false;
    public string $existingStatus = '';
    public bool $isMandiriDisabled = false;
    public $student = null;

    // System Settings
    public $isAutoNumbering = false;
    public $autoNumberPrefix = '';

    // Cached Bobot (loaded once in mount, not per-request)
    public float $bobotRapot = 25;
    public float $bobotTka = 75;
    public $skor_prestasi = [];

    // Ukur Jarak Integration (Mandiri)
    public $has_measured_distance = null;
    public $search_ukur_jarak = '';
    public $distance_measurement_id = null;
    public $selected_measurement = null;

    // File Uploads (Step 1)
    public $berkas_rapor;
    public $berkas_tka;

    // File Uploads untuk Berkas Dokumen (indexed by document row index)
    public $uploadedFiles = [];
    public $selectedDasarSeleksi = null;

    public function mount(): void
    {
        // Cek apakah pendaftaran mandiri diaktifkan
        $this->isMandiriDisabled = AppSetting::where('key', 'enable_pendaftaran_mandiri')->first()?->value === '0';

        // Cek jika sudah terdaftar/login sebagai siswa
        if (Auth::guard('student')->check()) {
            $this->student = Auth::guard('student')->user();
            $this->isAlreadyRegistered = true;
            $this->existingStatus = $this->student->status_seleksi;
            return;
        }

        $school = app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first();
        $year = AcademicYear::where('is_aktif', true)->first();

        $this->school_info_id = $school?->id;
        $this->school_name = $school?->nama_sekolah ?? '-';
        $this->academic_year_id = $year?->id;
        $this->academic_year_name = $year?->nama ?? '-';
        $this->regForm->tanggal_mendaftar = now()->format('Y-m-d');

        // AUTO-FILL dari Google Session atau Authenticated User
        if (session()->has('google_auth_data')) {
            $googleData = session('google_auth_data');
            $this->personalForm->nama_lengkap = $googleData['name'] ?? '';
            $this->personalForm->email = $googleData['email'] ?? '';
        } elseif (Auth::check()) {
            $this->personalForm->email = Auth::user()->email;
            $this->personalForm->nama_lengkap = Auth::user()->name ?? Auth::user()->nama_lengkap;
        }

        // Load Settings (Independent/Mandiri version)
        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto_mandiri')->first()?->value == '1';
        $this->autoNumberPrefix = ''; // Prefix now depends on path
        
        if ($this->isAutoNumbering) {
            $this->regForm->no_pendaftaran = 'Otomatis (Sistem)';
        } else {
            $this->regForm->no_pendaftaran = '';
        }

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
        // Hanya jalur yang aktif yang ditampilkan ke siswa
        $this->admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)
            ->where('status', true)
            ->orderBy('urutan')
            ->get();
        $this->schedule = \App\Models\PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();

        // Load semua data sekolah asal satu kali untuk pencarian Alpine.js client-side
        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')
            ->select('id', 'nama', 'npsn')
            ->get()
            ->toArray();

        // Inisialisasi daftar berkas wajib (Siswa Mandiri)
        $this->docForm->documents_data = [
            ['jenis_dokumen' => 'KK', 'file_path' => null],
            ['jenis_dokumen' => 'Akta', 'file_path' => null],
            ['jenis_dokumen' => 'Ijazah', 'file_path' => null],
            ['jenis_dokumen' => 'Pas Foto', 'file_path' => null],
        ];

        // Inisialisasi array file upload sejumlah dokumen awal
        $this->uploadedFiles = array_fill(0, count($this->docForm->documents_data), null);
        $this->selectedDasarSeleksi = null;
    }

    // Logic Observers
    public function updated($property)
    {
        if (str_contains($property, 'academicForm')) {
            $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
        }

        if ($property === 'regForm.admission_path_id') {
            $path = AdmissionPath::find($this->regForm->admission_path_id);
            $this->selectedDasarSeleksi = $path?->dasar_seleksi;
            
            if ($path && !$this->isAutoNumbering && empty($this->regForm->no_pendaftaran)) {
                $this->regForm->no_pendaftaran = $path->prefix_mandiri ?? '';
            }
            $this->has_measured_distance = null;
            $this->clearUkurJarakSelection();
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
            // Hapus baris KIP jika ada
            foreach($this->docForm->documents_data as $i => $d) {
                if($d['jenis_dokumen'] === 'KIP') {
                    unset($this->docForm->documents_data[$i]);
                    unset($this->uploadedFiles[$i]);
                }
            }
            $this->docForm->documents_data = array_values($this->docForm->documents_data);
            $this->uploadedFiles = array_values($this->uploadedFiles);
        } else {
            // Tambah baris KIP jika belum ada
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
        if ($field === 'berkas_rapor') {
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

    // Ukur Jarak Integration Logic (Mandiri)
    public function getUkurJarakStudentsProperty()
    {
        if (strlen($this->search_ukur_jarak) < 6) return [];
        return DistanceMeasurement::where('school_info_id', $this->school_info_id)
            ->where('is_used', false)
            ->whereRaw('LOWER(registration_code) = ?', [strtolower(trim($this->search_ukur_jarak))])
            ->take(1)->get();
    }

    public function getSelectedDasarSeleksiProperty()
    {
        return AdmissionPath::where('id', $this->regForm->admission_path_id)->first()?->dasar_seleksi;
    }

    public function getSelectedPathNameProperty()
    {
        return AdmissionPath::where('id', $this->regForm->admission_path_id)->first()?->nama;
    }

    public function selectUkurJarakStudent($id)
    {
        $measurement = DistanceMeasurement::find($id);
        if ($measurement) {
            $this->distance_measurement_id = $id;
            $this->selected_measurement = $measurement;
            $this->personalForm->nama_lengkap = $measurement->nama_lengkap;
            $this->personalForm->nik = $measurement->nik;
            $this->personalForm->nisn = $measurement->nisn;
            $this->periodicForm->jarak_sekolah_meter = $measurement->jarak_meter;
            
            // Auto-fill Sekolah Asal
            $this->regForm->school_of_origin_id = $measurement->school_of_origin_id;
            $this->regForm->searchOriginSchool = $measurement->schoolOfOrigin?->nama ?? '';
        }
    }

    public function clearUkurJarakSelection() { $this->distance_measurement_id = null; $this->selected_measurement = null; $this->search_ukur_jarak = ''; }

    public function nextStep(): void
    {
        $this->validateStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
        }
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function validateStep(): void
    {
        if ($this->currentStep == 1) {
            $this->regForm->validate();

            // Logic: Block if Jarak and not measured
            if ($this->selectedDasarSeleksi === 'jarak') {
                if ($this->has_measured_distance === null) {
                    $this->addError('has_measured_distance', 'Mohon tentukan status pengukuran jarak Anda.');
                    throw \Illuminate\Validation\ValidationException::withMessages(['has_measured_distance' => 'Mohon tentukan status pengukuran jarak Anda.']);
                }
                
                if ($this->has_measured_distance === false) {
                    $pathName = $this->selectedPathName ?? 'Jalur Jarak';
                    $errMsg = 'Mohon maaf, Anda wajib melakukan pengukuran jarak melalui Panitia terlebih dahulu sebelum mendaftar di ' . $pathName . '.';
                    $this->addError('has_measured_distance', $errMsg);
                    throw \Illuminate\Validation\ValidationException::withMessages(['has_measured_distance' => $errMsg]);
                }

                if ($this->has_measured_distance === true && !$this->distance_measurement_id) {
                    $this->addError('search_ukur_jarak', 'Silakan cari dan pilih data pengukuran jarak Anda.');
                    throw \Illuminate\Validation\ValidationException::withMessages(['search_ukur_jarak' => 'Silakan cari dan pilih data pengukuran jarak Anda.']);
                }
            }

            // Validation for Mandiri scores
            if ($this->selectedDasarSeleksi === 'nilai') {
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

            // Validasi piagam jika ada prestasi (berkas_rapor/tka divalidasi di step 6)
            if (!empty($this->academicForm->achievements_data)) {
                $this->validate([
                    'academicForm.achievements_data.*.file_piagam' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
                ], [
                    'academicForm.achievements_data.*.file_piagam.required' => 'Piagam prestasi wajib diunggah jika Anda menambahkan data prestasi.',
                    'academicForm.achievements_data.*.file_piagam.max' => 'Ukuran berkas Piagam maksimal 20MB.',
                ]);
            }

        } elseif ($this->currentStep == 2) {
            $this->personalForm->validate();

            // === CEK 1: Duplikat NIK/NISN di tabel students (scoped per tahun ajaran aktif) ===
            // Dicek TERPISAH per field agar masing-masing bisa tampil error sendiri.
            $dupErrors = [];

            $nikConflict  = Student::where('academic_year_id', $this->academic_year_id)
                ->where('nik', $this->personalForm->nik)->first();
            $nisnConflict = Student::where('academic_year_id', $this->academic_year_id)
                ->where('nisn', $this->personalForm->nisn)->first();

            foreach ([['field' => 'nik', 'conflict' => $nikConflict], ['field' => 'nisn', 'conflict' => $nisnConflict]] as $check) {
                $conflict = $check['conflict'];
                $field    = $check['field'];
                $label    = strtoupper($field);
                if (!$conflict) continue;

                $msg = match($conflict->status_seleksi) {
                    'withdrawn' =>
                        "$label ini sebelumnya mencabut berkas (No: {$conflict->no_pendaftaran}). " .
                        "Silakan hubungi Panitia untuk memulihkan atau menghapus data tersebut.",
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
                               "Silakan login menggunakan NISN Anda atau hubungi Panitia.";
                    })(),
                };
                $this->addError("personalForm.$field", $msg);
                $dupErrors["personalForm.$field"] = $msg;
            }

            if (!empty($dupErrors)) {
                throw \Illuminate\Validation\ValidationException::withMessages($dupErrors);
            }

            // === CEK 2: Duplikat NIK/NISN di tabel distance_measurements ===
            // Jika siswa menggunakan data ukur jarak (distance_measurement_id terisi), abaikan cek duplikat untuk data ukur jaraknya sendiri.
            if (!$this->distance_measurement_id) {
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

                    if (!$dm->is_used) {
                        $msg = "$label ini sudah ada di data Ukur Jarak. " .
                            "Jika mendaftar jalur yang membutuhkan jarak, silakan kembali ke Langkah 1 dan pilih 'Sudah Ukur Jarak'. " .
                            "Jika ada kendala, hubungi Panitia.";
                    } else {
                        $msg = "$label ini sudah ada di data Ukur Jarak dan sudah digunakan. " .
                            "Silakan hubungi Panitia.";
                    }
                    $this->addError("personalForm.$field", $msg);
                    $dmErrors["personalForm.$field"] = $msg;
                }

                if (!empty($dmErrors)) {
                    throw \Illuminate\Validation\ValidationException::withMessages($dmErrors);
                }
            }

        } elseif ($this->currentStep == 3) {
            $this->addressForm->validate();
        } elseif ($this->currentStep == 4) {
            $this->parentForm->validate();
        } elseif ($this->currentStep == 6) {
            // Validasi berkas Rapor & TKA (wajib untuk semua jalur mandiri)
            $this->validate([
                'berkas_rapor' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
                'berkas_tka'   => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480',
            ], [
                'berkas_rapor.required' => 'Scan Rapor wajib diunggah.',
                'berkas_rapor.max'      => 'Ukuran Rapor maksimal 20MB.',
                'berkas_tka.required'   => 'Hasil TKA wajib diunggah.',
                'berkas_tka.max'        => 'Ukuran TKA maksimal 20MB.',
            ]);
        } elseif ($this->currentStep == 7) {
            $errors = [];

            // KK, Akta, Ijazah, Rapor, Hasil TKA WAJIB untuk Siswa
            $uploadedTypes = [];
            foreach ($this->uploadedFiles as $index => $file) {
                if ($file && isset($this->docForm->documents_data[$index])) {
                    $uploadedTypes[] = $this->docForm->documents_data[$index]['jenis_dokumen'];
                }
            }

            if (!in_array('KK', $uploadedTypes)) $errors['KK'] = 'Kartu Keluarga wajib diunggah.';
            if (!in_array('Akta', $uploadedTypes)) $errors['Akta'] = 'Akta Kelahiran wajib diunggah.';
            if (!in_array('Ijazah', $uploadedTypes)) $errors['Ijazah'] = 'Ijazah / SKL wajib diunggah.';
            // berkas_rapor & berkas_tka diupload via properti terpisah (bukan uploadedFiles)
            if (!$this->berkas_rapor) $errors['Rapor'] = 'Scan Rapor wajib diunggah (upload di langkah Nilai).';
            if (!$this->berkas_tka) $errors['TKA'] = 'Hasil TKA wajib diunggah (upload di langkah Nilai).';
            
            // KIP WAJIB jika punya KIP
            if ($this->docForm->punya_kip && !in_array('KIP', $uploadedTypes)) {
                $errors['KIP'] = 'Kartu KIP/PIP wajib diunggah.';
            }

            if (!empty($errors)) {
                $msg = implode(' ', $errors);
                $this->addError('docForm.documents_data', $msg);
                throw \Illuminate\Validation\ValidationException::withMessages(['docForm.documents_data' => $msg]);
            }
        }
    }

    public function save()
    {
        $this->validateStep();
        
        DB::beginTransaction();
        try {
            // === SAFETY NET: Re-check duplikat NIK/NISN sebelum insert (mencegah race condition) ===
            $nikConflict  = Student::where('academic_year_id', $this->academic_year_id)->where('nik', $this->personalForm->nik)->first();
            $nisnConflict = Student::where('academic_year_id', $this->academic_year_id)->where('nisn', $this->personalForm->nisn)->first();
            if ($nikConflict || $nisnConflict) {
                DB::rollBack();
                $field = $nikConflict ? 'NIK' : 'NISN';
                session()->flash('error', "$field sudah terdaftar di data siswa. Pendaftaran dibatalkan.");
                return;
            }

            if (!$this->distance_measurement_id) {
                $nikDm = DistanceMeasurement::where('academic_year_id', $this->academic_year_id)->where('nik', $this->personalForm->nik)->first();
                $nisnDm = DistanceMeasurement::where('academic_year_id', $this->academic_year_id)->where('nisn', $this->personalForm->nisn)->first();
                if ($nikDm || $nisnDm) {
                    DB::rollBack();
                    $field = $nikDm ? 'NIK' : 'NISN';
                    session()->flash('error', "$field sudah terdaftar di data ukur jarak. Pendaftaran dibatalkan.");
                    return;
                }
            }

            if ($this->isAutoNumbering) {
                $pathPrefix = AdmissionPath::find($this->regForm->admission_path_id)?->prefix_mandiri ?? '';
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
                        $this->regForm->no_pendaftaran = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }
            }

            $studentData = array_merge(
                $this->regForm->all(),
                $this->personalForm->all(),
                $this->addressForm->all(),
                $this->periodicForm->all(),
                [
                    'school_info_id' => $this->school_info_id,
                    'academic_year_id' => $this->academic_year_id,
                    'password' => bcrypt($this->personalForm->nisn),
                    'google_id' => session('google_auth_data.google_id'),
                    'avatar' => session('google_auth_data.avatar'),
                    'punya_kip' => $this->docForm->punya_kip,
                    'nomor_kip' => $this->docForm->nomor_kip,
                    'penerima_kip' => $this->docForm->penerima_kip,
                    'alasan_menolak_pip' => $this->docForm->alasan_menolak_pip,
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

            // Berkas Jalur
            if ($this->has_measured_distance && $this->distance_measurement_id) {
                if ($this->selected_measurement && $this->selected_measurement->bukti_jarak) {
                    $student->documents()->create(['jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)', 'file_path' => $this->selected_measurement->bukti_jarak, 'status' => 'valid']);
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
            session()->forget('google_auth_data');
            Auth::guard('student')->login($student);
            return redirect()->route('student.dashboard')->with('success', 'Pendaftaran berhasil!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function saveQuickSchool()
    {
        $this->validate(['new_school_nama' => 'required|min:3', 'new_school_npsn' => 'nullable|numeric|digits:8']);
        $school = SchoolOfOrigin::create(['nama' => $this->new_school_nama, 'npsn' => $this->new_school_npsn, 'school_info_id' => $this->school_info_id, 'academic_year_id' => $this->academic_year_id]);
        $this->regForm->school_of_origin_id = $school->id;
        $this->regForm->searchOriginSchool = $school->nama;
        $this->showQuickSchoolModal = false;
        $this->reset(['new_school_nama', 'new_school_npsn']);

        // Refresh daftar sekolah agar sekolah baru muncul di pencarian
        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')->select('id', 'nama', 'npsn')->get()->toArray();
    }

    public function selectSchool($id, $nama) { $this->regForm->school_of_origin_id = $id; $this->regForm->searchOriginSchool = $nama; }
    public function clearSchool() { $this->regForm->school_of_origin_id = null; $this->regForm->searchOriginSchool = ''; }

    public function render()
    {
        // Update dasar seleksi berdasarkan jalur yang dipilih
        $this->selectedDasarSeleksi = collect($this->admissionPaths)->firstWhere('id', $this->regForm->admission_path_id)['dasar_seleksi'] ?? null;

        return view('livewire.mandiri-registration-v3', [
            'admissionPaths' => $this->admissionPaths,
            'registrationDates' => [now()->format('Y-m-d') => now()->locale('id')->isoFormat('dddd, D MMMM YYYY')],
            'schedule' => $this->schedule
        ]);
    }

    private function storeCompressedFile($file, $folder, $student, $type = 'berkas')
    {
        $extension = strtolower($file->extension());
        $cleanJenis = \Illuminate\Support\Str::slug($type ?: 'berkas');
        $firstName = \Illuminate\Support\Str::slug(explode(' ', $student->nama_lengkap)[0]);
        $baseFileName = $cleanJenis . '-' . $firstName . '-' . $student->nisn . '-' . time();

        if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
            try {
                $manager = \Intervention\Image\ImageManager::gd();
                $image = $manager->read($file->getRealPath());
                if ($image->width() > 1200) $image->scale(width: 1200);
                $fileName = $baseFileName . '.jpg';
                $path = $folder . '/' . $fileName;
                $encoded = $image->toJpeg(75);
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$encoded);
                return $path;
            } catch (\Exception $e) { return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public'); }
        }
        return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public');
    }
}
