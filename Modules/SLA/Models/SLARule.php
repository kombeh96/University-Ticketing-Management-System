<?php

namespace Modules\SLA\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Department\Models\Department;
use Modules\Ticket\Models\TicketCategory;

class SLARule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department_id',
        'category_id',
        'priority',
        'response_time_minutes',
        'resolution_time_minutes',
        'escalation_level',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function tickets()
    {
        return $this->hasMany('Modules\Ticket\Models\Ticket');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByDepartment($query, int $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByPriority($query, string $priority)
    {
        return $query->where('priority', $priority);
    }

    public function getResponseTimeFormattedAttribute()
    {
        $hours = floor($this->response_time_minutes / 60);
        $minutes = $this->response_time_minutes % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        
        return "{$minutes}m";
    }

    public function getResolutionTimeFormattedAttribute()
    {
        $hours = floor($this->resolution_time_minutes / 60);
        $minutes = $this->resolution_time_minutes % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        
        return "{$minutes}m";
    }

    public function getEscalationLevelDisplayAttribute()
    {
        return [
            'level_1' => 'Level 1',
            'level_2' => 'Level 2',
            'level_3' => 'Level 3',
        ][$this->escalation_level] ?? 'Level 1';
    }

    public function isBreachedByResponse($responseTime): bool
    {
        return $responseTime > $this->response_time_minutes;
    }

    public function isBreachedByResolution($resolutionTime): bool
    {
        return $resolutionTime > $this->resolution_time_minutes;
    }
}
