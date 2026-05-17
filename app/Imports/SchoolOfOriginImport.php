<?php

namespace App\Imports;

use App\Models\SchoolOfOrigin;
use App\Models\SchoolInfo;
use App\Models\AcademicYear;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Auth;

class SchoolOfOriginImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        $schoolId = Auth::user()->school_info_id ?? SchoolInfo::first()?->id;
        $activeYear = AcademicYear::where('is_aktif', true)->first();

        // Use updateOrCreate to prevent duplicates based on name and school_info_id
        return SchoolOfOrigin::updateOrCreate(
            [
                'nama' => $row['nama_sekolah'],
                'school_info_id' => $schoolId,
            ],
            [
                'npsn' => $row['npsn'] ?? null,
                'alamat' => $row['alamat'] ?? null,
                'kecamatan' => $row['kecamatan'] ?? null,
                'kabupaten_kota' => $row['kabupatenkota'] ?? $row['kabupaten_kota'] ?? null,
                'academic_year_id' => $activeYear?->id
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nama_sekolah' => 'required',
            'npsn' => 'nullable',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama_sekolah.required' => 'Kolom Nama Sekolah wajib diisi.',
        ];
    }
}
