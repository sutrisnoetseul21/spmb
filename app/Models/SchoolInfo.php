<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolInfo extends Model
{
    protected $fillable = [
        'nama_sekolah', 'slug', 'domain', 'npsn', 'nss', 'alamat', 'kelurahan', 'kecamatan',
        'kabupaten_kota', 'provinsi', 'kode_pos', 'telepon', 'email',
        'website', 'kepala_sekolah', 'nip_ks', 'nama_ketua_panitia', 'nip_ketua_panitia',
        'akreditasi', 'daya_tampung', 'logo', 'logo_kanan',
    ];

    public function academicYears(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(AcademicYear::class, 'academic_year_school_info');
    }

    public function admissionPaths(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(AdmissionPath::class);
    }
}
