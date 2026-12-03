<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelCrew extends Model
{
    protected $table = 'b0536_crew';

    protected $fillable = ['crew_name', 'shift_name', 'hired_on', 'skill_name', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date'];
}
