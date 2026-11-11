<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuareSchedule extends Model
{
    protected $fillable = ['plot_id', 'user_id', 'scheduled_at', 'cycle', 'status'];

    protected $casts = ['scheduled_at' => 'date'];

    public function plot()
    {
        return $this->belongsTo(TappingPlot::class, 'plot_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
