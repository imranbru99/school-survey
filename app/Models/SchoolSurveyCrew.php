<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveyCrew extends Model
{
    protected $table = 'b0380_crew';

    protected $fillable = ['station_name', 'skill_name', 'emergency_name', 'hourly_rate', 'hours_week', 'active_crew'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'active_crew' => 'boolean'];
}
