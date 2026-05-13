<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Student;

class StudentAchievement extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'tahun' => 'integer',
        'skor' => 'decimal:2',
    ];

    public function student(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
