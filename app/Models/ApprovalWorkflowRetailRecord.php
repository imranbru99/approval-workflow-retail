<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalWorkflowRetailRecord extends Model
{
    protected $table = 'b0075_record';

    protected $fillable = ['counter_name', 'sku_code', 'aisle_code', 'reference_code', 'quantity_count', 'balance_due'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
