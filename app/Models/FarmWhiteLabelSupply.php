<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmWhiteLabelSupply extends Model
{
    protected $table = 'b0536_supply';

    protected $fillable = ['supplier_name', 'sku_code', 'preferred', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
