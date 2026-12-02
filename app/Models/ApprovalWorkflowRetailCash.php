<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowRetailCash extends Model
{
    protected $table = 'b0075_cash';

    protected $fillable = ['money_title', 'issued_on', 'paid_amount', 'method_name', 'chase_on', 'currency_code'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date'];
}
