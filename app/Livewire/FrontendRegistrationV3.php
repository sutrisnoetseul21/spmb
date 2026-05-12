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
    public $ukur_jarak_student_id = null;
    public $ukur_jarak_student = null;
    
    // Popup State
    public $showConfirmModal = false;
    public $showSuccessModal = false;
    public $newStudentId = null;
    
    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;
    
    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;

    // System Settings
    public $isAutoNumbering = false;
    public $autoNumberPrefix = '';
    public bool $hasPermission = true;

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
        $this->regForm->tanggal_mendaftar = in_array($today, $registrationDates) ? $today : ($registrationDates[0] ?? $today);
        $this->regForm->status_seleksi = 'verified'; // Default for panitia

        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->autoNumberPrefix = AppSetting::where('key', 'reg_no_prefix')->first()?->value ?? '';
        $this->regForm->no_pendaftaran = $this->isAutoNumbering ? 'Otomatis (Sistem)' : $this->autoNumberPrefix;
    }

    // Logic Observers
    public function updatedAcademicFormGradeData() { $this->academicForm->calculateTotalScore(); }
    public function updatedAcademicFormAchievementsData() { $this->academicForm->calculateTotalScore(); }

    // Helper Methods
    public function addAchievement() { $this->academicForm->achievements_data[] = ['nama_lomba' => '', 'tingkat' => 'Kabupaten', 'tahun' => date('Y'), 'peringkat' => 'Juara 1', 'skor' => 0, 'file_piagam' => null]; }
    public function removeAchievement($index) { unset($this->academicForm->achievements_data[$index]); $this->academicForm->achievements_data = array_values($this->academicForm->achievements_data); $this->academicForm->calculateTotalScore(); }
    public function addBerkasJalur() { $this->docForm->berkas_pendukung_jalur[] = null; }
    public function removeBerkasJalur($index) { unset($this->docForm->berkas_pendukung_jalur[$index]); $this->docForm->berkas_pendukung_jalur = array_values($this->docForm->berkas_pendukung_jalur); if (empty($this->docForm->berkas_pendukung_jalur)) $this->docForm->berkas_pendukung_jalur = [null]; }
    public function addDocument() { $this->docForm->documents_data[] = ['jenis_dokumen' => 'KK', 'file_path' => null]; }
    public function removeDocument($index) { unset($this->docForm->documents_data[$index]); $this->docForm->documents_data = array_values($this->docForm->documents_data); }
    public function toggleKip($status) { $this->docForm->punya_kip = $status; if (!$status) { $this->docForm->nomor_kip = null; $this->docForm->penerima_kip = false; } }
    public function addWelfare() { $this->docForm->welfares_data[] = ['jenis' => '01) PKH', 'nomor_kartu' => '', 'nama_di_kartu' => '']; }
    public function removeWelfare($index) { unset($this->docForm->welfares_data[$index]); $this->docForm->welfares_data = array_values($this->docForm->welfares_data); }
    public function copyParentToWali($type) { $this->parentForm->copyToWali($type); }

    // Ukur Jarak Integration Logic
    public function getUkurJarakStudentsProperty()
    {
        if (empty($this->search_ukur_jarak)) return [];
        return Student::where('is_ukur_jarak', true)->where('is_ukur_jarak_used', false)
            ->where(function ($q) {
                $q->where('nama_lengkap', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nik', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search_ukur_jarak . '%');
            })->take(10)->get();
    }

    public function selectUkurJarakStudent($id)
    {
        $student = Student::with(['documents', 'schoolOfOrigin'])->find($id);
        if ($student) {
            $this->ukur_jarak_student_id = $id;
            $this->ukur_jarak_student = $student;
            $this->personalForm->nama_lengkap = $student->nama_lengkap;
            $this->personalForm->nik = $student->nik;
            $this->personalForm->nisn = $student->nisn;
            $this->periodicForm->jarak_sekolah_meter = $student->jarak_sekolah_meter;
            if ($student->school_of_origin_id) {
                $this->regForm->school_of_origin_id = $student->school_of_origin_id;
                $this->regForm->searchOriginSchool = $student->schoolOfOrigin?->nama ?? '';
            }
        }
    }

    public function clearUkurJarakSelection() { $this->ukur_jarak_student_id = null; $this->ukur_jarak_student = null; $this->search_ukur_jarak = ''; }

    // Wizard Navigation
    public function nextStep(): void { $this->validateStep(); if ($this->currentStep < $this->totalSteps) $this->currentStep++; }
    public function prevStep(): void { if ($this->currentStep > 1) $this->currentStep--; }

    public function validateStep(): void
    {
        if ($this->currentStep == 1) $this->regForm->validate();
        elseif ($this->currentStep == 2) $this->personalForm->validate();
        elseif ($this->currentStep == 3) $this->addressForm->validate();
        elseif ($this->currentStep == 4) $this->parentForm->validate();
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
            if ($this->isAutoNumbering) {
                $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                    ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')->orderBy('no_pendaftaran', 'desc')->first();
                $nextNumber = 1;
                if ($lastStudent) {
                    preg_match('/\d+/', str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran), $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }
                while (true) {
                    $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    if (!Student::where('no_pendaftaran', $candidateNo)->where('academic_year_id', $this->academic_year_id)->exists()) {
                        $this->regForm->no_pendaftaran = $candidateNo; break;
                    }
                    $nextNumber++;
                }
            }

            $studentData = array_merge(
                $this->regForm->all(), $this->personalForm->all(), $this->addressForm->all(), $this->periodicForm->all(),
                [
                    'school_info_id' => $this->school_info_id, 'academic_year_id' => $this->academic_year_id,
                    'created_by' => auth()->id(), 'password' => bcrypt($this->personalForm->nisn),
                    'punya_kip' => $this->docForm->punya_kip, 'nomor_kip' => $this->docForm->nomor_kip,
                    'penerima_kip' => $this->docForm->penerima_kip, 'alasan_menolak_pip' => $this->docForm->alasan_menolak_pip,
                ]
            );
            unset($studentData['searchOriginSchool']);

            if ($this->ukur_jarak_student_id) {
                $student = Student::findOrFail($this->ukur_jarak_student_id);
                $student->update($studentData);
                $student->update(['is_ukur_jarak_used' => true]);
            } else {
                $existingDraft = Student::where('is_ukur_jarak', true)->where('is_ukur_jarak_used', false)
                    ->where(fn($q) => $q->where('nik', $this->personalForm->nik)->orWhere('nisn', $this->personalForm->nisn))->first();
                if ($existingDraft) {
                    $student = $existingDraft; $student->update($studentData); $student->update(['is_ukur_jarak_used' => true]);
                } else {
                    $student = Student::create($studentData);
                }
            }

            $student->parent()->create($this->parentForm->all());
            $student->grade()->create($this->academicForm->grade_data);
            foreach ($this->academicForm->achievements_data as $ach) { $student->achievements()->create($ach); }
            foreach ($this->docForm->welfares_data as $wel) { $student->welfares()->create($wel); }

            $subfolder = \Illuminate\Support\Str::slug($student->nama_lengkap . ' ' . $student->nisn);
            $folder = 'student-docs/' . $subfolder;

            foreach ($this->docForm->documents_data as $doc) {
                if ($doc['file_path']) {
                    $path = $this->storeCompressedFile($doc['file_path'], $folder, $student, $doc['jenis_dokumen']);
                    $student->documents()->create(['jenis_dokumen' => $doc['jenis_dokumen'], 'file_path' => $path]);
                }
            }

            // Berkas Jalur logic
            if ($this->has_measured_distance && $this->ukur_jarak_student_id) {
                $doc = $this->ukur_jarak_student->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                if ($doc) { $student->documents()->create(['jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)', 'file_path' => $doc->file_path, 'status' => 'valid']); }
            } else {
                $selectedPath = AdmissionPath::find($this->regForm->admission_path_id);
                $jenisLabel = ($selectedPath?->dasar_seleksi === 'jarak') ? 'Bukti Jarak (Surat Domisili/KK)' : 'Bukti Nilai (Raport/Piagam)';
                foreach ($this->docForm->berkas_pendukung_jalur as $index => $file) {
                    if ($file) {
                        $filePath = $this->storeCompressedFile($file, $folder, $student, $jenisLabel . '-' . ($index + 1));
                        $student->documents()->create(['jenis_dokumen' => $jenisLabel . ' ' . ($index + 1), 'file_path' => $filePath]);
                    }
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
    }

    public function selectSchool($id, $nama) { $this->regForm->school_of_origin_id = $id; $this->regForm->searchOriginSchool = $nama; }
    public function clearSchool() { $this->regForm->school_of_origin_id = null; $this->regForm->searchOriginSchool = ''; }

    public function render()
    {
        $admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)->where('academic_year_id', $this->academic_year_id)->get();
        $selectedDasarSeleksi = $admissionPaths->firstWhere('id', $this->regForm->admission_path_id)?->dasar_seleksi;
        
        $registrationDates = [];
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $this->academic_year_id)->first();
        if ($schedule) {
            foreach (['tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4'] as $field) {
                if ($schedule->$field) $registrationDates[$schedule->$field->format('Y-m-d')] = $schedule->$field->locale('id')->isoFormat('dddd, D MMMM YYYY');
            }
        }

        return view('livewire.frontend-registration-v3', [
            'admissionPaths' => $admissionPaths,
            'selectedDasarSeleksi' => $selectedDasarSeleksi,
            'schoolsOfOrigin' => SchoolOfOrigin::where('nama', 'like', '%' . $this->regForm->searchOriginSchool . '%')->orderBy('nama')->take(50)->get(),
            'registrationDates' => $registrationDates,
            'isBlocked' => auth()->check() && auth()->user()->hasAnyRole(['panitia', 'input_peserta']) && !get_setting('enable_pendaftaran_panitia', true),
            'schedule' => $schedule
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
