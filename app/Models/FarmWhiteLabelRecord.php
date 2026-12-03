<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelRecord extends Model
{
    protected $table = 'b0536_record';

    protected $fillable = ['field_code', 'crop_name', 'field_note', 'reference_code', 'window_start', 'external_ref'];

    protected $casts = ['window_start' => 'datetime'];
}
