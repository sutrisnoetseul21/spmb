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
        'nilai_tka' => 'decimal:2',
        'nilai_tka_mtk' => 'decimal:2',
        'nilai_tka_bindo' => 'decimal:2',
        'skor_prestasi' => 'decimal:2',
        'skor_akhir' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::saving(function ($model) {
            // Auto-calculate nilai_tka = (MTK + Bindo) / 2
            $mtk = (float)($model->nilai_tka_mtk ?? 0);
            $bindo = (float)($model->nilai_tka_bindo ?? 0);
            $model->nilai_tka = ($mtk + $bindo) / 2;

            $bobotRapot = (float)(\App\Models\AppSetting::where('key', 'bobot_rapot')->first()?->value ?? 25);
            $bobotTka = (float)(\App\Models\AppSetting::where('key', 'bobot_tka')->first()?->value ?? 75);

            $nilaiRapot = (float)($model->rata_rata_rapor ?? 0) * ($bobotRapot / 100);
            $nilaiTka = (float)($model->nilai_tka) * ($bobotTka / 100);
            $nilaiPrestasi = (float)($model->skor_prestasi ?? 0);

            $model->skor_akhir = $nilaiRapot + $nilaiTka + $nilaiPrestasi;
        });
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
