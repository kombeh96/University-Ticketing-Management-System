<?php

namespace Modules\ActivityLog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public function scopeByUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByAction($query, string $action)
    {
        return $query->where('action', $action);
    }

    public function scopeBySubject($query, string $subjectType, int $subjectId)
    {
        return $query->where('subject_type', $subjectType)
            ->where('subject_id', $subjectId);
    }

    public function scopeInDateRange($query, string $startDate, string $endDate)
    {
        return $query->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);
    }

    public function scopeRecent($query, int $hours = 24)
    {
        return $query->where('created_at', '>=', now()->subHours($hours));
    }

    public function getActionColorAttribute()
    {
        return [
            'created' => 'bg-green-100 text-green-800',
            'updated' => 'bg-blue-100 text-blue-800',
            'deleted' => 'bg-red-100 text-red-800',
            'assigned' => 'bg-purple-100 text-purple-800',
            'status_changed' => 'bg-yellow-100 text-yellow-800',
            'login' => 'bg-indigo-100 text-indigo-800',
            'logout' => 'bg-gray-100 text-gray-800',
        ][$this->action] ?? 'bg-gray-100 text-gray-800';
    }

    public function getActionIconAttribute()
    {
        return [
            'created' => 'M12 4v16m8-8H8a2 2 0 00-2 2v16a2 2 0 002 2h8a2 2 0 002-2V6a2 2 0 00-2-2h-2z',
            'updated' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-4h-2v4a2 2 0 00-2-2zm-2 1a1 1 0 011 1h3a1 1 0 110 2v3a1 1 0 11-1 1h-3a1 1 0 01-1-1v-3z',
            'deleted' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m0 0l3-3m-3 3h6',
            'assigned' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'status_changed' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            'login' => 'M11 16l-4-4m0 0L14 8m4-4v12a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2V6a2 2 0 00-2-2h-2z',
            'logout' => 'M17 16l4-4m0 0l-4 4m4-4H3a2 2 0 00-2 2v12a2 2 0 002 2h14a2 2 0 002-2V6a2 2 0 00-2-2h-2z',
        ][$this->action] ?? 'M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-2z';
    }

    public function getCreatedAtFormattedAttribute()
    {
        return $this->created_at->format('M j, Y H:i:s');
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getSubjectDisplayNameAttribute()
    {
        if (!$this->subject_type || !$this->subject_id) {
            return 'System';
        }

        $classNames = [
            'Modules\\Ticket\\Models\\Ticket' => 'Ticket',
            'Modules\\Department\\Models\\Department' => 'Department',
            'Modules\\Auth\\Models\\User' => 'User',
        ];

        return $classNames[$this->subject_type] ?? 'Unknown';
    }
}
