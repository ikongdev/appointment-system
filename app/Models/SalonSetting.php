<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonSetting extends Model
{
    protected $fillable = [
        'open_days',
        'open_time',
        'close_time',
        'slot_interval_minutes',
        'cancel_cutoff_minutes',
    ];

    protected $casts = [
        'open_days' => 'array',
    ];
}