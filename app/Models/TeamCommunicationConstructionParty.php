<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationConstructionParty extends Model
{
    protected $table = 'b0263_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'credit_ok', 'reference_code', 'window_end'];

    protected $casts = ['open_balance' => 'decimal:2', 'credit_ok' => 'boolean', 'window_end' => 'datetime'];
}
