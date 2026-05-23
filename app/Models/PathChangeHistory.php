<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PathChangeHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'old_path_id',
        'old_no_pendaftaran',
        'new_path_id',
        'new_no_pendaftaran',
        'changed_by_user_id',
        'alasan',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function oldPath()
    {
        return $this->belongsTo(AdmissionPath::class, 'old_path_id');
    }

    public function newPath()
    {
        return $this->belongsTo(AdmissionPath::class, 'new_path_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'changed_by_user_id');
    }
}
