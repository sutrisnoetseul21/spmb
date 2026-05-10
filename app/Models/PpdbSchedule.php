<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbSchedule extends Model
{
    protected $fillable = [
        'school_info_id',
        'academic_year_id',
        'tgl_pendaftaran_mulai', 'tgl_pendaftaran_selesai',
        'tgl_pendaftaran_1', 'tgl_pendaftaran_2', 'tgl_pendaftaran_3', 'tgl_pendaftaran_4',
        'tgl_ukur_jarak_1', 'tgl_ukur_jarak_2',
        'tgl_analisis_mulai', 'tgl_analisis_selesai',
        'tgl_pengumuman',
        'tgl_daftar_ulang_mulai', 'tgl_daftar_ulang_selesai',
        'tgl_daftar_ulang_1', 'tgl_daftar_ulang_2',
        'tgl_awal_tahun',
        'is_aktif',
        'keterangan'
    ];

    protected $casts = [
        'tgl_pendaftaran_mulai' => 'date',
        'tgl_pendaftaran_selesai' => 'date',
        'tgl_pendaftaran_1' => 'date',
        'tgl_pendaftaran_2' => 'date',
        'tgl_pendaftaran_3' => 'date',
        'tgl_pendaftaran_4' => 'date',
        'tgl_ukur_jarak_1' => 'date',
        'tgl_ukur_jarak_2' => 'date',
        'tgl_analisis_mulai' => 'date',
        'tgl_analisis_selesai' => 'date',
        'tgl_pengumuman' => 'date',
        'tgl_daftar_ulang_mulai' => 'date',
        'tgl_daftar_ulang_selesai' => 'date',
        'tgl_daftar_ulang_1' => 'date',
        'tgl_daftar_ulang_2' => 'date',
        'tgl_awal_tahun' => 'date',
        'is_aktif' => 'boolean',
    ];

    public function schoolInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SchoolInfo::class);
    }

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
