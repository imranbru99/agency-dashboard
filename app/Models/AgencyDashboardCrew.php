<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardCrew extends Model
{
    protected $table = 'b0658_crew';

    protected $fillable = ['role_title', 'shift_name', 'hours_week', 'station_name', 'crew_note', 'emergency_name'];

    protected $casts = [];
}
