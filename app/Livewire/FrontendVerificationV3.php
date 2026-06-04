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
use App\Livewire\Forms\RegistrationDataForm;
use App\Livewire\Forms\PersonalDataForm;
use App\Livewire\Forms\AddressContactForm;
use App\Livewire\Forms\ParentDataForm;
use App\Livewire\Forms\PeriodicDataForm;
use App\Livewire\Forms\AcademicDataForm;
use App\Livewire\Forms\DocumentWelfareForm;
use App\Livewire\Concerns\Verification\HasFormHelpers;
use App\Livewire\Concerns\Verification\HasDocumentHandling;
use App\Livewire\Concerns\Verification\HasChangeTracking;
use App\Livewire\Concerns\Verification\HasStepNavigation;
use App\Livewire\Concerns\Verification\HasStepSaving;
use App\Livewire\Concerns\Verification\HasVerificationProcess;

class FrontendVerificationV3 extends Component
{
    use WithFileUploads;
    use HasFormHelpers;
    use HasDocumentHandling;
    use HasChangeTracking;
    use HasStepNavigation;
    use HasStepSaving;
    use HasVerificationProcess;

    // =========================================================
    // Livewire Form Objects
    // =========================================================

    public RegistrationDataForm $regForm;
    public PersonalDataForm $personalForm;
    public AddressContactForm $addressForm;
    public ParentDataForm $parentForm;
    public PeriodicDataForm $periodicForm;
    public AcademicDataForm $academicForm;
    public DocumentWelfareForm $docForm;

    // =========================================================
    // State Properties
    // =========================================================

    public Student $student;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps  = 7;

    // Edit Mode
    public bool $isEditing = false;
    public string $mode    = 'verify'; // 'verify', 'view', 'edit'
    public bool $readonly  = false;

    // Step Changes tracking
    public array $initialStepData     = [];
    public array $pendingStepChanges  = [];
    public bool $showChangesConfirmModal = false;

    // Verification Modal State
    public bool $showVerificationModal        = false;
    public bool $showSuccessVerificationModal = false;
    public string $verificationStatus         = 'verified';
    public string $verificationReason         = '';
    public array $verificationCheckboxes      = [];

    // Penomoran Panitia saat Verifikasi
    public bool $changeToPanitiaNumber = false;
    public string $newPanitiaNumber    = '';
    public bool $isMandiriNumber       = false;

    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;
    public $selectedDasarSeleksi;

    // Static data
    public $admissionPaths           = [];
    public $registrationDatesFormatted = [];
    public $schedule                 = null;
    public $allSchoolsOfOrigin       = [];
    public $allMeasurements          = [];
    public $distance_measurement_id  = null;
    public $selected_measurement     = null;
    public $has_measured_distance    = null;
    public $temp_jarak_meter;
    public $temp_bukti_jarak;
    public $berkas_rapor;
    public $berkas_tka;
    public $uploadedFiles            = [];
    public $replaceFile;
    public int $replaceTargetDocId   = 0;
    public $showQuickSchoolModal     = false;
    public $new_school_nama;
    public $new_school_npsn;
    public bool $hasPermission       = true;
    public bool $isAutoNumbering     = false;
    public string $autoNumberPrefix  = '';
    public float $bobotRapot         = 25;
    public float $bobotTka           = 75;
    public $skor_prestasi            = [];

    // DM Sync Warning Modal
    public bool $showDmSyncWarning  = false;
    public string $pendingStep      = '';
    public array $pendingDmSyncFields = [];

    // =========================================================
    // Mount
    // =========================================================

    public function mount(Student $student, string $mode = 'verify', bool $readonly = false): void
    {
        $this->mode     = $mode;
        $this->readonly = $readonly;

        if ($this->mode === 'view') {
            $this->readonly  = true;
            $this->isEditing = false;
        } else {
            $this->isEditing = true;
            $this->readonly  = false;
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
            'distanceMeasurement',
        ]);

        $school = $student->schoolInfo ?? (app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first());
        $year   = AcademicYear::where('is_aktif', true)->first();

        $this->school_info_id     = $school?->id;
        $this->school_name        = $school?->nama_sekolah ?? '-';
        $this->academic_year_id   = $year?->id;
        $this->academic_year_name = $year?->nama ?? '-';

        $this->bobotRapot    = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $this->bobotTka      = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->autoNumberPrefix = $student->admissionPath?->prefix_panitia ?? '';

        $skorPrestasiRaw = AppSetting::where('key', 'skor_prestasi')->first()?->value;
        if ($skorPrestasiRaw) {
            $this->skor_prestasi = json_decode($skorPrestasiRaw, true) ?? [];
        } else {
            $this->skor_prestasi = [
                'Internasional'  => ['Juara 1' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 2' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 3' => ['Perorangan' => 100, 'Beregu' => 100]],
                'Nasional'       => ['Juara 1' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 2' => ['Perorangan' => 100, 'Beregu' => 100], 'Juara 3' => ['Perorangan' => 100, 'Beregu' => 100]],
                'Provinsi'       => ['Juara 1' => ['Perorangan' => 4.0, 'Beregu' => 3.0], 'Juara 2' => ['Perorangan' => 3.5, 'Beregu' => 2.5], 'Juara 3' => ['Perorangan' => 3.0, 'Beregu' => 2.0]],
                'Kabupaten/Kota' => ['Juara 1' => ['Perorangan' => 2.5, 'Beregu' => 1.75], 'Juara 2' => ['Perorangan' => 2.0, 'Beregu' => 1.5], 'Juara 3' => ['Perorangan' => 1.5, 'Beregu' => 1.25]],
                'Kecamatan'      => ['Juara 1' => ['Perorangan' => 1.0, 'Beregu' => 0.75], 'Juara 2' => ['Perorangan' => 0.75, 'Beregu' => 0.5], 'Juara 3' => ['Perorangan' => 0.5, 'Beregu' => 0.25]],
            ];
        }
        if (!isset($this->skor_prestasi['Kepemimpinan Organisasi'])) {
            $this->skor_prestasi['Kepemimpinan Organisasi'] = [
                'Ketua Pratama' => ['Perorangan' => 0.5, 'Beregu' => 0.5],
            ];
        }

        $this->admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)->get();

        $schedule       = \App\Models\PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();
        $this->schedule = $schedule;
        if ($schedule) {
            foreach (['tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4'] as $field) {
                if ($schedule->$field) {
                    $this->registrationDatesFormatted[$schedule->$field->format('Y-m-d')]
                        = $schedule->$field->locale('id')->isoFormat('dddd, D MMMM YYYY');
                }
            }
        }

        $this->allSchoolsOfOrigin = SchoolOfOrigin::orderBy('nama')->select('id', 'nama', 'npsn')->get()->toArray();
        $this->allMeasurements    = DistanceMeasurement::where('school_info_id', $this->school_info_id)
            ->where('is_used', false)
            ->select('id', 'nama_lengkap', 'nik', 'nisn', 'registration_code', 'jarak_meter')
            ->orderBy('nama_lengkap')
            ->get()->toArray();

        $this->populateForms();
        $this->captureInitialStepData();
    }

    // =========================================================
    // Render
    // =========================================================

    public function render()
    {
        $this->selectedDasarSeleksi = collect($this->admissionPaths)
            ->firstWhere('id', $this->regForm->admission_path_id)['dasar_seleksi'] ?? null;

        return view('livewire.frontend-verification-v3', [
            'admissionPaths'     => $this->admissionPaths,
            'registrationDates'  => $this->registrationDatesFormatted,
            'schedule'           => $this->schedule,
        ]);
    }
}
