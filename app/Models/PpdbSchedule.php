<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PpdbSchedule extends Model
{
    protected $fillable = [
        'school_info_id',
        'academic_year_id',
        'tgl_pendaftaran_mulai', 'tgl_pendaftaran_selesai',
        'tgl_analisis_mulai', 'tgl_analisis_selesai',
        'tgl_pengumuman',
        'tgl_daftar_ulang_mulai', 'tgl_daftar_ulang_selesai',
        'tgl_awal_tahun',
        'is_aktif',
        'keterangan'
    ];

    protected $casts = [
        'tgl_pendaftaran_mulai' => 'date',
        'tgl_pendaftaran_selesai' => 'date',
        'tgl_analisis_mulai' => 'date',
        'tgl_analisis_selesai' => 'date',
        'tgl_pengumuman' => 'date',
        'tgl_daftar_ulang_mulai' => 'date',
        'tgl_daftar_ulang_selesai' => 'date',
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
