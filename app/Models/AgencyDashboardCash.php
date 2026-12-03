<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardCash extends Model
{
    protected $table = 'b0658_cash';

    protected $fillable = ['payer_name', 'issued_on', 'tax_amount', 'paid_amount', 'approved_flag', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
