<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveySupply extends Model
{
    protected $table = 'b0667_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'contact_name', 'quality_ok', 'warehouse_name'];

    protected $casts = ['last_cost' => 'decimal:2', 'quality_ok' => 'boolean'];
}
