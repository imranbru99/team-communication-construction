<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationConstructionCrew extends Model
{
    protected $table = 'b0263_crew';

    protected $fillable = ['role_title', 'hours_week', 'skill_name', 'review_on', 'overtime_ok', 'language_name'];

    protected $casts = ['review_on' => 'date', 'overtime_ok' => 'boolean'];
}
