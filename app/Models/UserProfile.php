<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'user_id',
        'START_HEIGHT',
        'START_WEIGHT',
        'START_BMI',
        'UNITS',
    ];

    protected $casts = [
        'START_HEIGHT' => 'float',
        'START_WEIGHT' => 'float',
        'START_BMI' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
