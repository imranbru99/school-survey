<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveyParty extends Model
{
    protected $table = 'b0380_party';

    protected $fillable = ['learner_name', 'guardian_name', 'attendance_pct', 'active_student', 'reference_code', 'due_on'];

    protected $casts = ['active_student' => 'boolean', 'due_on' => 'date'];
}
