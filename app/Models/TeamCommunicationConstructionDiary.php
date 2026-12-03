<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationConstructionDiary extends Model
{
    protected $table = 'b0263_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'cost_impact', 'next_step', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_at' => 'datetime'];
}
