<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamCommunicationConstructionCash extends Model
{
    protected $table = 'b0263_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'money_state', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
