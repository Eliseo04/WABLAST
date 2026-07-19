<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaSession extends Model
{
    protected $table = 'wa_sessions';

    protected $fillable = [
        'connection_status',
        'phone_number',
        'business_name',
        'device_name',
        'last_connected_at',
    ];

    protected $casts = [
        'last_connected_at' => 'datetime',
    ];
}