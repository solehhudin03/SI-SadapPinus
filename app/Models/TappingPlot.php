<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TappingPlot extends Model
{
    protected $fillable = ['plot_code', 'name', 'rph', 'bkph', 'wilayah', 'tree_count', 'area_ha', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function tapRecords()
    {
        return $this->hasMany(TapRecord::class, 'plot_id');
    }
}
