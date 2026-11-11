<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MonitoringNote extends Model
{
    protected $fillable = ['user_id', 'note_date', 'position', 'note', 'signature', 'rph', 'bkph'];

    protected $casts = ['note_date' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
