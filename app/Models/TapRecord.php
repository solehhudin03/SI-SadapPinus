<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TapRecord extends Model
{
    protected $fillable = ['plot_id', 'user_id', 'tapped_at', 'period', 'volume_kg', 'notes'];

    protected $casts = ['tapped_at' => 'date', 'volume_kg' => 'decimal:2'];

    public function plot()
    {
        return $this->belongsTo(TappingPlot::class, 'plot_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
