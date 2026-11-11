<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubberMovement extends Model
{
    protected $fillable = ['user_id', 'movement_date', 'direction', 'description', 'volume_kg', 'rph', 'bkph'];

    protected $casts = ['movement_date' => 'date', 'volume_kg' => 'decimal:2'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
