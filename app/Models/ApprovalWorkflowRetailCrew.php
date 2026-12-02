<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowRetailCrew extends Model
{
    protected $table = 'b0075_crew';

    protected $fillable = ['crew_name', 'shift_name', 'station_name', 'skill_name', 'overtime_ok', 'badge_code'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
