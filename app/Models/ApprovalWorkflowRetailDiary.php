<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowRetailDiary extends Model
{
    protected $table = 'b0075_diary';

    protected $fillable = ['entry_title', 'owner_name', 'follow_up_on', 'closed_flag', 'cost_impact', 'diary_note'];

    protected $casts = ['follow_up_on' => 'date', 'closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
