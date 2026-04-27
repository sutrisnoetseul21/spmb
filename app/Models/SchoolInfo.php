<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolInfo extends Model
{
    protected $fillable = [
        'nama_sekolah', 'npsn', 'nss', 'alamat', 'kelurahan', 'kecamatan',
        'kabupaten_kota', 'provinsi', 'kode_pos', 'telepon', 'email',
        'website', 'kepala_sekolah', 'akreditasi', 'logo',
    ];

    public function academicYears(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(AcademicYear::class, 'academic_year_school_info');
    }
}
