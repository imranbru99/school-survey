<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveyRecord extends Model
{
    protected $table = 'b0380_record';

    protected $fillable = ['student_code', 'course_name', 'session_on', 'class_note', 'handler_name', 'balance_due'];

    protected $casts = ['session_on' => 'date', 'balance_due' => 'decimal:2'];
}
