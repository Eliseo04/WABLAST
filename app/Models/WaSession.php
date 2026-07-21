<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaSession extends Model
{
    protected $table = 'wa_sessions';

    protected $fillable = [
        'admin_id',
        'connection_status',
        'phone_number',
        'business_name',
        'device_name',
        'device_token',
        'last_connected_at',
        'last_checked_at',
    ];

    protected $casts = [
        'last_connected_at' => 'datetime',
        'last_checked_at'   => 'datetime',
    ];

    /**
     * Session ini milik satu admin (relasi one-to-one).
     */
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    /**
     * Helper: apakah device sedang terhubung.
     */
    public function isConnected(): bool
    {
        return $this->connection_status === 'connected';
    }
}