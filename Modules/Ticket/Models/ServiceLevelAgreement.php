<?php

namespace Modules\Ticket\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceLevelAgreement extends Model
{
    protected $fillable = [
        'name',
        'priority',
        'response_time_hours',
        'resolution_time_hours',
        'is_active',
        'description',
        'escalation_rules',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'escalation_rules' => 'array',
    ];

    /**
     * Get SLA by priority
     */
    public static function getByPriority($priority)
    {
        return self::where('priority', $priority)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get response deadline for a ticket
     */
    public function getResponseDeadline($createdAt)
    {
        return $createdAt->copy()->addHours($this->response_time_hours);
    }

    /**
     * Get resolution deadline for a ticket
     */
    public function getResolutionDeadline($createdAt)
    {
        return $createdAt->copy()->addHours($this->resolution_time_hours);
    }

    /**
     * Check if response time is breached
     */
    public function isResponseBreached($createdAt, $now = null)
    {
        $now = $now ?: now();
        $deadline = $this->getResponseDeadline($createdAt);
        return $now->greaterThan($deadline);
    }

    /**
     * Check if resolution time is breached
     */
    public function isResolutionBreached($createdAt, $now = null)
    {
        $now = $now ?: now();
        $deadline = $this->getResolutionDeadline($createdAt);
        return $now->greaterThan($deadline);
    }

    /**
     * Get time remaining for response
     */
    public function getTimeRemainingForResponse($createdAt, $now = null)
    {
        $now = $now ?: now();
        $deadline = $this->getResponseDeadline($createdAt);
        return $now->diffInHours($deadline, false);
    }

    /**
     * Get time remaining for resolution
     */
    public function getTimeRemainingForResolution($createdAt, $now = null)
    {
        $now = $now ?: now();
        $deadline = $this->getResolutionDeadline($createdAt);
        return $now->diffInHours($deadline, false);
    }

    /**
     * Get SLA status based on time remaining
     */
    public function getSlaStatus($createdAt, $now = null)
    {
        $now = $now ?: now();
        
        if ($this->isResolutionBreached($createdAt, $now)) {
            return 'breached';
        }

        $resolutionRemaining = $this->getTimeRemainingForResolution($createdAt, $now);
        
        if ($resolutionRemaining <= 0) {
            return 'breached';
        } elseif ($resolutionRemaining <= 2) {
            return 'at_risk';
        } else {
            return 'on_track';
        }
    }
}
