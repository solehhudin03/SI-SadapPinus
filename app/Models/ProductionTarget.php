<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionTarget extends Model
{
    protected $fillable = ['year', 'month', 'target_kg', 'target_nps_kg', 'target_ro_kg', 'rph', 'bkph'];
}
