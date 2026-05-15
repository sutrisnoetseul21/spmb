<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DistanceMeasurement extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'registration_code',
        'school_info_id',
        'academic_year_id',
        'nama_lengkap',
        'nik',
        'nisn',
        'school_of_origin_id',
        'jarak_meter',
        'bukti_jarak',
        'is_used',
        'source',
        'keterangan',
        'created_by'
    ];

    protected $casts = [
        'is_used' => 'boolean',
        'jarak_meter' => 'integer',
    ];

    public function schoolInfo(): BelongsTo
    {
        return $this->belongsTo(SchoolInfo::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolOfOrigin(): BelongsTo
    {
        return $this->belongsTo(SchoolOfOrigin::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
