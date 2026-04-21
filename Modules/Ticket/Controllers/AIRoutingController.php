<?php

namespace Modules\Ticket\Controllers;

use App\Http\Controllers\Controller;
use Modules\Ticket\Services\AIRoutingService;
use Modules\Ticket\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AIRoutingController extends Controller
{
    protected $aiRoutingService;

    public function __construct(AIRoutingService $aiRoutingService)
    {
        $this->aiRoutingService = $aiRoutingService;
        $this->middleware('auth');
    }

    /**
     * AI Routing Dashboard
     */
    public function dashboard()
    {
        // Only super admins can access AI routing dashboard
        if (!auth()->user()->canAssignTicketsGlobally()) {
            abort(403, 'Access denied. Super Admin only.');
        }

        $stats = $this->aiRoutingService->getRoutingStats();
        
        // Recent AI-routed tickets
        $recentRoutedTickets = Ticket::whereNotNull('auto_assigned_at')
            ->with(['user', 'assignedTo', 'department'])
            ->orderBy('auto_assigned_at', 'desc')
            ->limit(10)
            ->get();

        // Routing performance metrics
        $performanceMetrics = $this->getPerformanceMetrics();

        return view('ticket::ai-routing.dashboard', compact('stats', 'recentRoutedTickets', 'performanceMetrics'));
    }

    /**
     * Get routing statistics API
     */
    public function stats(): JsonResponse
    {
        if (!auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $stats = $this->aiRoutingService->getRoutingStats();
        return response()->json($stats);
    }

    /**
     * Manually trigger AI routing for existing unassigned tickets
     */
    public function routeUnassignedTickets(): JsonResponse
    {
        if (!auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $unassignedTickets = Ticket::whereNull('assigned_to')
            ->whereNull('auto_assigned_at')
            ->get();

        $routedCount = 0;
        $failedCount = 0;

        foreach ($unassignedTickets as $ticket) {
            $routing = $this->aiRoutingService->routeTicket($ticket);
            
            if ($routing['staff'] && $routing['department']) {
                $ticket->update([
                    'assigned_to' => $routing['staff']->id,
                    'department_id' => $routing['department']->id,
                    'auto_assigned_at' => now(),
                    'routing_method' => $routing['routing_method'],
                    'routing_confidence' => $routing['confidence'],
                    'routing_data' => $routing,
                    'processing_time' => $routing['processing_time'],
                    'priority_boost' => $routing['priority_boost'] ?? false,
                    'status' => 'assigned'
                ]);
                $routedCount++;
            } else {
                $failedCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Routed {$routedCount} tickets successfully. {$failedCount} failed.",
            'routed' => $routedCount,
            'failed' => $failedCount
        ]);
    }

    /**
     * Get performance metrics
     */
    private function getPerformanceMetrics(): array
    {
        $metrics = [];

        // Average resolution time for AI-routed vs manually assigned
        $aiRoutedTickets = Ticket::whereNotNull('auto_assigned_at')->get();
        $manualTickets = Ticket::whereNotNull('assigned_to')->whereNull('auto_assigned_at')->get();

        $metrics['avg_resolution_time_ai'] = $aiRoutedTickets
            ->whereNotNull('resolved_at')
            ->avg(function($ticket) {
                return $ticket->resolved_at->diffInHours($ticket->created_at);
            });

        $metrics['avg_resolution_time_manual'] = $manualTickets
            ->whereNotNull('resolved_at')
            ->avg(function($ticket) {
                return $ticket->resolved_at->diffInHours($ticket->created_at);
            });

        // Routing accuracy (tickets that didn't need reassignment)
        $reassignedCount = Ticket::whereNotNull('auto_assigned_at')
            ->where('assigned_to', '!=', function($query) {
                $query->select('assigned_to')->from('tickets')->where('id', \DB::raw('tickets.id'));
            })
            ->count();

        $metrics['routing_accuracy'] = $aiRoutedTickets->count() > 0 
            ? (($aiRoutedTickets->count() - $reassignedCount) / $aiRoutedTickets->count()) * 100 
            : 0;

        // Department distribution
        $metrics['department_distribution'] = Ticket::whereNotNull('auto_assigned_at')
            ->join('departments', 'tickets.department_id', '=', 'departments.id')
            ->select('departments.name', \DB::raw('count(*) as count'))
            ->groupBy('departments.id', 'departments.name')
            ->orderBy('count', 'desc')
            ->get();

        return $metrics;
    }

    /**
     * Test AI routing with sample data
     */
    public function testRouting(Request $request): JsonResponse
    {
        if (!auth()->user()->canAssignTicketsGlobally()) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'priority' => 'required|in:low,medium,high,critical'
        ]);

        // Create a temporary ticket for testing
        $testTicket = new Ticket([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'priority' => $request->priority,
            'user_id' => auth()->id(),
        ]);

        $routing = $this->aiRoutingService->routeTicket($testTicket);

        return response()->json([
            'success' => true,
            'routing' => $routing
        ]);
    }
}
