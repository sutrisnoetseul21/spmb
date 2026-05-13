<?php

namespace App\Imports;

use App\Models\User;
use App\Models\SchoolInfo;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $schoolId = auth()->user()->school_info_id ?? SchoolInfo::first()?->id ?? 1;

        $user = User::updateOrCreate(
            ['email' => $row['email_login']],
            [
                'name' => $row['nama_lengkap'],
                'nip' => $row['nip'] ?? null,
                'school_info_id' => $schoolId,
                'password' => (!empty($row['password'])) ? Hash::make($row['password']) : Hash::make('haflaitsolution'),
            ]
        );

        if ($user->wasRecentlyCreated) {
            $user->assignRole('input_peserta');
            $user->update(['dashboard_permissions' => [
                'registrasi' => true,
                'daftar_peserta' => true,
                'pindah_jalur' => false,
                'cabut_berkas' => false,
                'berkas_siswa' => true,
                'verifikasi' => false,
                'ukur_jarak' => false,
                'rekap_laporan' => false,
                'live_ranking' => false,
                'cetak_berkas' => true,
                'pengaturan_spmb' => false,
            ]]);
        }

        return $user;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required',
            'email_login' => 'required|email',
            'password' => 'nullable|min:8',
        ];
    }
}
