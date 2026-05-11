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

class FrontendRegistrationV3 extends Component
{
    use WithFileUploads;

    // Wizard State
    public int $currentStep = 1;
    public int $totalSteps = 7;
    
    // Step 1: Pendaftaran
    public $no_pendaftaran;
    public $tanggal_mendaftar;
    public $admission_path_id;
    public $school_of_origin_id;
    public $status_seleksi = 'verified';
    public $searchOriginSchool = '';
    
    // Ukur Jarak Integration
    public $has_measured_distance = null;
    public $search_ukur_jarak = '';
    public $ukur_jarak_student_id = null;
    public $ukur_jarak_student = null;
    
    // Popup State
    public $showConfirmModal = false;
    public $showSuccessModal = false;
    public $newStudentId = null;
    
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
    
    // Berkas Pendukung Jalur (upload bukti jarak / raport / piagam) - Repeater
    public $berkas_pendukung_jalur = [null];
    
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
    
    // Quick Add School
    public $showQuickSchoolModal = false;
    public $new_school_nama, $new_school_npsn;

    // System Settings
    public $isAutoNumbering = false;
    public $autoNumberPrefix = '';
    public bool $hasPermission = true;

    public function mount(): void
    {
        // Permission check for panitia
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            if (!(auth()->user()->dashboard_permissions['registrasi'] ?? false)) {
                $this->hasPermission = false;
                return;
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
        if (in_array($today, $registrationDates)) {
            $this->tanggal_mendaftar = $today;
        } elseif (!empty($registrationDates)) {
            $this->tanggal_mendaftar = $registrationDates[0];
        } else {
            $this->tanggal_mendaftar = $today;
        }

        // AUTO-FILL dari Google Session jika ada
        if (session()->has('google_auth_data')) {
            $googleData = session('google_auth_data');
            $this->nama_lengkap = $googleData['name'] ?? $this->nama_lengkap;
            $this->email = $googleData['email'] ?? $this->email;
        }

        // Load Settings
        $this->isAutoNumbering = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->autoNumberPrefix = AppSetting::where('key', 'reg_no_prefix')->first()?->value ?? '';
        
        if ($this->isAutoNumbering) {
            $this->no_pendaftaran = 'Otomatis (Sistem)';
        } else {
            if (!empty($this->autoNumberPrefix)) {
                $this->no_pendaftaran = $this->autoNumberPrefix;
            }
        }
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

    public function addBerkasJalur()
    {
        $this->berkas_pendukung_jalur[] = null;
    }

    public function removeBerkasJalur($index)
    {
        unset($this->berkas_pendukung_jalur[$index]);
        $this->berkas_pendukung_jalur = array_values($this->berkas_pendukung_jalur);
        if (empty($this->berkas_pendukung_jalur)) {
            $this->berkas_pendukung_jalur = [null];
        }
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

    public function getUkurJarakStudentsProperty()
    {
        if (empty($this->search_ukur_jarak)) return [];
        return Student::where('is_ukur_jarak', true)
            ->where('is_ukur_jarak_used', false)
            ->where(function ($q) {
                $q->where('nama_lengkap', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nik', 'like', '%' . $this->search_ukur_jarak . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search_ukur_jarak . '%');
            })
            ->take(10)
            ->get();
    }

    public function selectUkurJarakStudent($id)
    {
        $student = Student::with(['documents', 'schoolOfOrigin'])->find($id);
        if ($student) {
            $this->ukur_jarak_student_id = $id;
            $this->ukur_jarak_student = $student;
            $this->nama_lengkap = $student->nama_lengkap;
            $this->nik = $student->nik;
            $this->nisn = $student->nisn;
            $this->jarak_sekolah_meter = $student->jarak_sekolah_meter;
            
            if ($student->school_of_origin_id) {
                $this->school_of_origin_id = $student->school_of_origin_id;
                $this->searchOriginSchool = $student->schoolOfOrigin?->nama ?? '';
            }
        }
    }

    public function clearUkurJarakSelection()
    {
        $this->ukur_jarak_student_id = null;
        $this->ukur_jarak_student = null;
        $this->search_ukur_jarak = '';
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
                'no_pendaftaran' => [
                    'nullable',
                    function ($attribute, $value, $fail) {
                        if ($value) {
                            $exists = \App\Models\Student::where('no_pendaftaran', $value)
                                ->where('academic_year_id', $this->academic_year_id)
                                ->exists();
                            if ($exists) {
                                $fail('Nomor Pendaftaran ini sudah digunakan oleh pendaftar lain.');
                            }
                        }
                    },
                ],
            ]);
        } elseif ($this->currentStep == 2) {
            $this->validate([
                'nama_lengkap' => 'required|string|max:255',
                'jenis_kelamin' => 'required|in:L,P',
                'agama' => 'required|string',
                'tempat_lahir' => 'required|string|max:255',
                'tanggal_lahir' => 'required|date',
                'anak_ke' => 'required|numeric|min:1',
                'no_hp' => 'required|string',
                'email' => [
                    'nullable',
                    'email',
                    function ($attribute, $value, $fail) {
                        if ($value) {
                            $exists = \App\Models\Student::where('email', $value)->first();
                            if ($exists) {
                                $fail("Email ini sudah digunakan oleh No Pendaftaran: " . $exists->no_pendaftaran);
                            }
                        }
                    },
                ],
                'nisn' => [
                    'nullable',
                    'numeric',
                    'digits:10',
                    function ($attribute, $value, $fail) {
                        if ($value) {
                            $query = \App\Models\Student::where('nisn', $value);
                            if ($this->ukur_jarak_student_id) {
                                $query->where('id', '!=', $this->ukur_jarak_student_id);
                            }
                            $exists = $query->first();
                            if ($exists && $exists->is_ukur_jarak && !$exists->is_ukur_jarak_used) {
                                // If it's another draft ukur jarak, we shouldn't fail immediately unless it's another actual registration
                                // But safely, we can just warn if it's an actual registered student
                                // Skip fail if it's just an unused draft
                            } elseif ($exists) {
                                $fail("NISN ini sudah terdaftar dengan No Pendaftaran: " . ($exists->no_pendaftaran ?? 'Draft'));
                            }
                        }
                    },
                ],
                'nik' => [
                    'required',
                    'numeric',
                    'digits:16',
                    function ($attribute, $value, $fail) {
                        $query = \App\Models\Student::where('nik', $value);
                        if ($this->ukur_jarak_student_id) {
                            $query->where('id', '!=', $this->ukur_jarak_student_id);
                        }
                        $exists = $query->first();
                        if ($exists && $exists->is_ukur_jarak && !$exists->is_ukur_jarak_used) {
                            // Skip fail if it's just an unused draft
                        } elseif ($exists) {
                            $fail("NIK ini sudah terdaftar dengan No Pendaftaran: " . ($exists->no_pendaftaran ?? 'Draft'));
                        }
                    },
                ],
            ]);
        } elseif ($this->currentStep == 4) {
            $this->validate([
                'parent_data.nama_ayah' => 'required|string|max:255',
                'parent_data.pendidikan_ayah' => 'required',
                'parent_data.pekerjaan_ayah' => 'required',
                'parent_data.penghasilan_ayah' => 'required',
                'parent_data.nama_ibu' => 'required|string|max:255',
                'parent_data.pendidikan_ibu' => 'required',
                'parent_data.pekerjaan_ibu' => 'required',
                'parent_data.penghasilan_ibu' => 'required',
            ]);
        }
    }

    public function confirmSave()
    {
        $this->validateStep();
        $this->showConfirmModal = true;
    }

    public function save()
    {
        $this->showConfirmModal = false;

        $isPanitia = auth()->check() && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'panitia', 'input_peserta']);
        if ($isPanitia && !get_setting('enable_pendaftaran_panitia', true)) {
            session()->flash('error', 'Mohon maaf, penginputan pendaftaran oleh panitia saat ini sedang dinonaktifkan.');
            return;
        }

        $this->validateStep();
        
        DB::beginTransaction();
        try {
            if ($this->isAutoNumbering) {
                // Generate next number based on the HIGHEST existing registration number string
                $lastStudent = Student::where('academic_year_id', $this->academic_year_id)
                    ->where('no_pendaftaran', 'like', $this->autoNumberPrefix . '%')
                    ->orderBy('no_pendaftaran', 'desc') // Order by number string, not ID
                    ->first();
                
                $nextNumber = 1;
                if ($lastStudent) {
                    $lastNo = str_replace($this->autoNumberPrefix, '', $lastStudent->no_pendaftaran);
                    preg_match('/\d+/', $lastNo, $matches);
                    $nextNumber = isset($matches[0]) ? (int)$matches[0] + 1 : 1;
                }

                // Safety loop to ensure uniqueness
                while (true) {
                    $candidateNo = $this->autoNumberPrefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
                    $exists = Student::where('no_pendaftaran', $candidateNo)
                        ->where('academic_year_id', $this->academic_year_id)
                        ->exists();
                    
                    if (!$exists) {
                        $this->no_pendaftaran = $candidateNo;
                        break;
                    }
                    $nextNumber++;
                }
            }

            $googleData = session('google_auth_data');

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
                'tinggi_badan' => $this->tinggi_badan,
                'berat_badan' => $this->berat_badan,
                'lingkar_kepala' => $this->lingkar_kepala,
                'jarak_sekolah_meter' => $this->jarak_sekolah_meter,
                'waktu_tempuh_menit' => $this->waktu_tempuh_menit,
                'email' => $this->email,
                'google_id' => $googleData['google_id'] ?? null,
                'avatar' => $googleData['avatar'] ?? null,
                'punya_kip' => $this->punya_kip,
                'nomor_kip' => $this->nomor_kip,
                'penerima_kip' => $this->penerima_kip,
                'alasan_menolak_pip' => $this->alasan_menolak_pip,
                'school_info_id' => $this->school_info_id,
                'academic_year_id' => $this->academic_year_id,
                'created_by' => auth()->id(),
                'password' => bcrypt($this->nisn), // Default password is NISN
            ];

            if ($this->ukur_jarak_student_id) {
                $student = Student::findOrFail($this->ukur_jarak_student_id);
                $student->update($studentData);
                $student->update(['is_ukur_jarak_used' => true]);
            } else {
                // Cek sekali lagi apakah ada draft ukur jarak dengan NIK/NISN yang sama (jika user tidak memilih lewat pencarian)
                $existingDraft = Student::where('is_ukur_jarak', true)
                    ->where('is_ukur_jarak_used', false)
                    ->where(function($q) {
                        if ($this->nisn) $q->where('nisn', $this->nisn);
                        if ($this->nik) $q->orWhere('nik', $this->nik);
                    })->first();

                if ($existingDraft) {
                    $student = $existingDraft;
                    $student->update($studentData);
                    $student->update(['is_ukur_jarak_used' => true]);
                } else {
                    $student = Student::create($studentData);
                }
            }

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
                    $path = $this->storeCompressedFile($doc['file_path'], $folder, $student, $doc['jenis_dokumen']);
                    $student->documents()->create([
                        'jenis_dokumen' => $doc['jenis_dokumen'],
                        'file_path' => $path,
                    ]);
                }
            }

            // Save Berkas Pendukung Jalur (Multiple)
            if ($this->has_measured_distance && $this->ukur_jarak_student_id) {
                // Mark the draft as used
                Student::where('id', $this->ukur_jarak_student_id)->update(['is_ukur_jarak_used' => true]);
                
                // Copy the document from ukur jarak
                $ukurJarakStudent = Student::with('documents')->find($this->ukur_jarak_student_id);
                if ($ukurJarakStudent) {
                    $doc = $ukurJarakStudent->documents->where('jenis_dokumen', 'bukti_jarak')->first();
                    if ($doc) {
                        $student->documents()->create([
                            'jenis_dokumen' => 'Bukti Jarak (Surat Domisili/KK)',
                            'file_path' => $doc->file_path,
                            'status' => 'valid',
                        ]);
                    }
                }
            } elseif (!empty($this->berkas_pendukung_jalur)) {
                $selectedPath = AdmissionPath::find($this->admission_path_id);
                $jenisLabel = ($selectedPath?->dasar_seleksi === 'jarak') ? 'Bukti Jarak (Surat Domisili/KK)' : 'Bukti Nilai (Raport/Piagam)';
                
                // If it's an array of files
                if (is_array($this->berkas_pendukung_jalur)) {
                    foreach ($this->berkas_pendukung_jalur as $index => $file) {
                        if ($file) {
                            $pathPrefix = $jenisLabel . '-' . ($index + 1);
                            $filePath = $this->storeCompressedFile($file, $folder, $student, $pathPrefix);
                            $student->documents()->create([
                                'jenis_dokumen' => $jenisLabel . ' ' . ($index + 1),
                                'file_path' => $filePath,
                            ]);
                        }
                    }
                } else {
                    // Fallback just in case
                    $filePath = $this->storeCompressedFile($this->berkas_pendukung_jalur, $folder, $student, $jenisLabel);
                    $student->documents()->create([
                        'jenis_dokumen' => $jenisLabel,
                        'file_path' => $filePath,
                    ]);
                }
            }

            DB::commit();

            // Bersihkan sesi google
            session()->forget('google_auth_data');

            // Jika bukan admin/panitia yang login, maka ini pendaftaran mandiri
            if (!auth()->check()) {
                Auth::guard('student')->login($student);
                session()->flash('success', 'Pendaftaran berhasil! Selamat datang di dashboard pendaftaran Anda.');
                return redirect()->route('student.dashboard');
            }

            // Jika panitia, tampilkan popup sukses dengan opsi lanjutan
            $this->newStudentId = $student->id;
            $this->showSuccessModal = true;

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function resetRegistration()
    {
        return redirect()->route('pendaftaran');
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

    public function saveQuickSchool()
    {
        $this->validate([
            'new_school_nama' => 'required|min:3',
            'new_school_npsn' => 'nullable|numeric|digits:8',
        ]);

        $school = SchoolOfOrigin::create([
            'nama' => $this->new_school_nama,
            'npsn' => $this->new_school_npsn,
            'school_info_id' => $this->school_info_id,
            'academic_year_id' => $this->academic_year_id,
        ]);

        $this->school_of_origin_id = $school->id;
        $this->searchOriginSchool = $school->nama;
        $this->showQuickSchoolModal = false;
        $this->reset(['new_school_nama', 'new_school_npsn']);
        
        session()->flash('success', 'Sekolah baru berhasil ditambahkan!');
    }

    public function selectSchool($id, $nama)
    {
        $this->school_of_origin_id = $id;
        $this->searchOriginSchool = $nama;
    }

    public function clearSchool()
    {
        $this->school_of_origin_id = null;
        $this->searchOriginSchool = '';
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

        $admissionPaths = AdmissionPath::where('school_info_id', $this->school_info_id)->where('academic_year_id', $this->academic_year_id)->get();
        $selectedDasarSeleksi = $admissionPaths->firstWhere('id', $this->admission_path_id)?->dasar_seleksi;
        
        $isPanitia = auth()->check() && auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah', 'panitia', 'input_peserta']);
        $isBlocked = $isPanitia && !get_setting('enable_pendaftaran_panitia', true);

        return view('livewire.frontend-registration-v3', [
            'admissionPaths' => $admissionPaths,
            'selectedDasarSeleksi' => $selectedDasarSeleksi,
            'schoolsOfOrigin' => SchoolOfOrigin::where('nama', 'like', '%' . $this->searchOriginSchool . '%')
                                ->orWhere('npsn', 'like', '%' . $this->searchOriginSchool . '%')
                                ->orderBy('nama')
                                ->take(100)
                                ->get(),
            'registrationDates' => $registrationDates,
            'isBlocked' => $isBlocked,
            'schedule' => $schedule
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
                
                if ($image->width() > 1200) {
                    $image->scale(width: 1200);
                }
                
                $fileName = $baseFileName . '.jpg';
                $path = $folder . '/' . $fileName;
                
                $encoded = $image->toJpeg(75);
                \Illuminate\Support\Facades\Storage::disk('public')->put($path, (string)$encoded);
                return $path;
            } catch (\Exception $e) {
                return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public');
            }
        }
        return $file->storeAs($folder, $baseFileName . '.' . $extension, 'public');
    }
}
