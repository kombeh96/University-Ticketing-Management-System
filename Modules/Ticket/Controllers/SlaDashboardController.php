<?php

namespace Modules\Ticket\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Modules\Ticket\Services\SlaDashboardService;
use Modules\Department\Models\Department;

class SlaDashboardController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $slaDashboardService;

    public function __construct(SlaDashboardService $slaDashboardService)
    {
        $this->slaDashboardService = $slaDashboardService;
    }

    /**
     * Get SLA service instance
     */
    public function getSlaService()
    {
        return $this->slaDashboardService;
    }

    /**
     * Display SLA dashboard
     */
    public function index(Request $request)
    {
        if (!auth()->user()->hasPermission('sla.view')) {
            abort(403, 'Unauthorized');
        }

        $departmentId = $request->get('department_id');
        $dateRange = $request->get('date_range', 30);

        $metrics = $this->slaDashboardService->getDashboardMetrics($departmentId);
        $departments = Department::where('is_active', true)->get();

        return view('sla.dashboard', compact('metrics', 'departments', 'departmentId', 'dateRange'));
    }

    /**
     * Get SLA overview data for AJAX requests
     */
    public function getOverview(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('sla.view')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $departmentId = $request->get('department_id');
        $dateRange = $request->get('date_range', 30);

        $overview = $this->slaDashboardService->getSlaOverview($departmentId, $dateRange);

        return response()->json([
            'success' => true,
            'data' => $overview
        ]);
    }

    /**
     * Get SLA alerts for dashboard
     */
    public function getAlerts(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('sla.view')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $departmentId = $request->get('department_id');
        $alerts = $this->slaDashboardService->getSlaAlerts($departmentId);

        return response()->json([
            'success' => true,
            'data' => $alerts
        ]);
    }

    /**
     * Get SLA report data
     */
    public function getReport(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('sla.reports')) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $departmentId = $request->get('department_id');
        $dateRange = $request->get('date_range', 30);
        $reportType = $request->get('report_type', 'overview');

        $data = match($reportType) {
            'overview' => $this->slaDashboardService->getSlaOverview($departmentId, $dateRange),
            'alerts' => $this->slaDashboardService->getSlaAlerts($departmentId),
            'performance' => $this->slaDashboardService->getDashboardMetrics($departmentId),
            default => []
        };

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Export SLA report to CSV
     */
    public function exportReport(Request $request)
    {
        if (!auth()->user()->hasPermission('sla.export')) {
            abort(403, 'Unauthorized');
        }

        $departmentId = $request->get('department_id');
        $dateRange = $request->get('date_range', 30);

        $overview = $this->slaDashboardService->getSlaOverview($departmentId, $dateRange);
        
        $filename = 'sla_report_' . now()->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($overview) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            fputcsv($file, ['SLA Report Generated: ' . now()->format('Y-m-d H:i:s')]);
            fputcsv($file, []);
            
            // Overview Statistics
            fputcsv($file, ['Overview Statistics']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Total Tickets', $overview['total_tickets']]);
            fputcsv($file, ['Response Compliance (%)', $overview['response_compliance']]);
            fputcsv($file, ['Resolution Compliance (%)', $overview['resolution_compliance']]);
            fputcsv($file, ['Breach Rate (%)', $overview['breach_rate']]);
            fputcsv($file, ['Escalation Rate (%)', $overview['escalation_rate']]);
            fputcsv($file, ['Average Response Time (hours)', $overview['average_response_time']]);
            fputcsv($file, ['Average Resolution Time (hours)', $overview['average_resolution_time']]);
            fputcsv($file, []);
            
            // By Priority
            fputcsv($file, ['SLA Performance by Priority']);
            fputcsv($file, ['Priority', 'Total', 'Breached', 'Escalated', 'Breach Rate (%)', 'Escalation Rate (%)']);
            
            foreach ($overview['by_priority'] as $priority => $stats) {
                fputcsv($file, [
                    ucfirst($priority),
                    $stats['total'],
                    $stats['breached'],
                    $stats['escalated'],
                    $stats['breach_rate'],
                    $stats['escalation_rate']
                ]);
            }
            fputcsv($file, []);
            
            // By Department
            fputcsv($file, ['SLA Performance by Department']);
            fputcsv($file, ['Department', 'Total', 'Breached', 'Escalated', 'Breach Rate (%)', 'Escalation Rate (%)']);
            
            foreach ($overview['by_department'] as $department => $stats) {
                fputcsv($file, [
                    $department,
                    $stats['total'],
                    $stats['breached'],
                    $stats['escalated'],
                    $stats['breach_rate'],
                    $stats['escalation_rate']
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
