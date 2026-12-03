<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'ACTIVITY',
        'DURATION',
        'CALORIES_BURNED',
        'WEIGHT_LOST',
        'UNITS',
    ];

    protected $casts = [
        'DURATION' => 'integer',
        'CALORIES_BURNED' => 'float',
        'WEIGHT_LOST' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
