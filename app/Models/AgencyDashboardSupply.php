<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardSupply extends Model
{
    protected $table = 'b0658_supply';

    protected $fillable = ['item_name', 'sku_code', 'min_order', 'contract_until', 'quality_ok', 'tax_number'];

    protected $casts = ['contract_until' => 'date', 'quality_ok' => 'boolean'];
}
