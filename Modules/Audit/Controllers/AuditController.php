<?php

namespace Modules\Audit\Controllers;

use App\Http\Controllers\Controller;
use Modules\Audit\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuditController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
        $this->middleware('auth');
    }

    /**
     * Get recent audit activities for dashboard
     */
    public function getRecentActivities(Request $request): JsonResponse
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:100'
        ]);

        $limit = $request->get('limit', 20);
        $activities = $this->auditService->getRecentActivities($limit);

        return response()->json([
            'success' => true,
            'activities' => $activities,
        ]);
    }

    /**
     * Get audit activities by date range
     */
    public function getActivitiesByDateRange(Request $request): JsonResponse
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);

        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $activities = $this->auditService->getActivitiesByDateRange($startDate, $endDate);

        return response()->json([
            'success' => true,
            'activities' => $activities,
        ]);
    }
}
