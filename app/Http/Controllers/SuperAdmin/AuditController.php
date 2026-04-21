<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        // Get search parameters
        $search = $request->get('search', '');
        $userFilter = $request->get('user', '');
        $actionFilter = $request->get('action', '');

        // Get real audit data from the database with pagination and filters
        try {
            $auditService = app(\Modules\Audit\Services\AuditService::class);
            $auditLogs = $auditService->getPaginatedActivities(15, $search, $userFilter, $actionFilter); // 15 per page with filters
        } catch (Exception $e) {
            $auditLogs = \Illuminate\Pagination\LengthAwarePaginator::make([], 0, 15);
        }

        return view('superadmin.audit.index', compact('auditLogs', 'search', 'userFilter', 'actionFilter'));
    }
}
