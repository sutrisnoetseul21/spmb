<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScoreRange extends Model
{
    protected $fillable = ['name', 'min_score', 'max_score', 'academic_year_id', 'school_info_id'];
}
