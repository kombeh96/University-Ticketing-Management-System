<?php

namespace Modules\Calendar\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Auth\Models\User;

class Calendar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'color',
        'is_public',
        'created_by',
        'department_id',
        'calendar_type',
        'sync_url',
        'sync_enabled',
        'last_sync_at'
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'sync_enabled' => 'boolean',
        'last_sync_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function department()
    {
        return $this->belongsTo('Modules\Department\Models\Department');
    }

    public function events()
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_public', false);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    public function getEventCountAttribute()
    {
        return $this->events()->count();
    }

    public function getUpcomingEventsCountAttribute()
    {
        return $this->events()->where('start_date', '>=', now())->count();
    }
}
