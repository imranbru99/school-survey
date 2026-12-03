<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveySupply extends Model
{
    protected $table = 'b0380_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'supply_note', 'pack_qty', 'preferred'];

    protected $casts = ['preferred' => 'boolean'];
}
