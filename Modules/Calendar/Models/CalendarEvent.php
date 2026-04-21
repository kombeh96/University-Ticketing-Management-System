<?php

namespace Modules\Calendar\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Auth\Models\User;

class CalendarEvent extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'calendar_id',
        'title',
        'description',
        'start_date',
        'end_date',
        'all_day',
        'location',
        'event_type',
        'priority',
        'status',
        'created_by',
        'assigned_to',
        'ticket_id',
        'reminder_minutes',
        'recurrence_rule',
        'is_recurring',
        'external_event_id',
        'sync_status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'all_day' => 'boolean',
        'is_recurring' => 'boolean',
        'reminder_minutes' => 'array',
    ];

    public function calendar()
    {
        return $this->belongsTo(Calendar::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function ticket()
    {
        return $this->belongsTo('Modules\Ticket\Models\Ticket');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now());
    }

    public function scopePast($query)
    {
        return $query->where('start_date', '<', now());
    }

    public function scopeToday($query)
    {
        return $query->whereDate('start_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('start_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('start_date', now()->month)
                    ->whereYear('start_date', now()->year);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('event_type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInMinutes($this->end_date);
    }

    public function getIsOverdueAttribute()
    {
        return $this->end_date < now() && $this->status !== 'completed';
    }

    public function getIsTodayAttribute()
    {
        return $this->start_date->isToday();
    }

    public function getFormattedStartDateAttribute()
    {
        return $this->start_date->format('Y-m-d H:i');
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->end_date->format('Y-m-d H:i');
    }

    public function getEventColorAttribute()
    {
        $colors = [
            'meeting' => 'blue',
            'deadline' => 'red',
            'reminder' => 'yellow',
            'maintenance' => 'purple',
            'training' => 'green',
            'other' => 'gray'
        ];

        return $colors[$this->event_type] ?? 'gray';
    }
}
