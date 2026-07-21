<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    // Disesuaikan dengan kolom asli tabel `contacts`: hanya name & phone_number
    protected $fillable = [
        'name',
        'phone_number',
    ];

    public function broadcastMessages()
    {
        return $this->hasMany(BroadcastMessage::class, 'contact_id');
    }

    public function broadcasts()
    {
        return $this->belongsToMany(Broadcast::class, 'broadcast_messages', 'contact_id', 'broadcast_id')
                     ->withPivot('status', 'sent_at', 'error_message')
                     ->withTimestamps();
    }
}