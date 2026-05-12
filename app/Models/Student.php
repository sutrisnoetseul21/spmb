<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable
{
    use HasFactory, SoftDeletes, Notifiable;

    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_mendaftar' => 'date',
        'tanggal_lahir' => 'date',
        'tanggal_terbit_kk' => 'date',
        'koordinat_lintang' => 'decimal:7',
        'koordinat_bujur' => 'decimal:7',
        'tinggi_badan' => 'integer',
        'berat_badan' => 'integer',
        'lingkar_kepala' => 'integer',
        'jarak_sekolah_meter' => 'integer',
        'waktu_tempuh_menit' => 'integer',
        'is_ukur_jarak' => 'boolean',
        'is_ukur_jarak_used' => 'boolean',
        'jumlah_saudara_kandung' => 'integer',
        'anak_ke' => 'integer',
        'punya_kip' => 'boolean',
        'penerima_kip' => 'boolean',
    ];

    // Boot method removed to allow manual input of no_pendaftaran

    public function admissionPath(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AdmissionPath::class);
    }

    public function distanceMeasurement(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(DistanceMeasurement::class);
    }

    public function createdBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deletedBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    public function parent(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentParent::class);
    }

    public function grade(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(StudentGrade::class);
    }

    public function documents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function achievements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentAchievement::class);
    }

    public function welfares(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StudentWelfare::class);
    }

    public function academicYear(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function schoolInfo(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SchoolInfo::class);
    }

    public function schoolOfOrigin(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(SchoolOfOrigin::class);
    }

    public function statusChangeHistories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StatusChangeHistory::class);
    }
}
