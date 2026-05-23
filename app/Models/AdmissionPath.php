<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdmissionPath extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'kuota', 'kuota_persen', 'dasar_seleksi', 'status', 'academic_year_id', 'school_info_id', 'urutan', 'prefix_panitia', 'prefix_mandiri'];

    public function schoolInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SchoolInfo::class);
    }

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    protected $casts = [
        'status' => 'boolean',
        'kuota' => 'integer',
        'urutan' => 'integer',
    ];

    public function students(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Student::class);
    }
}
