<?php

namespace Modules\Department\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'manager_id',
        'email',
        'phone',
        'location',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function tickets()
    {
        return $this->hasMany('Modules\Ticket\Models\Ticket');
    }

    public function activeTickets()
    {
        return $this->hasMany('Modules\Ticket\Models\Ticket')->whereIn('status', ['open', 'assigned', 'in-progress']);
    }

    public function resolvedTickets()
    {
        return $this->hasMany('Modules\Ticket\Models\Ticket')->where('status', 'resolved');
    }

    public function categories()
    {
        return $this->hasMany('Modules\Ticket\Models\TicketCategory');
    }

    public function slaRules()
    {
        return $this->hasMany('Modules\SLA\Models\SLARule');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getActiveUsersCountAttribute()
    {
        return $this->users()->where('is_active', true)->count();
    }

    public function getOpenTicketsCountAttribute()
    {
        return $this->tickets()->whereIn('status', ['open', 'assigned', 'in_progress'])->count();
    }
}
