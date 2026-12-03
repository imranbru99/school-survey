<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveyDiary extends Model
{
    protected $table = 'b0380_diary';

    protected $fillable = ['location_name', 'follow_up_on', 'closed_flag', 'entry_body', 'attachment_ref', 'cost_impact'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
