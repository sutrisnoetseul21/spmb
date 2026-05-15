<?php

namespace App\Livewire\Panitia;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;

class Profile extends Component
{
    public $name;
    public $email;
    public $nip;
    public $password_for_profile;
    
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        $this->nip = $user->nip;
    }

    public function updateProfile()
    {
        $user = Auth::user();

        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'nip' => 'nullable|string|max:25',
            'password_for_profile' => ['required', 'current_password'],
        ], [
            'password_for_profile.required' => 'Masukkan password Anda untuk mengonfirmasi perubahan.',
            'password_for_profile.current_password' => 'Password yang Anda masukkan salah.',
        ]);

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'nip' => $this->nip,
        ]);

        $this->reset('password_for_profile');

        session()->flash('profile_success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword()
    {
        $user = Auth::user();

        $this->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password saat ini tidak cocok.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
        ]);

        $user->update([
            'password' => Hash::make($this->new_password),
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);

        session()->flash('password_success', 'Password berhasil diubah.');
    }

    public function render()
    {
        return view('livewire.panitia.profile');
    }
}
