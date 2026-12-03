<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardParty extends Model
{
    protected $table = 'b0658_party';

    protected $fillable = ['account_name', 'contact_name', 'owner_name', 'due_on', 'window_end', 'source_name'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
