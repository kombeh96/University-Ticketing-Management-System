<?php

namespace Modules\ActivityLog\Controllers;

use App\Http\Controllers\Controller;
use Modules\ActivityLog\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ActivityLogController extends Controller
{
    protected $activityLogService;

    public function __construct(ActivityLogService $activityLogService)
    {
        $this->activityLogService = $activityLogService;
        $this->middleware('auth');
        $this->middleware('permission:view-activity-logs');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['user_id', 'action', 'subject_type', 'subject_id', 'date_from', 'date_to', 'search']);
        $activityLogs = $this->activityLogService->getActivityLogs($filters);
        $stats = $this->activityLogService->getActivityStats($filters);

        return view('activitylog::index', compact('activityLogs', 'filters', 'stats'));
    }

    public function show(Request $request, int $id)
    {
        $activityLog = $this->activityLogService->activityLogRepository->find($id);
        
        if (!$activityLog) {
            abort(404);
        }

        return view('activitylog::show', compact('activityLog'));
    }

    public function userActivity(Request $request, int $userId)
    {
        $filters = $request->only(['action', 'date_from', 'date_to', 'search']);
        $filters['user_id'] = $userId;
        
        $activityLogs = $this->activityLogService->getUserActivity($userId, $filters);
        $stats = $this->activityLogService->getActivityStats($filters);

        return view('activitylog::user-activity', compact('activityLogs', 'userId', 'filters', 'stats'));
    }

    public function ticketActivity(Request $request, int $ticketId)
    {
        $filters = $request->only(['action', 'date_from', 'date_to', 'search']);
        $filters['subject_type'] = 'Modules\\Ticket\\Models\\Ticket';
        $filters['subject_id'] = $ticketId;
        
        $activityLogs = $this->activityLogService->getSubjectActivity(
            'Modules\\Ticket\\Models\\Ticket',
            $ticketId,
            $filters
        );

        return view('activitylog::ticket-activity', compact('activityLogs', 'ticketId', 'filters'));
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2'
        ]);

        $activityLogs = $this->activityLogService->searchActivity($request->term);

        return response()->json([
            'success' => true,
            'activity_logs' => $activityLogs,
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $filters = $request->only(['user_id', 'action', 'date_from', 'date_to']);
        $stats = $this->activityLogService->getActivityStats($filters);

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    public function export(Request $request): JsonResponse
    {
        $request->validate([
            'format' => 'required|in:csv,xlsx',
            'date_from' => 'required|date',
            'date_to' => 'required|date|after_or_equal:date_from'
        ]);

        $filters = $request->only(['user_id', 'action', 'date_from', 'date_to']);
        $activityLogs = $this->activityLogService->getActivityLogs($filters);

        // This would implement actual export functionality
        // For now, return a success response
        
        return response()->json([
            'success' => true,
            'message' => 'Export functionality would be implemented here',
            'count' => $activityLogs->total(),
        ]);
    }

    public function delete(Request $request, int $id): JsonResponse
    {
        if (!auth()->user()->hasPermission('manage-activity-logs')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to delete activity logs'
            ], 403);
        }

        $success = $this->activityLogService->deleteActivityLog($id);

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Activity log deleted successfully' : 'Failed to delete activity log'
        ]);
    }

    public function cleanup(Request $request): JsonResponse
    {
        if (!auth()->user()->hasPermission('manage-activity-logs')) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to cleanup activity logs'
            ], 403);
        }

        $request->validate([
            'days_old' => 'required|integer|min:1|max:365'
        ]);

        $success = $this->activityLogService->deleteOldActivityLogs($request->days_old);

        return response()->json([
            'success' => $success,
            'message' => $success 
                ? "Activity logs older than {$request->days_old} days deleted successfully"
                : 'Failed to cleanup activity logs'
        ]);
    }
}
