<?php

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Auth\Models\User;
use Modules\Department\Models\Department;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'title',
        'description',
        'user_id',
        'department_id',
        'category_id',
        'assigned_to',
        'status',
        'priority',
        'resolved_at',
        'due_date',
        'resolution_notes',
        'sla_response_deadline',
        'sla_resolution_deadline',
        'first_response_at',
        'sla_status',
        'auto_assigned_at',
        'routing_method',
        'routing_confidence',
        'routing_data',
        'processing_time',
        'priority_boost',
        'sla_escalation_level',
        'sla_notes',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
        'due_date' => 'datetime',
        'sla_response_deadline' => 'datetime',
        'sla_resolution_deadline' => 'datetime',
        'auto_assigned_at' => 'datetime',
        'routing_data' => 'array',
        'priority_boost' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::creating(function ($ticket) {
            if (empty($ticket->ticket_number)) {
                $ticket->ticket_number = self::generateDepartmentTicketNumber($ticket->department_id);
            }
            
            // Set SLA deadlines
            $ticket->setSlaDeadlines();
        });

        static::updating(function ($ticket) {
            // Update resolved_at when status changes to resolved
            if ($ticket->isDirty('status') && $ticket->status === 'resolved' && !$ticket->resolved_at) {
                $ticket->resolved_at = now();
            }
            
            // Log status change to audit trail
            if ($ticket->isDirty('status')) {
                $oldStatus = $ticket->getOriginal('status');
                $newStatus = $ticket->status;
                
                if ($oldStatus !== $newStatus) {
                    try {
                        $auditService = app(\Modules\Audit\Services\AuditService::class);
                        $auditService->log(
                            'ticket_status_changed',
                            "Ticket Status Changed: {$ticket->ticket_number} from {$oldStatus} to {$newStatus}",
                            $ticket
                        );
                    } catch (\Exception $e) {
                        \Log::error('Failed to log status change: ' . $e->getMessage());
                    }
                }
            }
            
            // Log assignment change to audit trail
            if ($ticket->isDirty('assigned_to')) {
                $oldAssigned = $ticket->getOriginal('assigned_to');
                $newAssigned = $ticket->assigned_to;
                
                if ($oldAssigned !== $newAssigned) {
                    try {
                        $auditService = app(\Modules\Audit\Services\AuditService::class);
                        $assignedUser = $newAssigned ? \Modules\Auth\Models\User::find($newAssigned) : null;
                        $auditService->log(
                            'ticket_assigned',
                            "Ticket Assigned: {$ticket->ticket_number} assigned to " . ($assignedUser ? $assignedUser->name : 'Unassigned'),
                            $ticket
                        );
                    } catch (\Exception $e) {
                        \Log::error('Failed to log assignment: ' . $e->getMessage());
                    }
                }
            }
            
            // Update SLA status
            $ticket->updateSlaStatus();
        });
    }

    public static function generateDepartmentTicketNumber($departmentId)
    {
        $department = \Modules\Department\Models\Department::find($departmentId);
        if (!$department) {
            throw new \Exception('Department not found');
        }

        $year = date('Y');
        $sequence = \App\Models\DepartmentTicketSequence::getNextSequence($departmentId, $year);
        
        return 'UTG-' . $department->code . '-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public static function parseTicketNumber($ticketNumber)
    {
        $pattern = '/^UTG-([A-Z]+)-(\d{4})-(\d{4})$/';
        
        if (preg_match($pattern, $ticketNumber, $matches)) {
            return [
                'prefix' => 'UTG',
                'department_code' => $matches[1],
                'year' => $matches[2],
                'sequence' => (int)$matches[3],
                'full_match' => $matches[0],
            ];
        }
        
        return null;
    }

    public function getTicketNumberInfoAttribute()
    {
        return self::parseTicketNumber($this->ticket_number);
    }

    public function getFormattedTicketNumberAttribute()
    {
        $info = $this->ticket_number_info;
        if ($info) {
            return [
                'number' => $this->ticket_number,
                'department_code' => $info['department_code'],
                'year' => $info['year'],
                'sequence' => $info['sequence'],
                'readable' => "UTG-{$info['department_code']}-{$info['year']}-{$info['sequence']}",
            ];
        }
        
        return ['number' => $this->ticket_number, 'readable' => $this->ticket_number];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function category()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function replies()
    {
        return $this->hasMany(TicketReply::class)->orderBy('created_at', 'asc');
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public function activityLogs()
    {
        return $this->morphMany('Modules\ActivityLog\Models\ActivityLog', 'subject');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['open', 'assigned', 'in_progress']);
    }

    public function scopeClosed($query)
    {
        return $query->whereIn('status', ['resolved', 'closed']);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeInDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->whereNotIn('status', ['resolved', 'closed']);
    }

    public function getStatusColorAttribute()
    {
        return [
            'open' => 'bg-yellow-100 text-yellow-800',
            'assigned' => 'bg-blue-100 text-blue-800',
            'in_progress' => 'bg-indigo-100 text-indigo-800',
            'pending' => 'bg-orange-100 text-orange-800',
            'resolved' => 'bg-green-100 text-green-800',
            'closed' => 'bg-gray-100 text-gray-800',
        ][$this->status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getPriorityColorAttribute()
    {
        return [
            'low' => 'bg-gray-100 text-gray-800',
            'medium' => 'bg-blue-100 text-blue-800',
            'high' => 'bg-orange-100 text-orange-800',
            'urgent' => 'bg-red-100 text-red-800',
        ][$this->priority] ?? 'bg-gray-100 text-gray-800';
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date && $this->due_date->isPast() && !in_array($this->status, ['resolved', 'closed']);
    }

    public function getResponseTimeAttribute()
    {
        if (!$this->replies->count()) {
            return null;
        }

        $firstReply = $this->replies()->where('user_id', '!=', $this->user_id)->first();
        if (!$firstReply) {
            return null;
        }

        return $this->created_at->diffInHours($firstReply->created_at);
    }

    // SLA Methods
    public function setSlaDeadlines()
    {
        $sla = ServiceLevelAgreement::getByPriority($this->priority);
        
        if ($sla) {
            $this->sla_response_deadline = $sla->getResponseDeadline($this->created_at ?? now());
            $this->sla_resolution_deadline = $sla->getResolutionDeadline($this->created_at ?? now());
            $this->sla_status = $sla->getSlaStatus($this->created_at ?? now());
        }
    }

    public function updateSlaStatus()
    {
        $sla = ServiceLevelAgreement::getByPriority($this->priority);
        
        if ($sla) {
            $this->sla_status = $sla->getSlaStatus($this->created_at);
            
            // Check for escalation
            if ($this->sla_status === 'breached') {
                $this->escalateSla();
            }
        }
    }

    public function escalateSla()
    {
        $this->sla_escalation_level++;
        
        // Create escalation notification
        // This would integrate with the notification system
        // For now, just add a note
        $this->sla_notes = "SLA breached at level {$this->sla_escalation_level}. Escalation required.";
    }

    public function getSlaInfo()
    {
        $sla = ServiceLevelAgreement::getByPriority($this->priority);
        
        if (!$sla) {
            return null;
        }

        $now = now();
        $responseRemaining = $sla->getTimeRemainingForResponse($this->created_at, $now);
        $resolutionRemaining = $sla->getTimeRemainingForResolution($this->created_at, $now);

        return [
            'sla' => $sla,
            'response_deadline' => $this->sla_response_deadline,
            'resolution_deadline' => $this->sla_resolution_deadline,
            'response_remaining_hours' => $responseRemaining,
            'resolution_remaining_hours' => $resolutionRemaining,
            'status' => $this->sla_status,
            'escalation_level' => $this->sla_escalation_level,
            'is_response_breached' => $sla->isResponseBreached($this->created_at, $now),
            'is_resolution_breached' => $sla->isResolutionBreached($this->created_at, $now),
        ];
    }

    public function getSlaStatusColor()
    {
        return [
            'on_track' => 'bg-green-100 text-green-800',
            'at_risk' => 'bg-yellow-100 text-yellow-800',
            'breached' => 'bg-red-100 text-red-800',
        ][$this->sla_status] ?? 'bg-gray-100 text-gray-800';
    }

    public function getSlaStatusIcon()
    {
        return [
            'on_track' => 'fa-check-circle',
            'at_risk' => 'fa-exclamation-triangle',
            'breached' => 'fa-times-circle',
        ][$this->sla_status] ?? 'fa-question-circle';
    }

    public function getResolutionTimeAttribute()
    {
        if (!$this->resolved_at) {
            return null;
        }

        return $this->created_at->diffInHours($this->resolved_at);
    }
}
