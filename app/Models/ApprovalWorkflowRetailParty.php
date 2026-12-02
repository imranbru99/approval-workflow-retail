<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowRetailParty extends Model
{
    protected $table = 'b0075_party';

    protected $fillable = ['shopper_name', 'loyalty_code', 'visit_count', 'last_visit_on', 'external_ref', 'sequence_no'];

    protected $casts = ['last_visit_on' => 'date'];
}
