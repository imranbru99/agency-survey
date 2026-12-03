<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveyParty extends Model
{
    protected $table = 'b0667_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'channel_name', 'quantity_count', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
