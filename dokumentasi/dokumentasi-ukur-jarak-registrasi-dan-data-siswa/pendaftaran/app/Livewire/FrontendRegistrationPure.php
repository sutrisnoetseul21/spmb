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

class FrontendRegistrationPure extends Component
{
    use WithFileUploads;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps = 6;
    
    // Step 1: Pendaftaran
    public $no_pendaftaran;
    public $tanggal_mendaftar;
    public $admission_path_id;
    public $school_of_origin_id;
    public $status_seleksi = 'draft';
    
    // Step 2: Data Diri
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
    
    // Step 3: Alamat & Kontak
    public $alamat_jalan;
    public $dusun;
    public $rt;
    public $rw;
    public $desa_kelurahan;
    public $kecamatan;
    public $kabupaten_kota;
    public $provinsi;
    public $kodepos;
    public $tempat_tinggal = '01) Bersama orang tua';
    public $mode_transportasi = 'Bersepeda';
    public $no_hp_ortu;
    public $no_telp_rumah;
    public $email;

    // Step 4: Data Orang Tua
    public $parent_data = [
        'nama_ayah' => '', 'nik_ayah' => '', 'tahun_lahir_ayah' => '', 'pendidikan_ayah' => '', 'pekerjaan_ayah' => '', 'penghasilan_ayah' => '',
        'nama_ibu' => '', 'nik_ibu' => '', 'tahun_lahir_ibu' => '', 'pendidikan_ibu' => '', 'pekerjaan_ibu' => '', 'penghasilan_ibu' => '',
        'nama_wali' => '', 'nik_wali' => '', 'tahun_lahir_wali' => '', 'pendidikan_wali' => '', 'pekerjaan_wali' => '', 'penghasilan_wali' => '',
    ];

    // Step 5: Akademik & Nilai
    public $tinggi_badan;
    public $berat_badan;
    public $lingkar_kepala;
    public $jarak_sekolah_meter;
    public $waktu_tempuh_menit;
    
    public $grade_data = [
        'rata_rata_rapor' => 0,
        'nilai_tka' => 0,
        'nilai_tka_mtk' => 0,
        'nilai_tka_bindo' => 0,
        'skor_prestasi' => 0,
        'skor_akhir' => 0,
    ];
    
    public $achievements_data = []; // Repeater: nama_lomba, tingkat, tahun, peringkat, skor, file_piagam
    
    // Step 6: Dokumen & Bantuan
    public $documents_data = []; // Repeater: jenis_dokumen, file_path
    public $punya_kip = false;
    public $nomor_kip;
    public $penerima_kip = true;
    public $alasan_menolak_pip;
    public $welfares_data = []; // Repeater: jenis, nomor_kartu, nama_di_kartu
    
    // Common Info
    public $school_info_id;
    public $school_name;
    public $academic_year_id;
    public $academic_year_name;

    public function mount(): void
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['registrasi'] ?? false)) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses fitur Registrasi Siswa Baru.');
            }
        }

        $school = app()->bound('currentSchool') ? app('currentSchool') : SchoolInfo::first();
        $year = AcademicYear::where('is_aktif', true)->first();

        $this->school_info_id = $school?->id;
        $this->school_name = $school?->nama_sekolah ?? '-';
        $this->academic_year_id = $year?->id;
        $this->academic_year_name = $year?->nama ?? '-';
        $this->tanggal_mendaftar = now()->format('Y-m-d');
    }

    public function updatedGradeData($value, $key)
    {
        $this->calculateTotalScore();
    }

    public function updatedAchievementsData()
    {
        $this->calculateTotalScore();
    }

    public function calculateTotalScore()
    {
        $bobotRapot = (float)(AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
        $bobotTka = (float)(AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

        // Sum achievements
        $skorPrestasi = array_reduce($this->achievements_data, fn ($carry, $item) => $carry + (float)($item['skor'] ?? 0), 0);
        $this->grade_data['skor_prestasi'] = $skorPrestasi;

        // TKA Average
        $mtk = (float)($this->grade_data['nilai_tka_mtk'] ?? 0);
        $bindo = (float)($this->grade_data['nilai_tka_bindo'] ?? 0);
        $tkaAvg = ($mtk + $bindo) / 2;
        $this->grade_data['nilai_tka'] = round($tkaAvg, 2);

        $rapor = (float)($this->grade_data['rata_rata_rapor'] ?? 0) * ($bobotRapot / 100);
        $tka = $tkaAvg * ($bobotTka / 100);

        $this->grade_data['skor_akhir'] = round($rapor + $tka + $skorPrestasi, 2);
    }

    public function addAchievement()
    {
        $this->achievements_data[] = ['nama_lomba' => '', 'tingkat' => 'Kabupaten', 'tahun' => date('Y'), 'peringkat' => 'Juara 1', 'skor' => 0, 'file_piagam' => null];
    }

    public function removeAchievement($index)
    {
        unset($this->achievements_data[$index]);
        $this->achievements_data = array_values($this->achievements_data);
        $this->calculateTotalScore();
    }

    public function addDocument()
    {
        $this->documents_data[] = ['jenis_dokumen' => 'KK', 'file_path' => null];
    }

    public function removeDocument($index)
    {
        unset($this->documents_data[$index]);
        $this->documents_data = array_values($this->documents_data);
    }

    public function toggleKip($status)
    {
        $this->punya_kip = $status;
        if (!$status) {
            $this->nomor_kip = null;
            $this->penerima_kip = false;
        }
    }

    public function addWelfare()
    {
        $this->welfares_data[] = ['jenis' => '01) PKH', 'nomor_kartu' => '', 'nama_di_kartu' => ''];
    }

    public function removeWelfare($index)
    {
        unset($this->welfares_data[$index]);
        $this->welfares_data = array_values($this->welfares_data);
    }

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

    public function rules()
    {
        return [
            'admission_path_id' => 'required',
            'school_of_origin_id' => 'required',
            'tanggal_mendaftar' => 'required|date',
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|numeric|digits:10',
            'nik' => 'required|numeric|digits:16',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'no_hp' => 'required|string',
            // Add more rules as needed
        ];
    }

    public function validateStep(): void
    {
        if ($this->currentStep == 1) {
            $this->validate([
                'admission_path_id' => 'required',
                'school_of_origin_id' => 'required',
                'tanggal_mendaftar' => 'required|date',
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nisn' => 'required|numeric|digits:10',
                'nik' => 'required|numeric|digits:16',
                'jenis_kelamin' => 'required|in:L,P',
                'tempat_lahir' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'no_hp' => 'required|string',
            ]);
        }
    }

    public function save()
    {
        $isPanitia = auth()->check() && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'panitia', 'input_peserta']);
        if ($isPanitia && !get_setting('enable_pendaftaran_panitia', true)) {
            session()->flash('error', 'Mohon maaf, penginputan pendaftaran oleh panitia saat ini sedang dinonaktifkan.');
            return;
        }

        $this->validate(); // Now this will use rules() method

        try {
            DB::beginTransaction();

            $studentData = [
                'no_pendaftaran' => $this->no_pendaftaran,
                'tanggal_mendaftar' => $this->tanggal_mendaftar,
                'admission_path_id' => $this->admission_path_id,
                'school_of_origin_id' => $this->school_of_origin_id,
                'status_seleksi' => $this->status_seleksi,
                'nama_lengkap' => $this->nama_lengkap,
                'nisn' => $this->nisn,
                'nik' => $this->nik,
                'no_kk' => $this->no_kk,
                'no_reg_akta' => $this->no_reg_akta,
                'jenis_kelamin' => $this->jenis_kelamin,
                'tempat_lahir' => $this->tempat_lahir,
                'tanggal_lahir' => $this->tanggal_lahir,
                'agama' => $this->agama,
                'jumlah_saudara_kandung' => $this->jumlah_saudara_kandung,
                'anak_ke' => $this->anak_ke,
                'alamat_jalan' => $this->alamat_jalan,
                'dusun' => $this->dusun,
                'rt' => $this->rt,
                'rw' => $this->rw,
                'desa_kelurahan' => $this->desa_kelurahan,
                'kecamatan' => $this->kecamatan,
                'kabupaten_kota' => $this->kabupaten_kota,
                'provinsi' => $this->provinsi,
                'kodepos' => $this->kodepos,
                'tempat_tinggal' => $this->tempat_tinggal,
                'mode_transportasi' => $this->mode_transportasi,
                'no_hp' => $this->no_hp,
                'no_hp_ortu' => $this->no_hp_ortu,
                'email' => $this->email,
                'punya_kip' => $this->punya_kip,
                'nomor_kip' => $this->nomor_kip,
                'penerima_kip' => $this->penerima_kip,
                'alasan_menolak_pip' => $this->alasan_menolak_pip,
                'school_info_id' => $this->school_info_id,
                'academic_year_id' => $this->academic_year_id,
                'created_by' => auth()->id(),
                'password' => bcrypt($this->nisn), // Default password is NISN
            ];

            $student = Student::create($studentData);

            // Save Parents - Clean empty strings to null
            $cleanedParentData = array_map(fn($value) => $value === '' ? null : $value, $this->parent_data);
            $student->parent()->create($cleanedParentData);

            // Save Grades
            $student->grade()->create($this->grade_data);

            // Save Achievements
            foreach ($this->achievements_data as $ach) {
                $student->achievements()->create($ach);
            }

            // Save Welfares
            foreach ($this->welfares_data as $wel) {
                $student->welfares()->create($wel);
            }

            // Define student subfolder: [nama_lengkap]_[nisn]
            $subfolder = \Illuminate\Support\Str::slug($student->nama_lengkap . ' ' . $student->nisn);
            $folder = 'student-docs/' . $subfolder;

            // Save Documents
            foreach ($this->documents_data as $doc) {
                if ($doc['file_path']) {
                    $cleanJenis = \Illuminate\Support\Str::slug($doc['jenis_dokumen'] ?: 'berkas');
                    $firstName = \Illuminate\Support\Str::slug(explode(' ', $student->nama_lengkap)[0]);
                    $fileName = $cleanJenis . '-' . $firstName . '-' . $student->nisn . '-' . time() . '.' . $doc['file_path']->getClientOriginalExtension();
                    $path = $doc['file_path']->storeAs($folder, $fileName, 'public');
                    $student->documents()->create([
                        'jenis_dokumen' => $doc['jenis_dokumen'],
                        'file_path' => $path,
                    ]);
                }
            }

            DB::commit();

            session()->flash('success', 'Pendaftaran berhasil disimpan untuk ' . $this->nama_lengkap);
            return redirect()->to('/daftar-peserta');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function copyParentToWali($type)
    {
        if ($type === 'ayah') {
            $this->parent_data['nama_wali'] = $this->parent_data['nama_ayah'];
            $this->parent_data['nik_wali'] = $this->parent_data['nik_ayah'];
            $this->parent_data['tahun_lahir_wali'] = $this->parent_data['tahun_lahir_ayah'];
            $this->parent_data['pendidikan_wali'] = $this->parent_data['pendidikan_ayah'];
            $this->parent_data['pekerjaan_wali'] = $this->parent_data['pekerjaan_ayah'];
            $this->parent_data['penghasilan_wali'] = $this->parent_data['penghasilan_ayah'];
        } else {
            $this->parent_data['nama_wali'] = $this->parent_data['nama_ibu'];
            $this->parent_data['nik_wali'] = $this->parent_data['nik_ibu'];
            $this->parent_data['tahun_lahir_wali'] = $this->parent_data['tahun_lahir_ibu'];
            $this->parent_data['pendidikan_wali'] = $this->parent_data['pendidikan_ibu'];
            $this->parent_data['pekerjaan_wali'] = $this->parent_data['pekerjaan_ibu'];
            $this->parent_data['penghasilan_wali'] = $this->parent_data['penghasilan_ibu'];
        }
    }

    public function render()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $activeYear?->id)->first();
        
        $registrationDates = [];
        if ($schedule) {
            if ($schedule->tgl_pendaftaran_1) $registrationDates[$schedule->tgl_pendaftaran_1->format('Y-m-d')] = $schedule->tgl_pendaftaran_1->locale('id')->isoFormat('dddd, D MMMM YYYY');
            if ($schedule->tgl_pendaftaran_2) $registrationDates[$schedule->tgl_pendaftaran_2->format('Y-m-d')] = $schedule->tgl_pendaftaran_2->locale('id')->isoFormat('dddd, D MMMM YYYY');
            if ($schedule->tgl_pendaftaran_3) $registrationDates[$schedule->tgl_pendaftaran_3->format('Y-m-d')] = $schedule->tgl_pendaftaran_3->locale('id')->isoFormat('dddd, D MMMM YYYY');
            if ($schedule->tgl_pendaftaran_4) $registrationDates[$schedule->tgl_pendaftaran_4->format('Y-m-d')] = $schedule->tgl_pendaftaran_4->locale('id')->isoFormat('dddd, D MMMM YYYY');
        }

        $isPanitia = auth()->check() && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'panitia', 'input_peserta']);
        $isBlocked = $isPanitia && !get_setting('enable_pendaftaran_panitia', true);

        return view('livewire.frontend-registration-pure', [
            'admissionPaths' => AdmissionPath::where('school_info_id', $this->school_info_id)->where('academic_year_id', $this->academic_year_id)->get(),
            'schoolsOfOrigin' => SchoolOfOrigin::orderBy('nama')->get(),
            'registrationDates' => $registrationDates,
            'isBlocked' => $isBlocked
        ]);
    }
}
