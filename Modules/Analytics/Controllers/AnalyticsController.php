<?php

namespace Modules\Analytics\Controllers;

use App\Http\Controllers\Controller;
use Modules\Ticket\Models\Ticket;
use Modules\Department\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use DB;

class AnalyticsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Analytics Dashboard
     */
    public function dashboard()
    {
        // Only admins and super admins can access analytics
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            abort(403, 'Access denied. Admin only.');
        }

        return view('analytics.dashboard');
    }

    /**
     * Get core metrics
     */
    public function coreMetrics(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $metrics = [
            'total_tickets' => Ticket::count(),
            'open_tickets' => Ticket::whereIn('status', ['open', 'assigned'])->count(),
            'resolved_tickets' => Ticket::where('status', 'resolved')->count(),
            'overdue_tickets' => $this->getOverdueTicketsCount(),
            'avg_response_time' => $this->getAverageResponseTime(),
            'avg_resolution_time' => $this->getAverageResolutionTime(),
            'sla_compliance' => $this->getSLACompliance(),
        ];

        return response()->json($metrics);
    }

    /**
     * Get department performance metrics
     */
    public function departmentPerformance(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $departments = Department::with(['tickets' => function($query) {
            $query->select('department_id', 'status', 'created_at', 'resolved_at');
        }])->get();

        $performance = $departments->map(function($department) {
            $total = $department->tickets->count();
            $resolved = $department->tickets->where('status', 'resolved')->count();
            $open = $department->tickets->whereIn('status', ['open', 'assigned'])->count();
            $resolutionRate = $total > 0 ? ($resolved / $total) * 100 : 0;

            return [
                'name' => $department->name,
                'total_tickets' => $total,
                'resolved_tickets' => $resolved,
                'open_tickets' => $open,
                'resolution_rate' => round($resolutionRate, 1),
                'avg_resolution_time' => $this->getDepartmentAvgResolutionTime($department->id),
            ];
        });

        return response()->json($performance);
    }

    /**
     * Get tickets over time data (for line chart)
     */
    public function ticketsOverTime(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $period = $request->get('period', '30'); // days
        $startDate = Carbon::now()->subDays($period);

        $tickets = Ticket::where('created_at', '>=', $startDate)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Fill missing dates with 0
        $dates = [];
        $counts = [];
        
        for ($date = $startDate->copy(); $date <= Carbon::now(); $date->addDay()) {
            $dateStr = $date->format('Y-m-d');
            $ticketData = $tickets->where('date', $dateStr)->first();
            
            $dates[] = $date->format('M j');
            $counts[] = $ticketData ? $ticketData->count : 0;
        }

        return response()->json([
            'dates' => $dates,
            'counts' => $counts
        ]);
    }

    /**
     * Get tickets by department (for bar chart)
     */
    public function ticketsByDepartment(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $departments = Department::withCount('tickets')->get();
        
        $data = $departments->map(function($department) {
            return [
                'name' => $department->name,
                'count' => $department->tickets_count,
            ];
        });

        return response()->json($data);
    }

    /**
     * Get tickets by category (for pie chart)
     */
    public function ticketsByCategory(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $categories = DB::table('categories')
            ->join('tickets', 'categories.id', '=', 'tickets.category_id')
            ->selectRaw('categories.name, COUNT(tickets.id) as count')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('count', 'desc')
            ->get();

        return response()->json($categories);
    }

    /**
     * Get SLA monitoring data
     */
    public function slaMonitoring(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $totalTickets = Ticket::whereNotNull('sla_response_deadline')->count();
        
        if ($totalTickets === 0) {
            return response()->json([
                'within_sla' => 0,
                'sla_violations' => 0,
                'sla_compliance_rate' => 0,
            ]);
        }

        $withinSLA = Ticket::whereNotNull('sla_response_deadline')
            ->where(function($query) {
                $query->whereNull('first_response_at')
                      ->orWhere('first_response_at', '<=', DB::raw('sla_response_deadline'));
            })
            ->count();

        $slaViolations = $totalTickets - $withinSLA;
        $complianceRate = ($withinSLA / $totalTickets) * 100;

        return response()->json([
            'within_sla' => $withinSLA,
            'sla_violations' => $slaViolations,
            'sla_compliance_rate' => round($complianceRate, 1),
        ]);
    }

    /**
     * Get staff performance metrics
     */
    public function staffPerformance(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $staff = User::where('user_type', 'staff')
            ->where('is_active', true)
            ->withCount(['assignedTickets' => function($query) {
                $query->where('created_at', '>=', Carbon::now()->subDays(30));
            }])
            ->withCount(['resolvedTickets' => function($query) {
                $query->where('status', 'resolved')
                      ->where('resolved_at', '>=', Carbon::now()->subDays(30));
            }])
            ->get();

        $performance = $staff->map(function($user) {
            $resolutionRate = $user->assigned_tickets_count > 0 
                ? ($user->resolved_tickets_count / $user->assigned_tickets_count) * 100 
                : 0;

            return [
                'name' => $user->name,
                'department' => $user->department,
                'assigned_tickets' => $user->assigned_tickets_count,
                'resolved_tickets' => $user->resolved_tickets_count,
                'resolution_rate' => round($resolutionRate, 1),
            ];
        })->sortByDesc('resolved_tickets')->values();

        return response()->json($performance);
    }

    /**
     * Get priority distribution
     */
    public function priorityDistribution(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $priorities = Ticket::selectRaw('priority, COUNT(*) as count')
            ->groupBy('priority')
            ->orderByRaw('FIELD(priority, "critical", "high", "medium", "low")')
            ->get();

        return response()->json($priorities);
    }

    /**
     * Get AI routing statistics
     */
    public function aiRoutingStats(): JsonResponse
    {
        if (!auth()->user()->hasPermission('analytics.view') && !auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $totalRouted = Ticket::whereNotNull('auto_assigned_at')->count();
        
        if ($totalRouted === 0) {
            return response()->json([
                'total_routed' => 0,
                'category_based' => 0,
                'keyword_based' => 0,
                'priority_based' => 0,
                'avg_confidence' => 0,
                'avg_processing_time' => 0,
            ]);
        }

        $stats = [
            'total_routed' => $totalRouted,
            'category_based' => Ticket::where('routing_method', 'category_based')->count(),
            'keyword_based' => Ticket::where('routing_method', 'keyword_based')->count(),
            'priority_based' => Ticket::where('routing_method', 'priority_based')->count(),
            'avg_confidence' => Ticket::whereNotNull('routing_confidence')->avg('routing_confidence'),
            'avg_processing_time' => Ticket::whereNotNull('processing_time')->avg('processing_time'),
        ];

        return response()->json($stats);
    }

    /**
     * Helper methods
     */
    private function getOverdueTicketsCount(): int
    {
        return Ticket::where('status', '!=', 'resolved')
            ->where('due_date', '<', Carbon::now())
            ->count();
    }

    private function getAverageResponseTime(): float
    {
        $tickets = Ticket::whereNotNull('first_response_at')
            ->whereNotNull('created_at')
            ->get();

        if ($tickets->isEmpty()) {
            return 0;
        }

        $totalMinutes = $tickets->sum(function($ticket) {
            return $ticket->first_response_at->diffInMinutes($ticket->created_at);
        });

        return round($totalMinutes / $tickets->count() / 60, 1); // Convert to hours
    }

    private function getAverageResolutionTime(): float
    {
        $tickets = Ticket::whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->get();

        if ($tickets->isEmpty()) {
            return 0;
        }

        $totalHours = $tickets->sum(function($ticket) {
            return $ticket->resolved_at->diffInHours($ticket->created_at);
        });

        return round($totalHours / $tickets->count(), 1);
    }

    private function getSLACompliance(): float
    {
        $totalTickets = Ticket::whereNotNull('sla_response_deadline')->count();
        
        if ($totalTickets === 0) {
            return 0;
        }

        $withinSLA = Ticket::whereNotNull('sla_response_deadline')
            ->where(function($query) {
                $query->whereNull('first_response_at')
                      ->orWhere('first_response_at', '<=', DB::raw('sla_response_deadline'));
            })
            ->count();

        return round(($withinSLA / $totalTickets) * 100, 1);
    }

    private function getDepartmentAvgResolutionTime(int $departmentId): float
    {
        $tickets = Ticket::where('department_id', $departmentId)
            ->whereNotNull('resolved_at')
            ->whereNotNull('created_at')
            ->get();

        if ($tickets->isEmpty()) {
            return 0;
        }

        $totalHours = $tickets->sum(function($ticket) {
            return $ticket->resolved_at->diffInHours($ticket->created_at);
        });

        return round($totalHours / $tickets->count(), 1);
    }
}
