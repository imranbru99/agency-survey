<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveyCash extends Model
{
    protected $table = 'b0667_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'chase_on', 'currency_code', 'late_fee'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'late_fee' => 'decimal:2'];
}
