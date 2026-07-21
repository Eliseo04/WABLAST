<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $table = 'admin';

    protected $fillable = [
        'username',
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'last_login',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'last_login' => 'datetime',
    ];

    public function broadcasts()
    {
        return $this->hasMany(Broadcast::class, 'admin_id');
    }

    /**
     * Satu admin hanya punya satu WhatsApp session (single device per user).
     */
    public function waSession()
    {
        return $this->hasOne(WaSession::class, 'admin_id');
    }
}