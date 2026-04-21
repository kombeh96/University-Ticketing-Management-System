<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    /**
     * Display a listing of departments.
     */
    public function index()
    {
        $departments = [
            [
                'id' => 'it',
                'name' => 'IT Department',
                'description' => 'Technical support, hardware, software, and network issues',
                'ticket_count' => $this->getDepartmentTicketCount('it'),
                'active_tickets' => $this->getDepartmentActiveTickets('it'),
                'resolved_today' => $this->getDepartmentResolvedToday('it'),
                'manager' => 'IT Manager',
                'color' => 'blue'
            ],
            [
                'id' => 'hr',
                'name' => 'Human Resources',
                'description' => 'Employee relations, benefits, and HR policies',
                'ticket_count' => $this->getDepartmentTicketCount('hr'),
                'active_tickets' => $this->getDepartmentActiveTickets('hr'),
                'resolved_today' => $this->getDepartmentResolvedToday('hr'),
                'manager' => 'HR Manager',
                'color' => 'purple'
            ],
            [
                'id' => 'finance',
                'name' => 'Finance',
                'description' => 'Financial services, accounting, and budget management',
                'ticket_count' => $this->getDepartmentTicketCount('finance'),
                'active_tickets' => $this->getDepartmentActiveTickets('finance'),
                'resolved_today' => $this->getDepartmentResolvedToday('finance'),
                'manager' => 'Finance Manager',
                'color' => 'green'
            ],
            [
                'id' => 'operations',
                'name' => 'Operations',
                'description' => 'Business operations, logistics, and process management',
                'ticket_count' => $this->getDepartmentTicketCount('operations'),
                'active_tickets' => $this->getDepartmentActiveTickets('operations'),
                'resolved_today' => $this->getDepartmentResolvedToday('operations'),
                'manager' => 'Operations Manager',
                'color' => 'orange'
            ]
        ];

        return view('admin.departments.index', compact('departments'));
    }

    /**
     * Display the specified department dashboard.
     */
    public function show($departmentId)
    {
        $department = $this->getDepartmentById($departmentId);
        
        if (!$department) {
            abort(404);
        }

        $tickets = $this->getDepartmentTickets($departmentId);
        $stats = $this->getDepartmentStats($departmentId);
        $recentActivity = $this->getDepartmentRecentActivity($departmentId);

        return view('admin.departments.show', compact('department', 'tickets', 'stats', 'recentActivity'));
    }

    /**
     * Get department by ID.
     */
    private function getDepartmentById($id)
    {
        $departments = [
            'it' => [
                'id' => 'it',
                'name' => 'IT Department',
                'description' => 'Technical support, hardware, software, and network issues',
                'manager' => 'IT Manager',
                'color' => 'blue',
                'icon' => 'fa-laptop'
            ],
            'hr' => [
                'id' => 'hr',
                'name' => 'Human Resources',
                'description' => 'Employee relations, benefits, and HR policies',
                'manager' => 'HR Manager',
                'color' => 'purple',
                'icon' => 'fa-users'
            ],
            'finance' => [
                'id' => 'finance',
                'name' => 'Finance',
                'description' => 'Financial services, accounting, and budget management',
                'manager' => 'Finance Manager',
                'color' => 'green',
                'icon' => 'fa-dollar-sign'
            ],
            'operations' => [
                'id' => 'operations',
                'name' => 'Operations',
                'description' => 'Business operations, logistics, and process management',
                'manager' => 'Operations Manager',
                'color' => 'orange',
                'icon' => 'fa-cogs'
            ]
        ];

        return $departments[$id] ?? null;
    }

    /**
     * Get tickets for a specific department.
     */
    private function getDepartmentTickets($departmentId)
    {
        $tickets = session('tickets', []);
        
        // Auto-link tickets to departments based on category
        $categoryMapping = [
            'hardware' => 'it',
            'software' => 'it',
            'network' => 'it',
            'account' => 'hr',
            'other' => 'operations'
        ];

        return collect($tickets)
            ->filter(function ($ticket) use ($departmentId, $categoryMapping) {
                // Check if ticket is directly assigned to department
                if ($ticket['department'] === $departmentId) {
                    return true;
                }
                
                // Auto-link based on category
                return ($categoryMapping[$ticket['category']] ?? 'operations') === $departmentId;
            })
            ->sortByDesc('created_at')
            ->values();
    }

    /**
     * Get department statistics.
     */
    private function getDepartmentStats($departmentId)
    {
        $tickets = $this->getDepartmentTickets($departmentId);
        
        return [
            'total_tickets' => $tickets->count(),
            'active_tickets' => $tickets->whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])->count(),
            'resolved_tickets' => $tickets->where('status', 'resolved')->count(),
            'closed_tickets' => $tickets->where('status', 'closed')->count(),
            'resolved_today' => $tickets->filter(function ($ticket) {
                return $ticket['status'] === 'resolved' && 
                       \Carbon\Carbon::parse($ticket['updated_at'])->format('Y-m-d') === now()->format('Y-m-d');
            })->count(),
            'avg_resolution_time' => $this->calculateAverageResolutionTime($tickets),
            'priority_breakdown' => $this->getPriorityBreakdown($tickets),
            'status_breakdown' => $this->getStatusBreakdown($tickets)
        ];
    }

    /**
     * Get recent activity for department.
     */
    private function getDepartmentRecentActivity($departmentId)
    {
        $tickets = $this->getDepartmentTickets($departmentId);
        
        return $tickets
            ->sortByDesc('updated_at')
            ->take(10)
            ->map(function ($ticket) {
                return [
                    'id' => $ticket['id'],
                    'title' => $ticket['title'],
                    'status' => $ticket['status'],
                    'user_name' => $ticket['user_name'],
                    'updated_at' => $ticket['updated_at'],
                    'time_ago' => \Carbon\Carbon::parse($ticket['updated_at'])->diffForHumans(),
                ];
            });
    }

    /**
     * Get department ticket count.
     */
    private function getDepartmentTicketCount($departmentId)
    {
        return $this->getDepartmentTickets($departmentId)->count();
    }

    /**
     * Get department active tickets.
     */
    private function getDepartmentActiveTickets($departmentId)
    {
        return $this->getDepartmentTickets($departmentId)
            ->whereIn('status', ['open', 'assigned', 'in-progress', 'pending'])
            ->count();
    }

    /**
     * Get department resolved today count.
     */
    private function getDepartmentResolvedToday($departmentId)
    {
        return $this->getDepartmentTickets($departmentId)
            ->filter(function ($ticket) {
                return $ticket['status'] === 'resolved' && 
                       \Carbon\Carbon::parse($ticket['updated_at'])->format('Y-m-d') === now()->format('Y-m-d');
            })
            ->count();
    }

    /**
     * Calculate average resolution time.
     */
    private function calculateAverageResolutionTime($tickets)
    {
        $resolvedTickets = $tickets->whereIn('status', ['resolved', 'closed']);
        
        if ($resolvedTickets->isEmpty()) {
            return 'N/A';
        }

        $totalMinutes = $resolvedTickets->sum(function ($ticket) {
            $created = \Carbon\Carbon::parse($ticket['created_at']);
            $updated = \Carbon\Carbon::parse($ticket['updated_at']);
            return $created->diffInMinutes($updated);
        });

        $avgMinutes = $totalMinutes / $resolvedTickets->count();
        
        if ($avgMinutes < 60) {
            return round($avgMinutes) . ' minutes';
        } elseif ($avgMinutes < 1440) {
            return round($avgMinutes / 60) . ' hours';
        } else {
            return round($avgMinutes / 1440) . ' days';
        }
    }

    /**
     * Get priority breakdown.
     */
    private function getPriorityBreakdown($tickets)
    {
        return [
            'critical' => $tickets->where('priority', 'critical')->count(),
            'high' => $tickets->where('priority', 'high')->count(),
            'medium' => $tickets->where('priority', 'medium')->count(),
            'low' => $tickets->where('priority', 'low')->count(),
        ];
    }

    /**
     * Get status breakdown.
     */
    private function getStatusBreakdown($tickets)
    {
        return [
            'open' => $tickets->where('status', 'open')->count(),
            'assigned' => $tickets->where('status', 'assigned')->count(),
            'in-progress' => $tickets->where('status', 'in-progress')->count(),
            'pending' => $tickets->where('status', 'pending')->count(),
            'resolved' => $tickets->where('status', 'resolved')->count(),
            'closed' => $tickets->where('status', 'closed')->count(),
        ];
    }
}
