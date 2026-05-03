<?php

namespace App\Livewire\Panitia;

use App\Models\SchoolInfo;
use App\Models\PpdbSchedule;
use App\Models\AdmissionPath;
use App\Models\AcademicYear;
use App\Models\DistanceRange;
use App\Models\ScoreRange;
use App\Models\SchoolOfOrigin;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class PengaturanSpmb extends Component
{
    use WithPagination;

    public $activeTab = 'informasi';
    
    // Tab: Informasi Sekolah
    public $schoolInfoId;
    public $nama_sekolah, $npsn, $alamat_sekolah, $telepon, $email_sekolah, $website, $visi, $misi;

    // Tab: Jadwal
    public $scheduleId;
    public $tgl_pendaftaran_1, $tgl_pendaftaran_3, $tgl_analisis_mulai, $tgl_analisis_selesai, $tgl_pengumuman, $tgl_daftar_ulang_1, $tgl_daftar_ulang_2;

    // Tab: Jalur (State for modal)
    public $showPathModal = false;
    public $pathId;
    public $path_nama, $path_kuota, $path_kuota_persen, $path_dasar_seleksi, $path_status;

    // Tab: Range (State for modals)
    public $showRangeModal = false;
    public $rangeType; // 'distance' or 'score'
    public $rangeId;
    public $range_label, $range_min, $range_max, $range_point;

    // Tab: Asal Sekolah
    public $searchSchool = '';

    protected $rules = [
        'nama_sekolah' => 'required|min:5',
        'npsn' => 'required|numeric',
    ];

    public function mount()
    {
        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        // Load School Info
        $school = SchoolInfo::find($user->school_info_id);
        if ($school) {
            $this->schoolInfoId = $school->id;
            $this->nama_sekolah = $school->nama_sekolah;
            $this->npsn = $school->npsn;
            $this->alamat_sekolah = $school->alamat_sekolah;
            $this->telepon = $school->telepon;
            $this->email_sekolah = $school->email_sekolah;
            $this->website = $school->website;
            $this->visi = $school->visi;
            $this->misi = $school->misi;
        }

        // Load Schedule
        if ($activeYear) {
            $schedule = PpdbSchedule::where('academic_year_id', $activeYear->id)
                ->where('school_info_id', $user->school_info_id)
                ->first();
            
            if ($schedule) {
                $this->scheduleId = $schedule->id;
                $this->tgl_pendaftaran_1 = $schedule->tgl_pendaftaran_1?->format('Y-m-d');
                $this->tgl_pendaftaran_3 = $schedule->tgl_pendaftaran_3?->format('Y-m-d');
                $this->tgl_analisis_mulai = $schedule->tgl_analisis_mulai?->format('Y-m-d');
                $this->tgl_analisis_selesai = $schedule->tgl_analisis_selesai?->format('Y-m-d');
                $this->tgl_pengumuman = $schedule->tgl_pengumuman?->format('Y-m-d');
                $this->tgl_daftar_ulang_1 = $schedule->tgl_daftar_ulang_1?->format('Y-m-d');
                $this->tgl_daftar_ulang_2 = $schedule->tgl_daftar_ulang_2?->format('Y-m-d');
            }
        }
    }

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function saveSchoolInfo()
    {
        $this->validate([
            'nama_sekolah' => 'required',
            'npsn' => 'required',
        ]);

        SchoolInfo::find($this->schoolInfoId)->update([
            'nama_sekolah' => $this->nama_sekolah,
            'npsn' => $this->npsn,
            'alamat_sekolah' => $this->alamat_sekolah,
            'telepon' => $this->telepon,
            'email_sekolah' => $this->email_sekolah,
            'website' => $this->website,
            'visi' => $this->visi,
            'misi' => $this->misi,
        ]);

        session()->flash('success', 'Profil sekolah berhasil diperbarui.');
    }

    public function saveSchedule()
    {
        $activeYear = AcademicYear::where('is_aktif', true)->first();
        if (!$activeYear) return;

        PpdbSchedule::updateOrCreate(
            ['academic_year_id' => $activeYear->id, 'school_info_id' => Auth::user()->school_info_id],
            [
                'tgl_pendaftaran_1' => $this->tgl_pendaftaran_1,
                'tgl_pendaftaran_3' => $this->tgl_pendaftaran_3,
                'tgl_analisis_mulai' => $this->tgl_analisis_mulai,
                'tgl_analisis_selesai' => $this->tgl_analisis_selesai,
                'tgl_pengumuman' => $this->tgl_pengumuman,
                'tgl_daftar_ulang_1' => $this->tgl_daftar_ulang_1,
                'tgl_daftar_ulang_2' => $this->tgl_daftar_ulang_2,
            ]
        );

        session()->flash('success', 'Jadwal SPMB berhasil diperbarui.');
    }

    // Modal Path Handlers
    public function openPathModal($id = null)
    {
        $this->pathId = $id;
        if ($id) {
            $path = AdmissionPath::find($id);
            $this->path_nama = $path->nama;
            $this->path_kuota = $path->kuota;
            $this->path_kuota_persen = $path->kuota_persen;
            $this->path_dasar_seleksi = $path->dasar_seleksi;
            $this->path_status = $path->status;
        } else {
            $this->reset(['path_nama', 'path_kuota', 'path_kuota_persen', 'path_dasar_seleksi', 'path_status']);
            $this->path_status = true;
            $this->path_dasar_seleksi = 'jarak';
        }
        $this->showPathModal = true;
    }

    public function savePath()
    {
        $this->validate([
            'path_nama' => 'required',
            'path_kuota' => 'required|numeric',
            'path_dasar_seleksi' => 'required',
        ]);

        $activeYear = AcademicYear::where('is_aktif', true)->first();
        
        AdmissionPath::updateOrCreate(
            ['id' => $this->pathId],
            [
                'school_info_id' => Auth::user()->school_info_id,
                'academic_year_id' => $activeYear->id,
                'nama' => $this->path_nama,
                'kuota' => $this->path_kuota,
                'kuota_persen' => $this->path_kuota_persen ?? 0,
                'dasar_seleksi' => $this->path_dasar_seleksi,
                'status' => $this->path_status,
            ]
        );

        $this->showPathModal = false;
        session()->flash('success', 'Jalur pendaftaran berhasil disimpan.');
    }

    public function render()
    {
        $user = Auth::user();
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        $paths = AdmissionPath::where('school_info_id', $user->school_info_id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();

        $distanceRanges = DistanceRange::where('school_info_id', $user->school_info_id)->orderBy('min_distance')->get();
        $scoreRanges = ScoreRange::where('school_info_id', $user->school_info_id)->orderBy('min_score')->get();

        $schoolsOfOrigin = SchoolOfOrigin::where(function($q) {
                $q->where('nama', 'like', '%' . $this->searchSchool . '%')
                  ->orWhere('npsn', 'like', '%' . $this->searchSchool . '%');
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
