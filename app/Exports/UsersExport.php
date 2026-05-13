<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UsersExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return User::role('input_peserta')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Lengkap',
            'NIP',
            'Email Login',
            'Password',
        ];
    }

    public function map($user): array
    {
        return [
            $user->name,
            $user->nip,
            $user->email,
            '', // Leave password empty for security, but column exists as template
        ];
    }
}
