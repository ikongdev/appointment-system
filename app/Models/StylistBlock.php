<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StylistBlock extends Model
{
    protected $fillable = [
        'stylist_id',
        'start_at',
        'end_at',
        'reason',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];
}