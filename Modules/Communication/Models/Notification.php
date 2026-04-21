<?php

namespace Modules\Communication\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'data',
        'is_read',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('M j, Y H:i');
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getTypeColorAttribute()
    {
        return [
            'ticket_created' => 'bg-blue-100 text-blue-800',
            'ticket_assigned' => 'bg-green-100 text-green-800',
            'ticket_status_changed' => 'bg-yellow-100 text-yellow-800',
            'ticket_reply' => 'bg-purple-100 text-purple-800',
            'ticket_resolved' => 'bg-green-100 text-green-800',
            'ticket_overdue' => 'bg-red-100 text-red-800',
            'sla_breach' => 'bg-red-100 text-red-800',
        ][$this->type] ?? 'bg-gray-100 text-gray-800';
    }

    public function getTypeIconAttribute()
    {
        return [
            'ticket_created' => 'M9 12h6m-6 0v-6h6v6h-6zm2-2H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V8a2 2 0 00-2-2h-2zm-2 8H5a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2v-6a2 2 0 00-2-2h-2z',
            'ticket_assigned' => 'M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-2zm-2 8H5a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2v-6a2 2 0 00-2-2h-2z',
            'ticket_status_changed' => 'M12 8v4l3 3m6-3a2 2 0 00-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2v-1',
            'ticket_reply' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.003 9.003 0 00-8.294-8.974C5.03 4.418 1 8.418 1 13s4.03 8.582 9 8.974c.07.023.14.045.211.067.07.022.14.045.211.067.07-.022.14-.045.211-.067.07.022.14.045.211.067.07-.022.14-.045.211-.067z',
            'ticket_resolved' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'ticket_overdue' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'sla_breach' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.432-3.013L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3.013 1.432 3.013h13.856z',
        ][$this->type] ?? 'M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-2z';
    }
}
