<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolOfOrigin extends Model
{
    protected $fillable = ['nama', 'npsn', 'alamat', 'kecamatan', 'kabupaten_kota', 'school_info_id', 'academic_year_id'];

    public function schoolInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SchoolInfo::class);
    }

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
