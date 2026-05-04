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
        return view('livewire.student-dashboard');
    }
}
