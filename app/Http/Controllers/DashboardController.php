<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Modules\Ticket\Models\Ticket;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $userRole = $user->roles->first()->name ?? 'user';
        
        // Get role-specific statistics
        $stats = $this->getRoleSpecificStats($user, $userRole);
        
        // Get recent audit activities for the activity feed
        $recentActivities = $this->getRecentAuditActivities();

        return view('dashboard-final', compact('stats', 'recentActivities'));
    }

    private function getRecentAuditActivities()
    {
        try {
            $auditService = app(\Modules\Audit\Services\AuditService::class);
            return $auditService->getRecentActivities(4); // Reduced to 4 activities
        } catch (Exception $e) {
            return [];
        }
    }

    private function getRoleSpecificStats($user, $userRole)
    {
        $baseStats = [
            'total_users' => User::count(),
            'total_departments' => \Modules\Department\Models\Department::count(),
        ];

        switch ($userRole) {
            case 'super_admin':
            case 'admin':
                return array_merge($baseStats, [
                    'active_tickets' => $this->getActiveTicketsCount(),
                    'resolved_today' => $this->getResolvedTodayCount(),
                    'total_tickets' => Ticket::count(),
                    'unassigned_tickets' => Ticket::whereNull('assigned_to')->count(),
                    'open' => Ticket::where('status', 'open')->count(),
                    'in_progress' => Ticket::where('status', 'in-progress')->count(),
                    'resolved' => Ticket::where('status', 'resolved')->count(),
                    'closed' => Ticket::where('status', 'closed')->count(),
                    'priority_breakdown' => $this->getPriorityBreakdown(),
                    'performance_metrics' => $this->getPerformanceMetrics(),
                    'tickets_today' => $this->getTicketsTodayCount(),
                ]);
            
            case 'director':
            case 'faculty':
                // Department heads see tickets from their department
                $departmentQuery = Ticket::whereHas('department', function($query) use ($user) {
                    $query->where('name', $user->department);
                });
                
                return array_merge($baseStats, [
                    'active_tickets' => (clone $departmentQuery)->whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])->count(),
                    'resolved_today' => (clone $departmentQuery)->where('status', 'resolved')->whereDate('updated_at', today())->count(),
                    'department_tickets' => $departmentQuery->count(),
                    'unassigned_department_tickets' => (clone $departmentQuery)->whereNull('assigned_to')->count(),
                    'open' => (clone $departmentQuery)->where('status', 'open')->count(),
                    'in_progress' => (clone $departmentQuery)->where('status', 'in-progress')->count(),
                    'resolved' => (clone $departmentQuery)->where('status', 'resolved')->count(),
                    'closed' => (clone $departmentQuery)->where('status', 'closed')->count(),
                    'priority_breakdown' => $this->getDepartmentPriorityBreakdown($user->department),
                    'performance_metrics' => $this->getDepartmentPerformanceMetrics($user->department),
                    'tickets_today' => (clone $departmentQuery)->whereDate('created_at', today())->count(),
                ]);
            
            case 'staff':
                // Staff see tickets assigned to them
                $assignedQuery = Ticket::where('assigned_to', $user->id);
                
                return array_merge($baseStats, [
                    'active_tickets' => (clone $assignedQuery)->whereIn('status', ['assigned', 'in-progress', 'pending'])->count(),
                    'resolved_today' => (clone $assignedQuery)->where('status', 'resolved')->whereDate('updated_at', today())->count(),
                    'my_tickets' => $assignedQuery->count(),
                    'overdue_tickets' => (clone $assignedQuery)->where('due_date', '<', now())->where('status', '!=', 'resolved')->count(),
                    'open' => (clone $assignedQuery)->where('status', 'open')->count(),
                    'in_progress' => (clone $assignedQuery)->where('status', 'in-progress')->count(),
                    'resolved' => (clone $assignedQuery)->where('status', 'resolved')->count(),
                    'closed' => (clone $assignedQuery)->where('status', 'closed')->count(),
                ]);
            
            case 'student':
            default:
                // Students see tickets they created
                $userQuery = Ticket::where('user_id', $user->id);
                
                return array_merge($baseStats, [
                    'active_tickets' => (clone $userQuery)->whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])->count(),
                    'resolved_today' => (clone $userQuery)->where('status', 'resolved')->whereDate('updated_at', today())->count(),
                    'my_tickets' => $userQuery->count(),
                    'open' => (clone $userQuery)->where('status', 'open')->count(),
                    'in_progress' => (clone $userQuery)->where('status', 'in-progress')->count(),
                    'resolved' => (clone $userQuery)->where('status', 'resolved')->count(),
                    'closed' => (clone $userQuery)->where('status', 'closed')->count(),
                ]);
        }
    }

    private function getRoleSpecificRecentTickets($user, $userRole)
    {
        $query = Ticket::with(['user', 'assignedTo', 'department']);

        switch ($userRole) {
            case 'super_admin':
            case 'admin':
                // Admins see all recent tickets
                break;
            
            case 'director':
            case 'faculty':
                // Department heads see tickets from their department
                $query->whereHas('department', function($q) use ($user) {
                    $q->where('name', $user->department);
                });
                break;
            
            case 'staff':
                // Staff see tickets assigned to them
                $query->where('assigned_to', $user->id);
                break;
            
            case 'student':
            default:
                // Students see tickets they created
                $query->where('user_id', $user->id);
                break;
        }

        return $query->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function ($ticket) {
                        return [
                            'id' => $ticket->id,
                            'ticket_number' => $ticket->ticket_number,
                            'title' => $ticket->title,
                            'status' => $ticket->status,
                            'priority' => $ticket->priority,
                            'status_color' => $this->getStatusColor($ticket->status),
                            'priority_color' => $this->getPriorityColor($ticket->priority),
                            'assigned_to' => $ticket->assigned_to,
                            'assigned_to_name' => $ticket->assignedTo ? $ticket->assignedTo->name : null,
                            'user_name' => $ticket->user ? $ticket->user->name : 'Unknown',
                            'department' => $ticket->department ? $ticket->department->name : 'Unknown',
                            'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                            'time_ago' => $ticket->created_at->diffForHumans(),
                        ];
                    });
    }

    private function getActiveTicketsCount()
    {
        return Ticket::whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])->count();
    }

    private function getResolvedTodayCount()
    {
        return Ticket::where('status', 'resolved')
                    ->whereDate('updated_at', today())
                    ->count();
    }

    private function getRecentTickets()
    {
        return Ticket::with(['user', 'assignedTo'])
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get()
                    ->map(function ($ticket) {
                        return [
                            'id' => $ticket->id,
                            'ticket_number' => $ticket->ticket_number,
                            'title' => $ticket->title,
                            'status' => $ticket->status,
                            'priority' => $ticket->priority,
                            'status_color' => $this->getStatusColor($ticket->status),
                            'priority_color' => $this->getPriorityColor($ticket->priority),
                            'assigned_to' => $ticket->assigned_to,
                            'assigned_to_name' => $ticket->assignedTo ? $ticket->assignedTo->name : null,
                            'user_name' => $ticket->user ? $ticket->user->name : 'Unknown',
                            'department' => $ticket->department ? $ticket->department->name : 'Unknown',
                            'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                            'time_ago' => $ticket->created_at->diffForHumans(),
                        ];
                    });
    }

    private function getStatusColor($status)
    {
        return match($status) {
            'open' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-800',
            'assigned' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-800',
            'in_progress' => 'bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-800',
            'pending' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-800',
            'resolved' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-800',
            'closed' => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-800',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-800',
        };
    }

    private function getPriorityColor($priority)
    {
        return match($priority) {
            'low' => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-800',
            'medium' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-800',
            'high' => 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-800',
            'urgent' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-800',
            default => 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-800',
        };
    }

    private function getPriorityBreakdown()
    {
        return [
            'low' => Ticket::where('priority', 'low')->count(),
            'medium' => Ticket::where('priority', 'medium')->count(),
            'high' => Ticket::where('priority', 'high')->count(),
            'urgent' => Ticket::where('priority', 'urgent')->count(),
        ];
    }

    private function getPerformanceMetrics()
    {
        // Calculate average response time (in hours) - use updated_at as proxy for when ticket was first assigned/actioned
        $avgResponseTime = Ticket::whereNotNull('updated_at')
            ->whereNotNull('created_at')
            ->where('updated_at', '>', 'created_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_time')
            ->first();

        // Calculate resolution rate
        $totalTickets = Ticket::count();
        $resolvedTickets = Ticket::where('status', 'resolved')->count();
        $resolutionRate = $totalTickets > 0 ? round(($resolvedTickets / $totalTickets) * 100, 1) : 0;

        // Calculate satisfaction score (mock for now - would need feedback system)
        $satisfactionScore = 4.6; // This would come from user feedback

        return [
            'avg_response_time' => round($avgResponseTime->avg_time ?? 2.5, 1),
            'resolution_rate' => $resolutionRate,
            'satisfaction_score' => $satisfactionScore,
        ];
    }

    private function getTicketsTodayCount()
    {
        return Ticket::whereDate('created_at', today())->count();
    }

    private function getDepartmentPriorityBreakdown($department)
    {
        return [
            'low' => Ticket::whereHas('department', function($query) use ($department) {
                $query->where('name', $department);
            })->where('priority', 'low')->count(),
            'medium' => Ticket::whereHas('department', function($query) use ($department) {
                $query->where('name', $department);
            })->where('priority', 'medium')->count(),
            'high' => Ticket::whereHas('department', function($query) use ($department) {
                $query->where('name', $department);
            })->where('priority', 'high')->count(),
            'urgent' => Ticket::whereHas('department', function($query) use ($department) {
                $query->where('name', $department);
            })->where('priority', 'urgent')->count(),
        ];
    }

    private function getDepartmentPerformanceMetrics($department)
    {
        $departmentQuery = Ticket::whereHas('department', function($query) use ($department) {
            $query->where('name', $department);
        });

        // Calculate average response time (in hours) - use updated_at as proxy for when ticket was first assigned/actioned
        $avgResponseTime = (clone $departmentQuery)
            ->whereNotNull('updated_at')
            ->whereNotNull('created_at')
            ->where('updated_at', '>', 'created_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, updated_at)) as avg_time')
            ->first();

        // Calculate resolution rate
        $totalTickets = $departmentQuery->count();
        $resolvedTickets = (clone $departmentQuery)->where('status', 'resolved')->count();
        $resolutionRate = $totalTickets > 0 ? round(($resolvedTickets / $totalTickets) * 100, 1) : 0;

        // Calculate satisfaction score (mock for now - would need feedback system)
        $satisfactionScore = 4.6; // This would come from user feedback

        return [
            'avg_response_time' => round($avgResponseTime->avg_time ?? 2.5, 1),
            'resolution_rate' => $resolutionRate,
            'satisfaction_score' => $satisfactionScore,
        ];
    }
}
