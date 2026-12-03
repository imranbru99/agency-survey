<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveyRecord extends Model
{
    protected $table = 'b0667_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'matter_note', 'tax_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
