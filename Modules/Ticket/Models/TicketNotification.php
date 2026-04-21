<?php

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

class TicketNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ticket_id',
        'type',
        'title',
        'message',
        'is_read',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function getIconAttribute()
    {
        return [
            'reply' => 'fa-reply',
            'status_change' => 'fa-exchange-alt',
            'assignment' => 'fa-user-plus',
            'mention' => 'fa-at',
            'new_ticket' => 'fa-ticket',
        ][$this->type] ?? 'fa-bell';
    }

    public function getColorAttribute()
    {
        return [
            'reply' => 'blue',
            'status_change' => 'yellow',
            'assignment' => 'green',
            'mention' => 'purple',
            'new_ticket' => 'orange',
        ][$this->type] ?? 'gray';
    }
}
