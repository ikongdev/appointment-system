<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'customer_id',
        'stylist_id',
        'service_id',
        'start_at',
        'end_at',
        'status',
        'notes',
        'approved_by',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
    ];

    public function service()
    {
        return $this->belongsTo(\App\Models\Service::class);
    }

    public function customer()
    {
        return $this->belongsTo(\App\Models\User::class, 'customer_id');
    }

    public function stylist()
    {
        return $this->belongsTo(\App\Models\User::class, 'stylist_id');
    }

}