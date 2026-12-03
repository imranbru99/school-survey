<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSurveyCash extends Model
{
    protected $table = 'b0380_cash';

    protected $fillable = ['reference_code', 'receipt_sent', 'late_fee', 'due_on', 'tax_amount', 'method_name'];

    protected $casts = ['receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'due_on' => 'date', 'tax_amount' => 'decimal:2'];
}
