<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ParticipantsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Student::with(['admissionPath', 'parent', 'schoolOfOrigin'])->get();
    }

    public function headings(): array
    {
        return [
            'No. Pendaftaran',
            'Nama Lengkap',
            'NISN',
            'NIK',
            'Jenis Kelamin',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jalur Pendaftaran',
            'Sekolah Asal',
            'Nama Ayah',
            'Nama Ibu',
            'HP Orang Tua',
            'Alamat',
            'Status Pendaftaran',
        ];
    }

    public function map($student): array
    {
        return [
            $student->no_pendaftaran,
            $student->nama_lengkap,
            $student->nisn,
            $student->nik,
            $student->jenis_kelamin,
            $student->tempat_lahir,
            $student->tanggal_lahir ? $student->tanggal_lahir->format('d/m/Y') : '',
            $student->admissionPath?->name,
            $student->schoolOfOrigin?->nama_sekolah,
            $student->parent?->nama_ayah,
            $student->parent?->nama_ibu,
            $student->parent?->nomor_hp,
            $student->alamat,
            $student->status_pendaftaran,
        ];
    }
}
