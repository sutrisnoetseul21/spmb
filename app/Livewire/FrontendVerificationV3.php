<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\SchoolInfo;
use App\Models\AppSetting;
use App\Models\DistanceMeasurement;
use App\Models\StatusChangeHistory;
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

class FrontendVerificationV3 extends Component
{
    use WithFileUploads;

    public RegistrationDataForm $regForm;
    public PersonalDataForm $personalForm;
    public AddressContactForm $addressForm;
    public ParentDataForm $parentForm;
    public PeriodicDataForm $periodicForm;
    public AcademicDataForm $academicForm;
    public DocumentWelfareForm $docForm;

    // Student being verified
    public Student $student;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps = 7;

    // Edit Mode
    public bool $isEditing = false;
    public string $mode = 'verify'; // 'verify', 'view', 'edit'
    public bool $readonly = false;

    // Verification Modal State
    public bool $showVerificationModal = false;
    public bool $showSuccessVerificationModal = false;
    public string $verificationStatus = 'verified';
    public string $verificationReason = '';
    public array $verificationCheckboxes = [];

    // Penomoran Panitia saat Verifikasi
    public bool $changeToPanitiaNumber = false;
    public string $newPanitiaNumber = '';
    public bool $isMandiriNumber = false;

    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;
    public $selectedDasarSeleksi;

    // Static data
    public $admissionPaths = [];
    public $registrationDatesFormatted = [];
    public $schedule = null;
    public $allSchoolsOfOrigin = [];
    public $allMeasurements = [];
    public $distance_measurement_id = null;
    public $selected_measurement = null;
    public $has_measured_distance = null;
    public $temp_jarak_meter;
    public $temp_bukti_jarak;
    public $berkas_rapor;
    public $berkas_tka;
    public $uploadedFiles = [];
    public $replaceFile; // untuk ganti file existing
    public int $replaceTargetDocId = 0;
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;
    public bool $hasPermission = true;
    public bool $isAutoNumbering = false;
    public string $autoNumberPrefix = '';
    public float $bobotRapot = 25;
    public float $bobotTka = 75;
    public $skor_prestasi = [];

    // === DM Sync Warning Modal ===
    public bool $showDmSyncWarning = false;
    public string $pendingStep = '';
    public array $pendingDmSyncFields = [];

    public function mount(Student $student, string $mode = 'verify', bool $readonly = false): void
    {
        $this->mode = $mode;
        $this->readonly = $readonly;
        
        if ($this->mode === 'view') {
            $this->readonly = true;
            $this->isEditing = false;
        } elseif ($this->mode === 'edit') {
            $this->isEditing = true;
            $this->readonly = false;
        }

        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['berkas_siswa'] ?? false) &&
                !(auth()->user()->dashboard_permissions['registrasi'] ?? false)) {
                $this->hasPermission = false;
                return;
            }
        }

        $this->student = $student->load([
            'admissionPath', 'schoolOfOrigin', 'parent',
            'grade', 'achievements', 'documents', 'welfares',
            'distanceMeasurement'
        ]);

        $school = $student->schoolInfo ?? (app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first());
        $year = AcademicYear::where('is_aktif', true)->first();

        $this->school_info_id = $school?->id;
        $this->school_name = $school?->nama_sekolah ?? '-';
        $this->academic_year_id = $year?->id;
        $this->academic_year_name = $year?->nama ?? '-';

        $this->bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $this->bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->autoNumberPrefix = $student->admissionPath?->prefix_panitia ?? '';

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

        $this->admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)->get();

        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();
        $this->schedule = $schedule;
        if ($schedule) {
            foreach (['tgl_pendaftaran_1','tgl_pendaftaran_2','tgl_pendaftaran_3','tgl_pendaftaran_4'] as $field) {
                if ($schedule->$field) {
                    $this->registrationDatesFormatted[$schedule->$field->format('Y-m-d')] = $schedule->$field->locale('id')->isoFormat('dddd, D MMMM YYYY');
                }
            }
        }

        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')->select('id','nama','npsn')->get()->toArray();
        $this->allMeasurements = DistanceMeasurement::where('school_info_id', $this->school_info_id)
            ->where('is_used', false)->select('id','nama_lengkap','nik','nisn','registration_code','jarak_meter')
            ->orderBy('nama_lengkap')->get()->toArray();

        // Populate forms from student data
        $this->populateForms();
    }

    protected function populateForms(): void
    {
        $s = $this->student;

        // Step 1
        $this->regForm->no_pendaftaran = $s->no_pendaftaran;
        $this->regForm->tanggal_mendaftar = $s->tanggal_mendaftar?->format('Y-m-d');
        $this->regForm->admission_path_id = $s->admission_path_id;
        $this->regForm->school_of_origin_id = $s->school_of_origin_id;
        $this->regForm->searchOriginSchool = $s->schoolOfOrigin?->nama ?? '';
        $this->regForm->status_seleksi = $s->status_seleksi;
        $this->distance_measurement_id = $s->distance_measurement_id;
        if ($s->distance_measurement_id) {
            $this->selected_measurement = $s->distanceMeasurement;
            $this->has_measured_distance = true;
        }

        // Step 2
        $this->personalForm->nama_lengkap = $s->nama_lengkap;
        $this->personalForm->nisn = $s->nisn;
        $this->personalForm->nik = $s->nik;
        $this->personalForm->no_kk = $s->no_kk;
        $this->personalForm->no_reg_akta = $s->no_reg_akta;
        $this->personalForm->jenis_kelamin = $s->jenis_kelamin ?? 'L';
        $this->personalForm->tempat_lahir = $s->tempat_lahir;
        $this->personalForm->tanggal_lahir = $s->tanggal_lahir?->format('Y-m-d');
        $this->personalForm->agama = $s->agama ?? 'Islam';
        $this->personalForm->jumlah_saudara_kandung = $s->jumlah_saudara_kandung ?? 0;
        $this->personalForm->anak_ke = $s->anak_ke ?? 1;
        $this->personalForm->no_hp = $s->no_hp;
        $this->personalForm->email = $s->email;

        // Step 3
        $this->addressForm->alamat_jalan = $s->alamat_jalan;
        $this->addressForm->dusun = $s->dusun;
        $this->addressForm->rt = $s->rt;
        $this->addressForm->rw = $s->rw;
        $this->addressForm->desa_kelurahan = $s->desa_kelurahan;
        $this->addressForm->kecamatan = $s->kecamatan;
        $this->addressForm->kabupaten_kota = $s->kabupaten_kota;
        $this->addressForm->provinsi = $s->provinsi;
        $this->addressForm->kodepos = $s->kodepos;
        $this->addressForm->tempat_tinggal = $s->tempat_tinggal ?? '01) Bersama orang tua';
        $this->addressForm->mode_transportasi = $s->mode_transportasi ?? 'Bersepeda';

        // Step 4
        $parent = $s->parent;
        if ($parent) {
            $this->parentForm->nama_ayah = $parent->nama_ayah;
            $this->parentForm->nik_ayah = $parent->nik_ayah;
            $this->parentForm->tahun_lahir_ayah = $parent->tahun_lahir_ayah;
            $this->parentForm->pendidikan_ayah = $parent->pendidikan_ayah;
            $this->parentForm->pekerjaan_ayah = $parent->pekerjaan_ayah;
            $this->parentForm->penghasilan_ayah = $parent->penghasilan_ayah;
            $this->parentForm->nama_ibu = $parent->nama_ibu;
            $this->parentForm->nik_ibu = $parent->nik_ibu;
            $this->parentForm->tahun_lahir_ibu = $parent->tahun_lahir_ibu;
            $this->parentForm->pendidikan_ibu = $parent->pendidikan_ibu;
            $this->parentForm->pekerjaan_ibu = $parent->pekerjaan_ibu;
            $this->parentForm->penghasilan_ibu = $parent->penghasilan_ibu;
            $this->parentForm->nama_wali = $parent->nama_wali;
            $this->parentForm->nik_wali = $parent->nik_wali;
            $this->parentForm->tahun_lahir_wali = $parent->tahun_lahir_wali;
            $this->parentForm->pendidikan_wali = $parent->pendidikan_wali;
            $this->parentForm->pekerjaan_wali = $parent->pekerjaan_wali;
            $this->parentForm->penghasilan_wali = $parent->penghasilan_wali;
        }

        // Step 5
        $this->periodicForm->tinggi_badan = $s->tinggi_badan;
        $this->periodicForm->berat_badan = $s->berat_badan;
        $this->periodicForm->lingkar_kepala = $s->lingkar_kepala;
        $this->periodicForm->jarak_sekolah_meter = $s->jarak_sekolah_meter;
        $this->periodicForm->waktu_tempuh_menit = $s->waktu_tempuh_menit;

        // Step 6
        $grade = $s->grade;
        if ($grade) {
            $this->academicForm->grade_data = [
                'rata_rata_rapor' => $grade->rata_rata_rapor ?? 0,
                'nilai_tka' => $grade->nilai_tka ?? 0,
                'nilai_tka_mtk' => $grade->nilai_tka_mtk ?? 0,
                'nilai_tka_bindo' => $grade->nilai_tka_bindo ?? 0,
                'skor_prestasi' => $grade->skor_prestasi ?? 0,
                'skor_akhir' => $grade->skor_akhir ?? 0,
            ];
        } else {
            $this->academicForm->grade_data = [
                'rata_rata_rapor' => 0, 'nilai_tka' => 0,
                'nilai_tka_mtk' => 0, 'nilai_tka_bindo' => 0,
                'skor_prestasi' => 0, 'skor_akhir' => 0,
            ];
        }
        $this->academicForm->achievements_data = $s->achievements->map(fn($a) => [
            'nama_lomba' => $a->nama_lomba,
            'tingkat' => $a->tingkat,
            'tahun' => $a->tahun,
            'peringkat' => $a->peringkat,
            'jenis' => 'Perorangan',
            'skor' => $a->skor,
            'file_piagam' => null,
        ])->toArray();

        // Step 7
        $this->docForm->punya_kip = $s->punya_kip ?? false;
        $this->docForm->nomor_kip = $s->nomor_kip;
        $this->docForm->penerima_kip = $s->penerima_kip ?? false;
        $this->docForm->alasan_menolak_pip = $s->alasan_menolak_pip;
        $welfares = $s->welfares ?? collect();
        $this->docForm->welfares_data = $welfares->map(fn($w) => [
            'jenis' => $w->jenis, 'nomor_kartu' => $w->nomor_kartu, 'nama_di_kartu' => $w->nama_di_kartu,
        ])->toArray();

        $docs = $s->documents->whereNotIn('jenis_dokumen', [
            'Rapor','Hasil TKA','Bukti Jarak (Surat Domisili/KK)',
        ])->filter(fn($d) => !str_starts_with($d->jenis_dokumen, 'Piagam'))->values();
        $required = ['KK','Akta','Ijazah','Pas Foto'];
        $existing = $docs->pluck('jenis_dokumen')->toArray();
        $docList = [];
        foreach ($required as $r) {
            $docList[] = ['jenis_dokumen' => $r, 'file_path' => $docs->firstWhere('jenis_dokumen', $r)?->file_path];
        }
        foreach ($docs as $d) {
            if (!in_array($d->jenis_dokumen, $required)) {
                $docList[] = ['jenis_dokumen' => $d->jenis_dokumen, 'file_path' => $d->file_path];
            }
        }
        // Tambahkan doc_id agar bisa delete/replace dari UI
        $docList = array_map(function ($item) use ($s) {
            $rec = $s->documents->firstWhere('jenis_dokumen', $item['jenis_dokumen']);
            $item['doc_id'] = $rec?->id;
            return $item;
        }, $docList);

        $this->docForm->documents_data = $docList;
        $this->uploadedFiles = array_fill(0, count($docList), null);
    }

    public function deleteStudentDoc(int $docId): void
    {
        $doc = \App\Models\StudentDocument::find($docId);
        if ($doc && $doc->student_id === $this->student->id) {
            if ($doc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
            }
            $doc->delete();
            $this->student->load('documents');
            $this->populateForms();
            session()->flash('step_success', 'Berkas berhasil dihapus.');
        }
    }

    public function replaceStudentDoc(int $docId): void
    {
        if (!$this->replaceFile) return;
        $this->validate(['replaceFile' => 'required|file|mimes:jpg,jpeg,png,pdf|max:20480'], [
            'replaceFile.max' => 'Ukuran file maksimal 20MB.',
        ]);
        $doc = \App\Models\StudentDocument::find($docId);
        if ($doc && $doc->student_id === $this->student->id) {
            $subfolder = 'student-docs/' . \Illuminate\Support\Str::slug($this->student->nama_lengkap . ' ' . $this->student->nisn);
            $newPath = $this->storeCompressedFile($this->replaceFile, $subfolder, $this->student, $doc->jenis_dokumen);
            if ($doc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc->file_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->file_path);
            }
            $doc->update(['file_path' => $newPath]);
            $this->student->load('documents');
            $this->populateForms();
            $this->replaceFile = null;
            $this->replaceTargetDocId = 0;
            session()->flash('step_success', 'Berkas berhasil diganti.');
        }
    }

    public function updated($property): void
    {
        if (str_contains($property, 'academicForm')) {
            $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
        }
    }

    // Navigation
    public function nextStep(): void
    {
        if ($this->currentStep < $this->totalSteps) $this->currentStep++;
        if ($this->mode === 'edit') {
            $this->isEditing = true;
        } else {
            $this->isEditing = false;
        }
    }

    public function prevStep(): void
    {
        if ($this->currentStep > 1) $this->currentStep--;
        if ($this->mode === 'edit') {
            $this->isEditing = true;
        } else {
            $this->isEditing = false;
        }
    }

    public function enableEditing(): void
    {
        if ($this->readonly) return;
        $this->isEditing = true;
    }

    public function cancelEditing(): void
    {
        if ($this->mode === 'edit') {
            $this->redirect(route('daftar-peserta'), navigate: true);
            return;
        }
        $this->student->refresh();
        $this->populateForms();
        $this->isEditing = false;
    }

    public function saveAndNext(): void
    {
        // Intercept step 1 & 2 jika ada DM link dan ada perubahan field yang terlink
        if (in_array($this->currentStep, [1, 2]) && $this->hasDmLink()) {
            $changedFields = $this->getDmSyncFields($this->currentStep);
            if (!empty($changedFields)) {
                $this->pendingStep       = 'saveAndNext';
                $this->pendingDmSyncFields = $changedFields;
                $this->showDmSyncWarning = true;
                return; // Tunggu konfirmasi user
            }
        }
        $this->executeSaveAndNext();
    }

    public function confirmDmSync(): void
    {
        $this->showDmSyncWarning = false;
        match ($this->pendingStep) {
            'saveAndNext'  => $this->executeSaveAndNext(),
            'saveLastStep' => $this->executeSaveLastStep(),
            default        => null,
        };
    }

    public function cancelDmSync(): void
    {
        $this->showDmSyncWarning  = false;
        $this->pendingStep        = '';
        $this->pendingDmSyncFields = [];
    }

    private function executeSaveAndNext(): void
    {
        $this->saveCurrentStep();
        if ($this->currentStep < $this->totalSteps) {
            $this->currentStep++;
            if ($this->mode === 'edit') {
                $this->isEditing = true;
            } else {
                $this->isEditing = false;
            }
        }
    }

    private function executeSaveLastStep(): void
    {
        $this->saveCurrentStep();
        $this->isEditing = false;
        if ($this->mode === 'edit') {
            session()->flash('success', 'Data pendaftar ' . $this->student->nama_lengkap . ' berhasil diperbarui.');
            $this->redirect(route('daftar-peserta'), navigate: true);
        }
    }

    /**
     * Cek apakah siswa ini sudah punya link ke distance_measurement
     */
    private function hasDmLink(): bool
    {
        return !empty($this->student->distance_measurement_id);
    }

    /**
     * Cek field apa yang berubah dibanding data DM terkait (step 1 & 2)
     * Return array of ['label' => ..., 'lama' => ..., 'baru' => ...]
     */
    private function getDmSyncFields(int $step): array
    {
        $dm = $this->student->distanceMeasurement;
        if (!$dm) return [];
        $fields = [];
        if ($step === 1 && (int)$dm->school_of_origin_id !== (int)$this->regForm->school_of_origin_id) {
            $fields[] = [
                'label' => 'Sekolah Asal',
                'lama'  => $dm->schoolOfOrigin?->nama ?? '-',
                'baru'  => $this->regForm->searchOriginSchool ?? '-',
            ];
        }
        if ($step === 2) {
            if ($dm->nama_lengkap !== $this->personalForm->nama_lengkap)
                $fields[] = ['label' => 'Nama Lengkap', 'lama' => $dm->nama_lengkap, 'baru' => $this->personalForm->nama_lengkap];
            if ($dm->nik !== $this->personalForm->nik)
                $fields[] = ['label' => 'NIK', 'lama' => $dm->nik, 'baru' => '*** (disembunyikan)'];
            if ($dm->nisn !== $this->personalForm->nisn)
                $fields[] = ['label' => 'NISN', 'lama' => $dm->nisn, 'baru' => '*** (disembunyikan)'];
        }
        return $fields;
    }

    /**
     * Tambah log ke students.edit_log untuk setiap step yang disimpan
     * Format: [dd/mm/yyyy HH:MM] NamaUser (step-N): perubahan
     */
    private function appendStudentEditLog(Student $s, int $step, array $changes): void
    {
        if (empty($changes)) return;
        $stepLabel = $step === 0 ? 'verifikasi' : 'step-' . $step;
        $logEntry = '[' . now()->format('d/m/Y H:i') . '] '
            . auth()->user()->name
            . ' (' . $stepLabel . '): '
            . implode('; ', $changes);
        $s->update(['edit_log' => trim(ltrim(($s->edit_log ?? '') . "\n" . $logEntry))]);
        $s->refresh();
    }

    public function saveLastStep(): void
    {
        // Intercept step 1 & 2 jika ada DM link dan ada perubahan
        if (in_array($this->currentStep, [1, 2]) && $this->hasDmLink()) {
            $changedFields = $this->getDmSyncFields($this->currentStep);
            if (!empty($changedFields)) {
                $this->pendingStep       = 'saveLastStep';
                $this->pendingDmSyncFields = $changedFields;
                $this->showDmSyncWarning = true;
                return;
            }
        }
        $this->executeSaveLastStep();
    }

    protected function saveCurrentStep(): void
    {
        DB::transaction(function () {
            $s = $this->student;
            switch ($this->currentStep) {
                case 1:
                    $this->regForm->validate();

                    // Capture data lama untuk log sebelum update
                    $oldSchoolId = $s->school_of_origin_id;
                    $oldSchoolName = $s->schoolOfOrigin?->nama ?? '-';

                    $s->update([
                        'no_pendaftaran'      => $this->regForm->no_pendaftaran,
                        'tanggal_mendaftar'   => $this->regForm->tanggal_mendaftar,
                        'school_of_origin_id' => $this->regForm->school_of_origin_id,
                    ]);
                    $this->saveAchievementsToDb($s);

                    // Log perubahan ke students.edit_log
                    $changes1 = [];
                    if ((int)$oldSchoolId !== (int)$this->regForm->school_of_origin_id)
                        $changes1[] = 'Sekolah Asal: ' . $oldSchoolName . ' → ' . ($this->regForm->searchOriginSchool ?? '-');
                    if (!empty($changes1)) $this->appendStudentEditLog($s, 1, $changes1);
                    elseif ($s->wasChanged()) $this->appendStudentEditLog($s, 1, ['Data pendaftaran diperbarui']);

                    // Sync ke distance_measurements jika ada DM link
                    if ($s->distance_measurement_id && (int)$oldSchoolId !== (int)$this->regForm->school_of_origin_id) {
                        $dm = DistanceMeasurement::find($s->distance_measurement_id);
                        if ($dm) {
                            $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                                . auth()->user()->name
                                . ' (data-siswa): Sekolah Asal: ' . $oldSchoolName . ' → ' . ($this->regForm->searchOriginSchool ?? '-');
                            $dm->update([
                                'school_of_origin_id' => $this->regForm->school_of_origin_id,
                                'keterangan'          => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                            ]);
                        }
                    }
                    break;

                case 2:
                    $this->validate([
                        'personalForm.nama_lengkap' => 'required|string|max:255',
                        'personalForm.nik' => ['required','numeric','digits:16',
                            function($a,$v,$fail) {
                                $e = Student::where('nik',$v)
                                    ->where('id','!=',$this->student->id)
                                    ->where('academic_year_id', $this->academic_year_id)
                                    ->first();
                                if($e) $fail('NIK sudah terdaftar: '.$e->no_pendaftaran);
                            }],
                        'personalForm.nisn' => ['required','numeric','digits:10',
                            function($a,$v,$fail) {
                                $e = Student::where('nisn',$v)
                                    ->where('id','!=',$this->student->id)
                                    ->where('academic_year_id', $this->academic_year_id)
                                    ->first();
                                if($e) $fail('NISN sudah terdaftar: '.$e->no_pendaftaran);
                            }],
                        'personalForm.jenis_kelamin' => 'required|in:L,P',
                        'personalForm.tanggal_lahir' => 'required|date',
                        'personalForm.no_hp'         => 'required|string',
                    ]);

                    // Capture data lama sebelum update
                    $oldNama = $s->nama_lengkap;
                    $oldNik  = $s->nik;
                    $oldNisn = $s->nisn;

                    $s->update($this->personalForm->all());

                    // Log ke students.edit_log
                    $changes2 = [];
                    if ($oldNama !== $this->personalForm->nama_lengkap)
                        $changes2[] = 'Nama: ' . $oldNama . ' → ' . $this->personalForm->nama_lengkap;
                    if ($oldNik !== $this->personalForm->nik)
                        $changes2[] = 'NIK: ' . ($oldNik ?: '-') . ' → ' . ($this->personalForm->nik ?: '-');
                    if ($oldNisn !== $this->personalForm->nisn)
                        $changes2[] = 'NISN: ' . ($oldNisn ?: '-') . ' → ' . ($this->personalForm->nisn ?: '-');
                    if (!empty($changes2)) $this->appendStudentEditLog($s, 2, $changes2);
                    elseif ($s->wasChanged()) $this->appendStudentEditLog($s, 2, ['Data pribadi diperbarui']);

                    // Sync ke distance_measurements jika ada DM link
                    if ($s->distance_measurement_id) {
                        $dm = DistanceMeasurement::find($s->distance_measurement_id);
                        if ($dm) {
                            $dmChanges = [];
                            if ($dm->nama_lengkap !== $this->personalForm->nama_lengkap)
                                $dmChanges[] = 'Nama: ' . $dm->nama_lengkap . ' → ' . $this->personalForm->nama_lengkap;
                            if ($oldNik !== $this->personalForm->nik)
                                $dmChanges[] = 'NIK: ' . ($oldNik ?: '-') . ' → ' . ($this->personalForm->nik ?: '-');
                            if ($oldNisn !== $this->personalForm->nisn)
                                $dmChanges[] = 'NISN: ' . ($oldNisn ?: '-') . ' → ' . ($this->personalForm->nisn ?: '-');

                            if (!empty($dmChanges)) {
                                $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                                    . auth()->user()->name
                                    . ' (data-siswa): ' . implode('; ', $dmChanges);
                                $dm->update([
                                    'nama_lengkap' => $this->personalForm->nama_lengkap,
                                    'nik'          => $this->personalForm->nik,
                                    'nisn'         => $this->personalForm->nisn,
                                    'keterangan'   => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                                ]);
                            }
                        }
                    }
                    break;

                case 3:
                    $this->addressForm->validate();
                    $s->update($this->addressForm->all());
                    $this->appendStudentEditLog($s, 3, ['Data alamat & kontak diperbarui']);
                    break;

                case 4:
                    $this->parentForm->validate();
                    if ($s->parent) $s->parent()->update($this->parentForm->all());
                    else $s->parent()->create($this->parentForm->all());
                    $this->appendStudentEditLog($s, 4, ['Data orang tua/wali diperbarui']);
                    break;

                case 5:
                    $this->periodicForm->validate();
                    $oldJarak = $s->jarak_sekolah_meter;
                    $s->update($this->periodicForm->all());
                    $changes5 = [];
                    if ((string)$oldJarak !== (string)$this->periodicForm->jarak_sekolah_meter)
                        $changes5[] = 'Jarak Sekolah: ' . ($oldJarak ?? '-') . 'm → ' . ($this->periodicForm->jarak_sekolah_meter ?? '-') . 'm';
                    $this->appendStudentEditLog($s, 5, $changes5 ?: ['Data berkala (tinggi, berat, dll) diperbarui']);
                    break;

                case 6:
                    $this->academicForm->calculateTotalScore($this->bobotRapot, $this->bobotTka);
                    if ($s->grade) $s->grade()->update($this->academicForm->grade_data);
                    else $s->grade()->create($this->academicForm->grade_data);
                    $this->saveAchievementsToDb($s);
                    $this->appendStudentEditLog($s, 6, ['Data nilai & prestasi akademik diperbarui']);
                    break;

                case 7:
                    $s->update([
                        'punya_kip'           => $this->docForm->punya_kip,
                        'nomor_kip'           => $this->docForm->nomor_kip,
                        'penerima_kip'        => $this->docForm->penerima_kip,
                        'alasan_menolak_pip'  => $this->docForm->alasan_menolak_pip,
                    ]);
                    $this->appendStudentEditLog($s, 7, ['Data KIP/PIP & kesejahteraan diperbarui']);
                    break;
            }
        });
        session()->flash('step_success', 'Data berhasil disimpan.');
    }

    /**
     * Sync achievements_data ke DB: hapus yang lama, buat ulang yang baru.
     */
    protected function saveAchievementsToDb(Student $s): void
    {
        $s->achievements()->delete();
        $folder = 'student-docs/' . \Illuminate\Support\Str::slug($s->nama_lengkap . ' ' . $s->nisn);
        
        foreach ($this->academicForm->achievements_data as $index => $ach) {
            $hasName = !empty(trim($ach['nama_lomba'] ?? ''));
            $hasTingkat = !empty($ach['tingkat'] ?? '');
            
            if ($hasName || $hasTingkat) {
                $s->achievements()->create([
                    'nama_lomba' => $hasName ? $ach['nama_lomba'] : $ach['tingkat'],
                    'tingkat'   => !empty($ach['tingkat']) ? $ach['tingkat'] : '',
                    'tahun'     => $ach['tahun']     ?? date('Y'),
                    'peringkat' => !empty($ach['peringkat']) ? $ach['peringkat'] : '',
                    'skor'      => $ach['skor']      ?? 0,
                ]);

                // Simpan Piagam Prestasi baru jika diunggah
                if (!empty($ach['file_piagam'])) {
                    $jenisDok = 'Piagam Prestasi ' . ($index + 1);
                    // Hapus dokumen piagam yang lama jika ada
                    $oldDoc = $s->documents()->where('jenis_dokumen', $jenisDok)->first();
                    if ($oldDoc) {
                        if ($oldDoc->file_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($oldDoc->file_path)) {
                            \Illuminate\Support\Facades\Storage::disk('public')->delete($oldDoc->file_path);
                        }
                        $oldDoc->delete();
                    }
                    
                    $path = $this->storeCompressedFile($ach['file_piagam'], $folder, $s, $jenisDok);
                    $s->documents()->create(['jenis_dokumen' => $jenisDok, 'file_path' => $path]);
                }
            }
        }
        $s->load(['achievements', 'documents']);
        // Re-populate form agar akademik konsisten
        $this->academicForm->achievements_data = $s->achievements->map(fn($a) => [
            'nama_lomba' => $a->nama_lomba,
            'tingkat'   => $a->tingkat,
            'tahun'     => $a->tahun,
            'peringkat' => $a->peringkat,
            'jenis'     => 'Perorangan',
            'skor'      => $a->skor,
            'file_piagam' => null,
        ])->toArray();
    }

    public function generateNewPanitiaNumber(): void
    {
        if ($this->isAutoNumbering) {
            $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')
                ->orderBy('no_pendaftaran', 'desc')
                ->first();
            $nextNumber = 1;
            if ($lastStudent) {
                preg_match('/\d+/', str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran), $matches);
                $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
            }
            while (true) {
                $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->exists()) {
                    $this->newPanitiaNumber = $candidateNo;
                    break;
                }
                $nextNumber++;
            }
        } else {
            if (empty($this->newPanitiaNumber)) {
                $this->newPanitiaNumber = '';
            }
        }
    }

    // Verification
    public function confirmVerification(): void
    {
        $this->verificationStatus = 'verified';
        $this->verificationReason = '';
        $this->verificationCheckboxes = [];

        // Check if student's current number is a mandiri number
        $this->isMandiriNumber = !str_starts_with($this->student->no_pendaftaran, $this->autoNumberPrefix);

        if ($this->isMandiriNumber) {
            $this->changeToPanitiaNumber = true; // Checked/enabled by default
            $this->generateNewPanitiaNumber();
        } else {
            $this->changeToPanitiaNumber = false;
            $this->newPanitiaNumber = '';
        }

        $this->showVerificationModal = true;
    }

    public function processVerification(): void
    {
        $this->validate([
            'verificationStatus' => 'required|in:verified,draft',
            'verificationCheckboxes' => 'required|array|min:1',
        ], [
            'verificationCheckboxes.required' => 'Harap centang konfirmasi sebelum memproses.',
            'verificationCheckboxes.min' => 'Harap centang konfirmasi sebelum memproses.',
        ]);

        if ($this->verificationStatus === 'verified' && $this->isMandiriNumber && $this->changeToPanitiaNumber && !$this->isAutoNumbering) {
            $this->validate([
                'newPanitiaNumber' => 'required|string|unique:students,no_pendaftaran,' . $this->student->id . ',id,academic_year_id,' . $this->academic_year_id,
            ], [
                'newPanitiaNumber.required' => 'Nomor pendaftaran panitia manual harus diisi.',
                'newPanitiaNumber.unique' => 'Nomor pendaftaran ini sudah digunakan.',
            ]);
        }

        $oldStatus = $this->student->status_seleksi;

        DB::transaction(function () use ($oldStatus) {
            $updateData = ['status_seleksi' => $this->verificationStatus];

            if ($this->verificationStatus === 'verified' && $this->isMandiriNumber && $this->changeToPanitiaNumber) {
                if ($this->isAutoNumbering) {
                    // SECURE: Strict row-locking inside transaction to prevent duplicates
                    $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                        ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')
                        ->lockForUpdate()
                        ->orderBy('no_pendaftaran', 'desc')
                        ->first();
                    
                    $nextNumber = 1;
                    if ($lastStudent) {
                        preg_match('/\d+/', str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran), $matches);
                        $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                    }
                    while (true) {
                        $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                        if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->exists()) {
                            $updateData['no_pendaftaran'] = $candidateNo;
                            $this->newPanitiaNumber = $candidateNo; // Sync local display state
                            break;
                        }
                        $nextNumber++;
                    }
                } else {
                    $updateData['no_pendaftaran'] = $this->newPanitiaNumber;
                }
            }

            $this->student->update($updateData);

            // Auto-sync ke distance_measurements jika ada DM link
            if ($this->student->distance_measurement_id) {
                $dm = DistanceMeasurement::find($this->student->distance_measurement_id);
                if ($dm) {
                    $dmChanges = [];
                    if ($dm->nama_lengkap !== $this->student->nama_lengkap)
                        $dmChanges[] = 'Nama: ' . $dm->nama_lengkap . ' → ' . $this->student->nama_lengkap;
                    if ($dm->nik !== $this->student->nik)
                        $dmChanges[] = 'NIK: ' . ($dm->nik ?: '-') . ' → ' . ($this->student->nik ?: '-');
                    if ($dm->nisn !== $this->student->nisn)
                        $dmChanges[] = 'NISN: ' . ($dm->nisn ?: '-') . ' → ' . ($this->student->nisn ?: '-');
                    if ((int)$dm->school_of_origin_id !== (int)$this->student->school_of_origin_id)
                        $dmChanges[] = 'Sekolah Asal: ' . ($dm->schoolOfOrigin?->nama ?? '-') . ' → ' . ($this->student->schoolOfOrigin?->nama ?? '-');

                    if (!empty($dmChanges)) {
                        $logDm = '[' . now()->format('d/m/Y H:i') . '] '
                            . auth()->user()->name
                            . ' (verifikasi): ' . implode('; ', $dmChanges);
                        
                        $dm->update([
                            'nama_lengkap'        => $this->student->nama_lengkap,
                            'nik'                 => $this->student->nik,
                            'nisn'                => $this->student->nisn,
                            'school_of_origin_id' => $this->student->school_of_origin_id,
                            'keterangan'          => trim(ltrim(($dm->keterangan ?? '') . "\n" . $logDm)),
                        ]);

                        // Tambahkan ke log edit siswa dengan step = 0 (verifikasi)
                        $this->appendStudentEditLog($this->student, 0, array_merge(['Sync Data Ukur Jarak'], $dmChanges));
                    }
                }
            }

            StatusChangeHistory::create([
                'student_id' => $this->student->id,
                'old_status' => $oldStatus,
                'new_status' => $this->verificationStatus,
                'changed_by_user_id' => auth()->id(),
                'alasan' => $this->verificationReason ?: ($this->verificationStatus === 'verified' ? 'Terverifikasi oleh Panitia' : 'Dikembalikan ke Draft oleh Panitia'),
            ]);
        });

        $this->showVerificationModal = false;
        
        if ($this->verificationStatus === 'verified') {
            $this->showSuccessVerificationModal = true;
        } else {
            session()->flash('success', 'Status pendaftar ' . $this->student->nama_lengkap . ' berhasil diperbarui.');
            $this->redirect(route('daftar-peserta'), navigate: true);
        }
    }

    // Helpers
    public function addAchievement() { $this->academicForm->achievements_data[] = ['nama_lomba'=>'','tingkat'=>'','tahun'=>date('Y'),'peringkat'=>'','jenis'=>'Perorangan','skor'=>0,'file_piagam'=>null]; }
    public function removeAchievement($i) { unset($this->academicForm->achievements_data[$i]); $this->academicForm->achievements_data = array_values($this->academicForm->achievements_data); $this->academicForm->calculateTotalScore(); }
    public function toggleKip($s) { $this->docForm->punya_kip = $s; }
    public function addWelfare() { $this->docForm->welfares_data[] = ['jenis'=>'01) PKH','nomor_kartu'=>'','nama_di_kartu'=>'']; }
    public function removeWelfare($i) { unset($this->docForm->welfares_data[$i]); $this->docForm->welfares_data = array_values($this->docForm->welfares_data); }
    public function addLainnya() { $this->docForm->documents_data[] = ['jenis_dokumen'=>'Lainnya','file_path'=>null]; $this->uploadedFiles[] = null; }
    public function removeDocument($i) { unset($this->docForm->documents_data[$i]); $this->docForm->documents_data = array_values($this->docForm->documents_data); unset($this->uploadedFiles[$i]); $this->uploadedFiles = array_values($this->uploadedFiles); }
    public function copyParentToWali($t) { $this->parentForm->copyToWali($t); }
    public function selectSchool($id,$nama) { $this->regForm->school_of_origin_id=$id; $this->regForm->searchOriginSchool=$nama; }
    public function clearSchool() { $this->regForm->school_of_origin_id=null; $this->regForm->searchOriginSchool=''; }
    public function selectUkurJarakStudent($id) { $m=DistanceMeasurement::find($id); if($m){$this->distance_measurement_id=$id;$this->selected_measurement=$m;$this->periodicForm->jarak_sekolah_meter=$m->jarak_meter;$this->regForm->school_of_origin_id=$m->school_of_origin_id;$this->regForm->searchOriginSchool=$m->schoolOfOrigin?->nama??'';} }
    public function clearUkurJarakSelection() { $this->distance_measurement_id=null;$this->selected_measurement=null; }
    public function removeFile($field,$index=null) { if($field==='berkas_rapor'){$this->berkas_rapor=null;}elseif($field==='berkas_tka'){$this->berkas_tka=null;}elseif($field==='temp_bukti_jarak'){$this->temp_bukti_jarak=null;}elseif($field==='file_piagam'&&$index!==null){$this->academicForm->achievements_data[$index]['file_piagam']=null;}elseif($field==='uploadedFiles'&&$index!==null){$this->uploadedFiles[$index]=null;} }
    public function saveQuickSchool() { $this->validate(['new_school_nama'=>'required|min:3','new_school_npsn'=>'nullable|numeric|digits:8']); $sc=SchoolOfOrigin::create(['nama'=>$this->new_school_nama,'npsn'=>$this->new_school_npsn,'school_info_id'=>$this->school_info_id,'academic_year_id'=>$this->academic_year_id]); $this->regForm->school_of_origin_id=$sc->id;$this->regForm->searchOriginSchool=$sc->nama;$this->showQuickSchoolModal=false;$this->reset(['new_school_nama','new_school_npsn']);$this->allSchoolsOfOrigin=SchoolOfOrigin::orderBy('nama')->select('id','nama','npsn')->get()->toArray(); }

    public function render()
    {
        $this->selectedDasarSeleksi = collect($this->admissionPaths)->firstWhere('id', $this->regForm->admission_path_id)['dasar_seleksi'] ?? null;
        return view('livewire.frontend-verification-v3', [
            'admissionPaths' => $this->admissionPaths,
            'registrationDates' => $this->registrationDatesFormatted,
            'schedule' => $this->schedule,
        ]);
    }

    private function storeCompressedFile($file, $folder, $student, $type='berkas')
    {
        $ext=strtolower($file->extension());
        $base=\Illuminate\Support\Str::slug($type).'-'.\Illuminate\Support\Str::slug(explode(' ',$student->nama_lengkap)[0]).'-'.$student->nisn.'-'.time();
        if(in_array($ext,['jpg','jpeg','png','webp'])){try{$img=\Intervention\Image\ImageManager::gd()->read($file->getRealPath());if($img->width()>1200)$img->scale(width:1200);$path=$folder.'/'.$base.'.jpg';\Illuminate\Support\Facades\Storage::disk('public')->put($path,(string)$img->toJpeg(75));return $path;}catch(\Exception $e){}}
        return $file->storeAs($folder,$base.'.'.$ext,'public');
    }
}
