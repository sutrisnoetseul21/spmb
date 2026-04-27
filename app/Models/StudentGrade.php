<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentGrade extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'rata_rata_rapor' => 'decimal:2',
        'nilai_tka_mtk' => 'decimal:2',
        'nilai_tka_bindo' => 'decimal:2',
        'skor_prestasi' => 'decimal:2',
        'skor_akhir' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            $model->skor_akhir = (float)($model->rata_rata_rapor ?? 0) +
                                 (float)($model->nilai_tka_mtk ?? 0) +
                                 (float)($model->nilai_tka_bindo ?? 0) +
                                 (float)($model->skor_prestasi ?? 0);
        });
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
