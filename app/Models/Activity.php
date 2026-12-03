<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $table = 'activities';

    protected $fillable = [
        'name',
        'met_value',
    ];

    protected $casts = [
        'met_value' => 'float',
    ];
}
