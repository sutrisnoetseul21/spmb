<?php

namespace App\Livewire;

use App\Models\Student;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\SchoolOfOrigin;
use App\Models\SchoolInfo;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class FrontendRegistrationFormV2 extends Component
{
    use WithFileUploads;

    public ?Student $student = null;
    public bool $readonly = false;
    public string $activeTab = 'pendaftaran';
    public array $data = [];
    
    // Select options
    public $admissionPaths = [];
    public $schoolsOfOrigin = [];

    public function mount(?Student $student = null, bool $readonly = false): void
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['daftar_peserta'] ?? false)) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses detail data peserta.');
            }
        }

        $this->student = $student;
        $this->readonly = $readonly;

        if ($student && $student->exists) {
            $this->data = $student->toArray();
            
            // Format relationships
            $this->data['parent_data'] = $student->parent?->toArray() ?? [
                'nama_ayah' => '', 'nik_ayah' => '', 'tahun_lahir_ayah' => '', 'pendidikan_ayah' => '', 'pekerjaan_ayah' => '', 'penghasilan_ayah' => '',
                'nama_ibu' => '', 'nik_ibu' => '', 'tahun_lahir_ibu' => '', 'pendidikan_ibu' => '', 'pekerjaan_ibu' => '', 'penghasilan_ibu' => '',
                'nama_wali' => '', 'nik_wali' => '', 'tahun_lahir_wali' => '', 'pendidikan_wali' => '', 'pekerjaan_wali' => '', 'penghasilan_wali' => '',
            ];
            $this->data['grade_data'] = $student->grade?->toArray() ?? [
                'rata_rata_rapor' => 0, 'nilai_tka' => 0, 'nilai_tka_mtk' => 0, 'nilai_tka_bindo' => 0, 'skor_prestasi' => 0, 'skor_akhir' => 0,
            ];
            $this->data['achievements_data'] = $student->achievements->toArray() ?? [];
            $this->data['documents_data'] = $student->documents->toArray() ?? [];
            $this->data['welfares_data'] = $student->welfares->toArray() ?? [];
            
            // Display names
            $this->data['school_info_name_display'] = $student->schoolInfo?->nama_sekolah ?? '-';
            $this->data['academic_year_name_display'] = $student->academicYear?->nama ?? '-';
            $this->data['school_of_origin_name_display'] = $student->schoolOfOrigin?->nama ?? '-';
            $this->data['admission_path_name_display'] = $student->admissionPath?->nama ?? '-';
            
            // Ensure dates are string for inputs
            if ($student->tanggal_mendaftar) {
                $this->data['tanggal_mendaftar'] = $student->tanggal_mendaftar->format('Y-m-d');
            }
            if ($student->tanggal_lahir) {
                $this->data['tanggal_lahir'] = $student->tanggal_lahir->format('Y-m-d');
            }
        }

        $this->loadOptions();
    }

    public function loadOptions()
    {
        $schoolId = $this->student?->school_info_id ?: (auth()->user()->school_info_id ?: SchoolInfo::first()?->id);
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $this->admissionPaths = AdmissionPath::where('school_info_id', $schoolId)
            ->where('academic_year_id', $activeYear?->id)
            ->get();

        $this->schoolsOfOrigin = SchoolOfOrigin::where('school_info_id', $schoolId)->get();
    }

    public function updated($propertyName)
    {
        if (str_starts_with($propertyName, 'data.grade_data.') || str_starts_with($propertyName, 'data.achievements_data.')) {
            $mtk = (float)($this->data['grade_data']['nilai_tka_mtk'] ?? 0);
            $bindo = (float)($this->data['grade_data']['nilai_tka_bindo'] ?? 0);
            $rapor = (float)($this->data['grade_data']['rata_rata_rapor'] ?? 0);
            
            // Calculate Skor Prestasi from achievements list
            $prestasi = 0;
            foreach ($this->data['achievements_data'] as $ach) {
                $prestasi += (float)($ach['skor'] ?? 0);
            }
            $this->data['grade_data']['skor_prestasi'] = $prestasi;
            
            // Calculate TKA Average
            $tka = ($mtk + $bindo) / 2;
            $this->data['grade_data']['nilai_tka'] = round($tka, 2);
            
            // Calculate Skor Akhir (Weighted: 25% Rapor, 75% TKA) + Prestasi
            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);
            
            $skorRapor = $rapor * ($bobotRapot / 100);
            $skorTka = $tka * ($bobotTka / 100);
            
            $this->data['grade_data']['skor_akhir'] = round($skorRapor + $skorTka + $prestasi, 2);
        }
    }

    public function addAchievement()
    {
        $this->data['achievements_data'][] = [
            'nama_lomba' => '',
            'tingkat' => 'Kabupaten',
            'tahun' => date('Y'),
            'peringkat' => 'Juara 1',
            'skor' => 0
        ];
    }

    public function removeAchievement($index)
    {
        unset($this->data['achievements_data'][$index]);
        $this->data['achievements_data'] = array_values($this->data['achievements_data']);
        $this->updated('data.achievements_data');
    }

    public function saveSection(string $section)
    {
        if ($this->readonly) return;

        $student = $this->student;

        DB::transaction(function () use ($student, $section) {
            if ($section === 'pendaftaran') {
                $student->update([
                    'admission_path_id' => $this->data['admission_path_id'] ?? null,
                    'school_of_origin_id' => $this->data['school_of_origin_id'] ?? null,
                    'no_pendaftaran' => $this->data['no_pendaftaran'] ?? null,
                    'tanggal_mendaftar' => $this->data['tanggal_mendaftar'] ?? null,
                    'status_seleksi' => $this->data['status_seleksi'] ?? 'draft',
                ]);
            } elseif ($section === 'identitas') {
                $student->update([
                    'nisn' => $this->data['nisn'] ?? null,
                    'nik' => $this->data['nik'] ?? null,
                    'no_kk' => $this->data['no_kk'] ?? null,
                    'no_reg_akta' => $this->data['no_reg_akta'] ?? null,
                    'nama_lengkap' => $this->data['nama_lengkap'] ?? null,
                    'jenis_kelamin' => $this->data['jenis_kelamin'] ?? null,
                    'agama' => $this->data['agama'] ?? null,
                    'tempat_lahir' => $this->data['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $this->data['tanggal_lahir'] ?? null,
                    'jumlah_saudara_kandung' => $this->data['jumlah_saudara_kandung'] ?? 0,
                    'anak_ke' => $this->data['anak_ke'] ?? 1,
                    'no_hp' => $this->data['no_hp'] ?? null,
                    'email' => $this->data['email'] ?? null,
                ]);
            } elseif ($section === 'alamat') {
                $student->update([
                    'alamat_jalan' => $this->data['alamat_jalan'] ?? null,
                    'dusun' => $this->data['dusun'] ?? null,
                    'rt' => $this->data['rt'] ?? null,
                    'rw' => $this->data['rw'] ?? null,
                    'desa_kelurahan' => $this->data['desa_kelurahan'] ?? null,
                    'kecamatan' => $this->data['kecamatan'] ?? null,
                    'kabupaten_kota' => $this->data['kabupaten_kota'] ?? null,
                    'provinsi' => $this->data['provinsi'] ?? null,
                    'kodepos' => $this->data['kodepos'] ?? null,
                    'tempat_tinggal' => $this->data['tempat_tinggal'] ?? null,
                    'mode_transportasi' => $this->data['mode_transportasi'] ?? null,
                    'no_hp_ortu' => $this->data['no_hp_ortu'] ?? null,
                    'no_telp_rumah' => $this->data['no_telp_rumah'] ?? null,
                ]);
            } elseif ($section === 'orangtua') {
                if (!empty($this->data['parent_data'])) {
                    $cleanData = array_map(fn($v) => $v === '' ? null : $v, $this->data['parent_data']);
                    // Remove non-fillable keys
                    unset($cleanData['id'], $cleanData['student_id'], $cleanData['created_at'], $cleanData['updated_at']);
                    $student->parent()->updateOrCreate(['student_id' => $student->id], $cleanData);
                }
            } elseif ($section === 'periodik') {
                $student->update([
                    'tinggi_badan' => $this->data['tinggi_badan'] ?? null,
                    'berat_badan' => $this->data['berat_badan'] ?? null,
                    'lingkar_kepala' => $this->data['lingkar_kepala'] ?? null,
                    'jarak_sekolah_meter' => $this->data['jarak_sekolah_meter'] ?? null,
                    'waktu_tempuh_menit' => $this->data['waktu_tempuh_menit'] ?? null,
                ]);
            } elseif ($section === 'akademik') {
                if (!empty($this->data['grade_data'])) {
                    $gradeData = $this->data['grade_data'];
                    unset($gradeData['id'], $gradeData['student_id'], $gradeData['created_at'], $gradeData['updated_at']);
                    $student->grade()->updateOrCreate(['student_id' => $student->id], $gradeData);
                }
                
                // Save Achievements
                $student->achievements()->delete();
                foreach ($this->data['achievements_data'] as $ach) {
                    $achData = $ach;
                    unset($achData['id'], $achData['student_id'], $achData['created_at'], $achData['updated_at']);
                    $student->achievements()->create($achData);
                }
            } elseif ($section === 'kip') {
                $student->update([
                    'punya_kip' => $this->data['punya_kip'] ?? false,
                    'nomor_kip' => $this->data['nomor_kip'] ?? null,
                    'penerima_kip' => $this->data['penerima_kip'] ?? true,
                    'alasan_menolak_pip' => $this->data['alasan_menolak_pip'] ?? null,
                ]);
            }
        });

        session()->flash('success', 'Bagian ' . ucfirst($section) . ' berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.frontend-registration-form-v2');
    }
}
