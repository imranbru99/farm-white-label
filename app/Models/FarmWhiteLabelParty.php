<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelParty extends Model
{
    protected $table = 'b0536_party';

    protected $fillable = ['account_name', 'contact_name', 'account_note', 'owner_name', 'money_amount', 'tax_amount'];

    protected $casts = ['money_amount' => 'decimal:2', 'tax_amount' => 'decimal:2'];
}
