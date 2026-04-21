<?php

namespace Modules\Ticket\Services;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\ServiceLevelAgreement;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SlaDashboardService
{
    /**
     * Get SLA overview statistics
     */
    public function getSlaOverview($departmentId = null, $dateRange = 30)
    {
        $query = Ticket::where('created_at', '>=', now()->subDays($dateRange));
        
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $totalTickets = $query->count();
        
        if ($totalTickets === 0) {
            return $this->getEmptyOverview();
        }

        $slaStats = [
            'total_tickets' => $totalTickets,
            'response_compliance' => $this->getResponseCompliance($query),
            'resolution_compliance' => $this->getResolutionCompliance($query),
            'breach_rate' => $this->getBreachRate($query),
            'escalation_rate' => $this->getEscalationRate($query),
            'average_response_time' => $this->getAverageResponseTime($query),
            'average_resolution_time' => $this->getAverageResolutionTime($query),
            'by_priority' => $this->getSlaByPriority($query),
            'by_department' => $this->getSlaByDepartment($query),
            'trend_data' => $this->getSlaTrendData($query),
        ];

        return $slaStats;
    }

    /**
     * Get response time compliance rate
     */
    private function getResponseCompliance($query)
    {
        $compliant = 0;
        $total = 0;
        
        foreach ($query->get() as $ticket) {
            $total++;
            $sla = $ticket->getSlaInfo();
            if ($sla && ($sla['is_response_breached'] === false || $sla['response_remaining_hours'] > 0)) {
                $compliant++;
            }
        }

        return $total > 0 ? round(($compliant / $total) * 100, 2) : 0;
    }

    /**
     * Get resolution time compliance rate
     */
    private function getResolutionCompliance($query)
    {
        $compliant = 0;
        $total = 0;
        
        foreach ($query->get() as $ticket) {
            $total++;
            $sla = $ticket->getSlaInfo();
            if ($sla && ($sla['is_resolution_breached'] === false || $sla['resolution_remaining_hours'] > 0)) {
                $compliant++;
            }
        }

        return $total > 0 ? round(($compliant / $total) * 100, 2) : 0;
    }

    /**
     * Get SLA breach rate
     */
    private function getBreachRate($query)
    {
        $breached = $query->where('sla_status', 'breached')->count();
        $total = $query->whereNotNull('sla_status')->count();

        return $total > 0 ? round(($breached / $total) * 100, 2) : 0;
    }

    /**
     * Get escalation rate
     */
    private function getEscalationRate($query)
    {
        $escalated = $query->where('sla_escalation_level', '>', 0)->count();
        $total = $query->count();

        return $total > 0 ? round(($escalated / $total) * 100, 2) : 0;
    }

    /**
     * Get average response time
     */
    private function getAverageResponseTime($query)
    {
        $tickets = $query->with(['replies' => function($q) {
            $q->where('user_id', '!=', DB::raw('tickets.user_id'))
              ->orderBy('created_at', 'asc')
              ->limit(1);
        }])->get();

        $responseTimes = [];
        
        foreach ($tickets as $ticket) {
            if ($ticket->replies->count() > 0) {
                $firstReply = $ticket->replies->first();
                $responseTime = $ticket->created_at->diffInHours($firstReply->created_at);
                $responseTimes[] = $responseTime;
            }
        }

        return count($responseTimes) > 0 ? round(array_sum($responseTimes) / count($responseTimes), 2) : 0;
    }

    /**
     * Get average resolution time
     */
    private function getAverageResolutionTime($query)
    {
        $resolvedTickets = $query->whereNotNull('resolved_at')->get();
        
        if ($resolvedTickets->count() === 0) {
            return 0;
        }

        $resolutionTimes = $resolvedTickets->map(function($ticket) {
            return $ticket->created_at->diffInHours($ticket->resolved_at);
        });

        return round($resolutionTimes->sum() / $resolutionTimes->count(), 2);
    }

    /**
     * Get SLA statistics by priority
     */
    private function getSlaByPriority($query)
    {
        $priorities = ['low', 'medium', 'high', 'urgent'];
        $stats = [];

        foreach ($priorities as $priority) {
            $priorityQuery = clone $query;
            $priorityQuery->where('priority', $priority);
            
            $total = $priorityQuery->count();
            $breached = $priorityQuery->where('sla_status', 'breached')->count();
            $escalated = $priorityQuery->where('sla_escalation_level', '>', 0)->count();

            $stats[$priority] = [
                'total' => $total,
                'breached' => $breached,
                'escalated' => $escalated,
                'breach_rate' => $total > 0 ? round(($breached / $total) * 100, 2) : 0,
                'escalation_rate' => $total > 0 ? round(($escalated / $total) * 100, 2) : 0,
            ];
        }

        return $stats;
    }

    /**
     * Get SLA statistics by department
     */
    private function getSlaByDepartment($query)
    {
        $stats = [];

        $departments = DB::table('tickets')
            ->join('departments', 'tickets.department_id', '=', 'departments.id')
            ->select('departments.name', 'departments.id')
            ->distinct()
            ->pluck('departments.name', 'departments.id');

        foreach ($departments as $deptId => $deptName) {
            $deptQuery = clone $query;
            $deptQuery->where('department_id', $deptId);
            
            $total = $deptQuery->count();
            $breached = $deptQuery->where('sla_status', 'breached')->count();
            $escalated = $deptQuery->where('sla_escalation_level', '>', 0)->count();

            if ($total > 0) {
                $stats[$deptName] = [
                    'total' => $total,
                    'breached' => $breached,
                    'escalated' => $escalated,
                    'breach_rate' => round(($breached / $total) * 100, 2),
                    'escalation_rate' => round(($escalated / $total) * 100, 2),
                ];
            }
        }

        return $stats;
    }

    /**
     * Get SLA trend data for charts
     */
    private function getSlaTrendData($query)
    {
        $days = 30;
        $trend = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayQuery = clone $query;
            $dayQuery->whereDate('created_at', $date);
            
            $total = $dayQuery->count();
            $breached = $dayQuery->where('sla_status', 'breached')->count();
            
            $trend[] = [
                'date' => $date,
                'total' => $total,
                'breached' => $breached,
                'breach_rate' => $total > 0 ? round(($breached / $total) * 100, 2) : 0,
            ];
        }

        return $trend;
    }

    /**
     * Get SLA alerts for tickets needing attention
     */
    public function getSlaAlerts($departmentId = null)
    {
        $query = Ticket::whereIn('sla_status', ['at_risk', 'breached'])
            ->orderBy('sla_escalation_level', 'desc')
            ->orderBy('created_at', 'desc');

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        return $query->with(['user', 'department', 'assignedTo'])
            ->limit(10)
            ->get()
            ->map(function($ticket) {
                $slaInfo = $ticket->getSlaInfo();
                return [
                    'id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'title' => $ticket->title,
                    'priority' => $ticket->priority,
                    'sla_status' => $ticket->sla_status,
                    'escalation_level' => $ticket->sla_escalation_level,
                    'department' => $ticket->department->name ?? 'N/A',
                    'assigned_to' => $ticket->assignedTo->name ?? 'Unassigned',
                    'created_at' => $ticket->created_at->format('M j, Y g:i A'),
                    'resolution_deadline' => $slaInfo['resolution_deadline']->format('M j, Y g:i A'),
                    'hours_remaining' => $slaInfo['resolution_remaining_hours'],
                    'is_breached' => $slaInfo['is_resolution_breached'],
                ];
            });
    }

    /**
     * Get empty overview for no data scenario
     */
    private function getEmptyOverview()
    {
        return [
            'total_tickets' => 0,
            'response_compliance' => 0,
            'resolution_compliance' => 0,
            'breach_rate' => 0,
            'escalation_rate' => 0,
            'average_response_time' => 0,
            'average_resolution_time' => 0,
            'by_priority' => [],
            'by_department' => [],
            'trend_data' => [],
        ];
    }

    /**
     * Get SLA performance metrics for dashboard widgets
     */
    public function getDashboardMetrics($departmentId = null)
    {
        $overview = $this->getSlaOverview($departmentId, 7); // Last 7 days
        $alerts = $this->getSlaAlerts($departmentId);

        return [
            'overview' => $overview,
            'alerts' => $alerts,
            'top_priorities_breached' => $this->getTopPrioritiesBreached($departmentId),
            'department_performance' => $overview['by_department'],
        ];
    }

    /**
     * Get top priority tickets that have breached SLA
     */
    private function getTopPrioritiesBreached($departmentId = null)
    {
        $query = Ticket::where('sla_status', 'breached')
            ->whereIn('priority', ['high', 'urgent'])
            ->orderBy('priority', 'desc')
            ->orderBy('created_at', 'desc');

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        return $query->with(['user', 'department'])
            ->limit(5)
            ->get();
    }
}
