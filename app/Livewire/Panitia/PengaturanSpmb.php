<?php

namespace App\Livewire\Panitia;

use App\Models\SchoolInfo;
use App\Models\PpdbSchedule;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\SchoolOfOrigin;
use App\Models\AppSetting;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Panitia\Traits\HandlesSchoolInfo;
use App\Livewire\Panitia\Traits\HandlesSchedule;
use App\Livewire\Panitia\Traits\HandlesAdmissionPaths;
use App\Livewire\Panitia\Traits\HandlesRanges;
use App\Livewire\Panitia\Traits\HandlesScoring;
use App\Livewire\Panitia\Traits\HandlesSchoolsOfOrigin;
use App\Livewire\Panitia\Traits\HandlesSystemConfig;

class PengaturanSpmb extends Component
{
    use WithPagination, WithFileUploads;
    use HandlesSchoolInfo, HandlesSchedule, HandlesAdmissionPaths, HandlesRanges, HandlesScoring, HandlesSchoolsOfOrigin, HandlesSystemConfig;

    public $activeTab = 'informasi';
    public bool $hasPermission = true;
    public $activeAcademicYearName;

    protected $rules = [
        'nama_sekolah' => 'required|min:5',
        'npsn' => 'required|numeric',
        'logo' => 'nullable|image|max:2048', // 2MB max
        'logo_kanan' => 'nullable|image|max:2048', // 2MB max
    ];

    public function mount()
    {
        if (auth()->check() && !auth()->user()->hasAnyRole(['superadmin', 'admin_sekolah'])) {
            $this->hasPermission = false;
        }

        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $this->activeAcademicYearName = $activeYear?->nama ?? 'Belum Ada';
        
        if ($activeYear) {
            $this->ay_id = $activeYear->id;
            $this->ay_nama = $activeYear->nama;
            $this->ay_tahun_mulai = $activeYear->tahun_mulai;
            $this->ay_tahun_selesai = $activeYear->tahun_selesai;
        }
        
        // Load School Info
        $school = SchoolInfo::where('id', $user->school_info_id)->first() ?? SchoolInfo::first();
        if ($school) {
            $this->schoolInfoId = $school->id;
            $this->nama_sekolah = $school->nama_sekolah;
            $this->npsn = $school->npsn;
            $this->alamat = $school->alamat;
            $this->kelurahan = $school->kelurahan;
            $this->kecamatan = $school->kecamatan;
            $this->kabupaten_kota = $school->kabupaten_kota;
            $this->provinsi = $school->provinsi;
            $this->kode_pos = $school->kode_pos;
            $this->telepon = $school->telepon;
            $this->email = $school->email;
            $this->website = $school->website;
            $this->kepala_sekolah = $school->kepala_sekolah;
            $this->nip_ks = $school->nip_ks;
            $this->nama_ketua_panitia = $school->nama_ketua_panitia;
            $this->nip_ketua_panitia = $school->nip_ketua_panitia;
            $this->daya_tampung = $school->daya_tampung;
            $this->currentLogo = $school->logo;
            $this->currentLogoKanan = $school->logo_kanan;
        }

        // Load Schedule
        if ($activeYear) {
            $schedule = PpdbSchedule::where('academic_year_id', $activeYear->id)
                ->whereNull('school_info_id')
                ->first();
            
            if ($schedule) {
                $this->scheduleId = $schedule->id;
                $this->tgl_pendaftaran_1 = $schedule->tgl_pendaftaran_1?->format('Y-m-d');
                $this->tgl_pendaftaran_2 = $schedule->tgl_pendaftaran_2?->format('Y-m-d');
                $this->tgl_pendaftaran_3 = $schedule->tgl_pendaftaran_3?->format('Y-m-d');
                $this->tgl_pendaftaran_4 = $schedule->tgl_pendaftaran_4?->format('Y-m-d');
                $this->tgl_ukur_jarak_1 = $schedule->tgl_ukur_jarak_1?->format('Y-m-d');
                $this->tgl_ukur_jarak_2 = $schedule->tgl_ukur_jarak_2?->format('Y-m-d');
                $this->tgl_analisis_mulai = $schedule->tgl_analisis_mulai?->format('Y-m-d');
                $this->tgl_analisis_selesai = $schedule->tgl_analisis_selesai?->format('Y-m-d');
                $this->tgl_pengumuman = $schedule->tgl_pengumuman?->format('Y-m-d');
                $this->tgl_daftar_ulang_1 = $schedule->tgl_daftar_ulang_1?->format('Y-m-d');
                $this->tgl_daftar_ulang_2 = $schedule->tgl_daftar_ulang_2?->format('Y-m-d');
                $this->tgl_awal_tahun = $schedule->tgl_awal_tahun?->format('Y-m-d');
                $this->is_aktif_jadwal = $schedule->is_aktif;
                $this->keterangan_jadwal = $schedule->keterangan;
            }
        }

        // Load Scoring Config
        $this->bobot_rapot = AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25;
        $this->bobot_tka = AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75;
        $this->mode_input_prestasi = AppSetting::where('key', 'mode_input_prestasi')->first()?->value ?? 'otomatis';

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

        // Load App Settings
        $this->reg_no_auto = AppSetting::where('key', 'reg_no_auto')->first()?->value == '1';
        $this->reg_no_auto_mandiri = AppSetting::where('key', 'reg_no_auto_mandiri')->first()?->value == '1';

        $allPaths = AdmissionPath::all();
        foreach ($allPaths as $p) {
            $this->path_prefixes[$p->id] = [
                'panitia' => $p->prefix_panitia,
                'mandiri' => $p->prefix_mandiri,
            ];
        }
        $this->enable_peringkat = AppSetting::where('key', 'enable_peringkat')->first()?->value != '0';
        $this->enable_data_pendaftar = AppSetting::where('key', 'enable_data_pendaftar')->first()?->value != '0';
        $this->enable_pendaftaran_mandiri = AppSetting::where('key', 'enable_pendaftaran_mandiri')->first()?->value != '0';
        $this->enable_pendaftaran_panitia = AppSetting::where('key', 'enable_pendaftaran_panitia')->first()?->value != '0';
        $this->enable_ukur_jarak = AppSetting::where('key', 'enable_ukur_jarak')->first()?->value != '0';
        $this->enable_pengumuman = AppSetting::where('key', 'enable_pengumuman')->first()?->value != '0';
        $this->current_file_sk = AppSetting::where('key', 'file_sk_pengumuman')->first()?->value;
        $this->current_file_daftar = AppSetting::where('key', 'file_daftar_siswa')->first()?->value;

        $this->pendaftaran_mandiri_open_title = AppSetting::where('key', 'pendaftaran_mandiri_open_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_open_desc = AppSetting::where('key', 'pendaftaran_mandiri_open_desc')->first()?->value ?? '';
        $this->pendaftaran_mandiri_closed_title = AppSetting::where('key', 'pendaftaran_mandiri_closed_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_closed_desc = AppSetting::where('key', 'pendaftaran_mandiri_closed_desc')->first()?->value ?? '';
        
        $this->pendaftaran_mandiri_draft_title = AppSetting::where('key', 'pendaftaran_mandiri_draft_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_draft_desc = AppSetting::where('key', 'pendaftaran_mandiri_draft_desc')->first()?->value ?? '';
        $this->pendaftaran_mandiri_verified_title = AppSetting::where('key', 'pendaftaran_mandiri_verified_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_verified_desc = AppSetting::where('key', 'pendaftaran_mandiri_verified_desc')->first()?->value ?? '';
        $this->pendaftaran_mandiri_accepted_title = AppSetting::where('key', 'pendaftaran_mandiri_accepted_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_accepted_desc = AppSetting::where('key', 'pendaftaran_mandiri_accepted_desc')->first()?->value ?? '';
        $this->pendaftaran_mandiri_rejected_title = AppSetting::where('key', 'pendaftaran_mandiri_rejected_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_rejected_desc = AppSetting::where('key', 'pendaftaran_mandiri_rejected_desc')->first()?->value ?? '';
        $this->pendaftaran_mandiri_withdrawn_title = AppSetting::where('key', 'pendaftaran_mandiri_withdrawn_title')->first()?->value ?? '';
        $this->pendaftaran_mandiri_withdrawn_desc = AppSetting::where('key', 'pendaftaran_mandiri_withdrawn_desc')->first()?->value ?? '';

        // Mode Verifikasi
        $this->enable_mode_verifikasi = AppSetting::where('key', 'enable_mode_verifikasi')->first()?->value == '1';
        $this->mode_verifikasi_title = AppSetting::where('key', 'mode_verifikasi_title')->first()?->value ?? '';
        $this->mode_verifikasi_desc = AppSetting::where('key', 'mode_verifikasi_desc')->first()?->value ?? '';
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function render()
    {
        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        $schoolId = $user->school_info_id ?? SchoolInfo::first()?->id;

        $paths = AdmissionPath::where('school_info_id', $schoolId)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('urutan', 'asc')
            ->get();

        $distanceRanges = DistanceRange::where(function($q) use ($schoolId) {
                $q->where('school_info_id', $schoolId)->orWhereNull('school_info_id');
            })->orderBy('min_distance')->get();
            
        $scoreRanges = ScoreRange::where(function($q) use ($schoolId) {
                $q->where('school_info_id', $schoolId)->orWhereNull('school_info_id');
            })->orderBy('min_score')->get();

        $likeOperator = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $schoolsOfOrigin = SchoolOfOrigin::where(function($q) use ($likeOperator) {
                $q->where('nama', $likeOperator, '%' . $this->searchSchool . '%')
                  ->orWhere('npsn', $likeOperator, '%' . $this->searchSchool . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.panitia.pengaturan-spmb', [
            'paths' => $paths,
            'distanceRanges' => $distanceRanges,
            'scoreRanges' => $scoreRanges,
            'schoolsOfOrigin' => $schoolsOfOrigin,
        ]);
    }
}
