<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DistanceRange extends Model
{
    protected $fillable = ['name', 'min_distance', 'max_distance'];
}
