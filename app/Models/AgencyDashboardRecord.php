<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardRecord extends Model
{
    protected $table = 'b0658_record';

    protected $fillable = ['matter_code', 'opened_on', 'hours_logged', 'billable', 'tax_amount', 'balance_due'];

    protected $casts = ['opened_on' => 'date', 'hours_logged' => 'decimal:2', 'billable' => 'boolean', 'tax_amount' => 'decimal:2', 'balance_due' => 'decimal:2'];
}
