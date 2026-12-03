<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencySurveyCrew extends Model
{
    protected $table = 'b0667_crew';

    protected $fillable = ['role_title', 'shift_name', 'review_on', 'overtime_ok', 'crew_note', 'language_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
