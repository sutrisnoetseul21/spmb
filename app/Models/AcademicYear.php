<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    protected $fillable = ['nama', 'tahun_mulai', 'tahun_selesai', 'is_aktif'];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($academicYear) {
            if ($academicYear->is_aktif) {
                // Deactivate other academic years
                static::where('id', '!=', $academicYear->id)
                    ->update(['is_aktif' => false]);
            }
        });
    }

    public function schoolInfos(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(SchoolInfo::class, 'academic_year_school_info');
    }
}
