<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    protected $fillable = [
        'admin_id',
        'title',
        'delay_seconds',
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

    // Mapping status DB (English) -> label UI (Bahasa Indonesia)
    const STATUS_LABELS = [
        'draft'     => 'Draft',
        'scheduled' => 'Draft',
        'sending'   => 'Running',
        'sent'      => 'Selesai',
        'failed'    => 'Gagal',
        'stopped'   => 'Berhenti',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function messages()
    {
        return $this->hasMany(BroadcastMessage::class);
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

    /**
     * Return a summarized array representation used by controllers / API.
     * Keeps keys compatible with the frontend summary consumer.
     */
    public function toSummaryArray(): array
    {
        $total = $this->broadcastMessages()->count();
        $success = $this->broadcastMessages()->where('status', 'sent')->count();
        $failed = $this->broadcastMessages()->where('status', 'failed')->count();
        $pending = $this->broadcastMessages()->where('status', 'pending')->count();

        $statusMap = [
            'draft'   => 'Draft',
            'sending' => 'Running',
            'sent'    => 'Selesai',
            'stopped' => 'Berhenti',
            'failed'  => 'Gagal',
        ];

        return [
            'id'      => $this->id,
            'name'    => $this->title,
            'message' => $this->message,
            'delay'   => (int) ($this->delay_seconds ?? 30),
            'total'   => $total,
            'success' => $success,
            'failed'  => $failed,
            'pending' => $pending,
            'status'  => $statusMap[$this->status] ?? ucfirst($this->status ?? 'draft'),
        ];
    }
}