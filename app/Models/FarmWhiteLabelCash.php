<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelCash extends Model
{
    protected $table = 'b0536_cash';

    protected $fillable = ['money_title', 'issued_on', 'net_amount', 'money_state', 'late_fee', 'money_note'];

    protected $casts = ['issued_on' => 'date', 'net_amount' => 'decimal:2', 'late_fee' => 'decimal:2'];
}
