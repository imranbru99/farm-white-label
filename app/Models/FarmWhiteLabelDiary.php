<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelDiary extends Model
{
    protected $table = 'b0536_diary';

    protected $fillable = ['entry_title', 'owner_name', 'location_name', 'follow_up_on', 'witness_name', 'cost_impact'];

    protected $casts = ['follow_up_on' => 'date', 'cost_impact' => 'decimal:2'];
}
