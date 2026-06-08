<?php

namespace App\Livewire;

use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class StudentDashboard extends Component
{
    public $student;
    public $googleData;
    public $activeMenu = 'home'; // home, data, status

    public function mount()
    {
        // Ambil data dari Guard Student jika sudah login
        $this->student = Auth::guard('student')->user();
        
        // Ambil data dari Session jika baru login Google (belum terdaftar)
        $this->googleData = session('google_auth_data');

        // Jika tidak ada keduanya, tendang ke login
        if (!$this->student && !$this->googleData) {
            return redirect()->route('login-siswa');
        }
    }

    public function setMenu($menu)
    {
        $this->activeMenu = $menu;
    }

    public function render()
    {
        $schedule = null;
        $currentSchool = app()->bound('currentSchool') ? app('currentSchool') : \App\Models\SchoolInfo::first();
        $activeYear = \App\Models\AcademicYear::where('is_aktif', true)->first();

        if ($this->student) {
            $currentSchool = $this->student->schoolInfo;
            $activeYear = $this->student->academicYear;

            $schedule = \App\Models\PpdbSchedule::where('academic_year_id', $this->student->academic_year_id)
                ->where(function($q) {
                    $q->where('school_info_id', $this->student->school_info_id)
                      ->orWhereNull('school_info_id');
                })
                ->orderBy('school_info_id', 'desc') // Utamakan jadwal spesifik sekolah
                ->first();
        }

        // Peta warna primary berdasarkan preset tema yang dipilih di Pengaturan Aplikasi
        $themeColorMap = [
            'ocean-blue'    => '#0077b6',
            'forest-green'  => '#10b981',
            'royal-purple'  => '#7c3aed',
            'crimson-red'   => '#dc2626',
            'midnight-dark' => '#818cf8',
        ];
        $appTheme    = get_setting('app_theme', 'ocean-blue');
        $primaryColor = $themeColorMap[$appTheme] ?? '#0077b6';

        return view('livewire.student-dashboard', [
            'schedule'              => $schedule,
            'currentSchool'         => $currentSchool,
            'activeYear'            => $activeYear,
            'isPengumumanEnabled'   => get_setting('enable_pengumuman', false),
            'isModeVerifikasi'      => get_setting('enable_mode_verifikasi', false) === '1',
            'modeVerifikasiTitle'   => get_setting('mode_verifikasi_title', ''),
            'modeVerifikasiDesc'    => get_setting('mode_verifikasi_desc', ''),
            'primaryColor'          => $primaryColor,
        ]);
    }
}
