<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    protected $fillable = [
        'admin_id',
        'title',
        'message',
        'delay_seconds',
        'status',
        'scheduled_at',
        'sent_at',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at'      => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function broadcastMessages()
    {
        return $this->hasMany(BroadcastMessage::class, 'broadcast_id');
    }

    public function contacts()
    {
        return $this->belongsToMany(Contact::class, 'broadcast_messages', 'broadcast_id', 'contact_id')
                     ->withPivot('status', 'sent_at', 'error_message')
                     ->withTimestamps();
    }
}