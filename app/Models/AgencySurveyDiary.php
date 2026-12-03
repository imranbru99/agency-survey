<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveyDiary extends Model
{
    protected $table = 'b0667_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'witness_name', 'attachment_ref', 'cost_impact', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
