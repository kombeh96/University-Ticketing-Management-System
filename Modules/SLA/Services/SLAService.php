<?php

namespace Modules\SLA\Services;

use Modules\SLA\Models\SLARule;
use Modules\SLA\Repositories\SLARuleRepository;
use Modules\Ticket\Models\Ticket;
use Modules\Communication\Services\CommunicationService;
use Carbon\Carbon;

class SLAService
{
    protected $slaRuleRepository;
    protected $communicationService;

    public function __construct(
        SLARuleRepository $slaRuleRepository,
        CommunicationService $communicationService
    ) {
        $this->slaRuleRepository = $slaRuleRepository;
        $this->communicationService = $communicationService;
    }

    public function createRule(array $data): SLARule
    {
        return $this->slaRuleRepository->create($data);
    }

    public function updateRule(int $id, array $data): SLARule
    {
        return $this->slaRuleRepository->update($id, $data);
    }

    public function deleteRule(int $id): bool
    {
        return $this->slaRuleRepository->delete($id);
    }

    public function getApplicableRule(Ticket $ticket): ?SLARule
    {
        // Try to find specific rule for department, category, and priority
        $rule = $this->slaRuleRepository->findApplicableRule(
            $ticket->department_id,
            $ticket->category_id,
            $ticket->priority
        );

        // If no specific rule found, try department + priority
        if (!$rule) {
            $rule = $this->slaRuleRepository->findDepartmentPriorityRule(
                $ticket->department_id,
                $ticket->priority
            );
        }

        // If still no rule, try priority only (system default)
        if (!$rule) {
            $rule = $this->slaRuleRepository->findPriorityRule($ticket->priority);
        }

        return $rule;
    }

    public function checkResponseSLA(Ticket $ticket): array
    {
        $rule = $this->getApplicableRule($ticket);
        
        if (!$rule) {
            return [
                'within_sla' => true,
                'breached' => false,
                'response_time' => null,
                'sla_time' => null,
                'breach_time' => null,
            ];
        }

        $firstReply = $ticket->replies()
            ->where('user_id', '!=', $ticket->user_id)
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$firstReply) {
            return [
                'within_sla' => null,
                'breached' => false,
                'response_time' => null,
                'sla_time' => $rule->response_time_minutes,
                'breach_time' => null,
            ];
        }

        $responseTime = $ticket->created_at->diffInMinutes($firstReply->created_at);
        $withinSLA = $responseTime <= $rule->response_time_minutes;
        $breached = !$withinSLA;

        return [
            'within_sla' => $withinSLA,
            'breached' => $breached,
            'response_time' => $responseTime,
            'sla_time' => $rule->response_time_minutes,
            'breach_time' => $breached ? $firstReply->created_at : null,
        ];
    }

    public function checkResolutionSLA(Ticket $ticket): array
    {
        $rule = $this->getApplicableRule($ticket);
        
        if (!$rule || !$ticket->resolved_at) {
            return [
                'within_sla' => null,
                'breached' => false,
                'resolution_time' => null,
                'sla_time' => null,
                'breach_time' => null,
            ];
        }

        $resolutionTime = $ticket->created_at->diffInMinutes($ticket->resolved_at);
        $withinSLA = $resolutionTime <= $rule->resolution_time_minutes;
        $breached = !$withinSLA;

        return [
            'within_sla' => $withinSLA,
            'breached' => $breached,
            'resolution_time' => $resolutionTime,
            'sla_time' => $rule->resolution_time_minutes,
            'breach_time' => $breached ? $ticket->resolved_at : null,
        ];
    }

    public function getOverdueTickets(): \Illuminate\Database\Eloquent\Collection
    {
        return Ticket::where('due_date', '<', now())
            ->whereNotIn('status', ['resolved', 'closed'])
            ->with(['user', 'department', 'category', 'assignedTo'])
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function getSLAReport(array $filters = []): array
    {
        $tickets = Ticket::query();

        // Apply date filters
        if (isset($filters['date_from'])) {
            $tickets->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $tickets->whereDate('created_at', '<=', $filters['date_to']);
        }

        $allTickets = $tickets->get();
        
        $totalTickets = $allTickets->count();
        $resolvedTickets = $allTickets->where('status', 'resolved');
        $closedTickets = $allTickets->where('status', 'closed');
        
        $report = [
            'total_tickets' => $totalTickets,
            'resolved_tickets' => $resolvedTickets->count(),
            'closed_tickets' => $closedTickets->count(),
            'response_sla_compliance' => 0,
            'resolution_sla_compliance' => 0,
            'breached_tickets' => 0,
        ];

        if ($totalTickets === 0) {
            return $report;
        }

        $responseBreaches = 0;
        $resolutionBreaches = 0;
        $withinResponseSLA = 0;
        $withinResolutionSLA = 0;

        foreach ($allTickets as $ticket) {
            $responseSLA = $this->checkResponseSLA($ticket);
            $resolutionSLA = $this->checkResolutionSLA($ticket);

            if ($responseSLA['breached']) {
                $responseBreaches++;
            } else if ($responseSLA['within_sla']) {
                $withinResponseSLA++;
            }

            if ($resolutionSLA['breached']) {
                $resolutionBreaches++;
            } else if ($resolutionSLA['within_sla']) {
                $withinResolutionSLA++;
            }
        }

        $ticketsWithResponse = $allTickets->filter(function ($ticket) {
            return $ticket->replies()->where('user_id', '!=', $ticket->user_id)->count() > 0;
        })->count();

        $ticketsWithResolution = $resolvedTickets->count() + $closedTickets->count();

        $report['response_sla_compliance'] = $ticketsWithResponse > 0 
            ? round(($withinResponseSLA / $ticketsWithResponse) * 100, 2) 
            : 100;

        $report['resolution_sla_compliance'] = $ticketsWithResolution > 0 
            ? round(($withinResolutionSLA / $ticketsWithResolution) * 100, 2) 
            : 100;

        $report['breached_tickets'] = $responseBreaches + $resolutionBreaches;

        return $report;
    }

    public function getDepartmentSLAStats(int $departmentId, array $filters = []): array
    {
        $filters['department_id'] = $departmentId;
        return $this->getSLAReport($filters);
    }

    public function escalateTicket(Ticket $ticket): bool
    {
        $rule = $this->getApplicableRule($ticket);
        
        if (!$rule) {
            return false;
        }

        // Determine next escalation level
        $currentLevel = $rule->escalation_level;
        $nextLevels = ['level_1' => 'level_2', 'level_2' => 'level_3'];
        
        if (!isset($nextLevels[$currentLevel])) {
            return false; // Already at highest level
        }

        $nextLevel = $nextLevels[$currentLevel];
        
        // Find rule for next escalation level
        $nextRule = $this->slaRuleRepository->findEscalationRule(
            $ticket->department_id,
            $ticket->category_id,
            $ticket->priority,
            $nextLevel
        );

        if (!$nextRule) {
            return false;
        }

        // Update ticket due date based on new SLA rule
        $ticket->due_date = now()->addMinutes($nextRule->response_time_minutes);
        $ticket->save();

        // Send escalation notification
        $this->communicationService->sendSLABreachNotification($ticket);

        return true;
    }

    public function getSLABreachAlerts(): array
    {
        $overdueTickets = $this->getOverdueTickets();
        $alerts = [];

        foreach ($overdueTickets as $ticket) {
            $rule = $this->getApplicableRule($ticket);
            
            if ($rule) {
                $alerts[] = [
                    'ticket' => $ticket,
                    'rule' => $rule,
                    'overdue_by' => now()->diffInMinutes($ticket->due_date),
                    'severity' => $this->calculateBreachSeverity($ticket, $rule),
                ];
            }
        }

        return $alerts;
    }

    protected function calculateBreachSeverity(Ticket $ticket, SLARule $rule): string
    {
        $overdueMinutes = now()->diffInMinutes($ticket->due_date);
        $percentage = ($overdueMinutes / $rule->resolution_time_minutes) * 100;

        if ($percentage >= 100) {
            return 'critical';
        } elseif ($percentage >= 50) {
            return 'high';
        } elseif ($percentage >= 25) {
            return 'medium';
        }

        return 'low';
    }

    public function getRules(array $filters = []): \Illuminate\Database\Eloquent\Collection
    {
        return $this->slaRuleRepository->getFiltered($filters);
    }

    public function getActiveRules(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->slaRuleRepository->getActive();
    }
}
