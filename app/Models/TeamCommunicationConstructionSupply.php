<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationConstructionSupply extends Model
{
    protected $table = 'b0263_supply';

    protected $fillable = ['item_name', 'contact_name', 'contract_until', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = ['contract_until' => 'date'];
}
