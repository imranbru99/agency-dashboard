<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgencyDashboardDiary extends Model
{
    protected $table = 'b0658_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'attachment_ref', 'diary_note', 'happened_on'];

    protected $casts = ['happened_on' => 'date'];
}
