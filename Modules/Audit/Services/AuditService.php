<?php

namespace Modules\Audit\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    /**
     * Log user action to audit trail
     */
    public function log(string $action, string $description, $auditable = null, $user = null): AuditLog
    {
        $userId = $user ? $user->id : (Auth::id() ?: null);
        
        // Ensure auditable is a proper model instance, not a collection
        $auditableId = null;
        $auditableType = null;
        
        if ($auditable && !is_iterable($auditable)) {
            $auditableId = $auditable->id ?? null;
            $auditableType = get_class($auditable);
        }
        
        return AuditLog::create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
        ]);
    }

    /**
     * Get paginated audit activities
     */
    public function getPaginatedActivities(int $perPage = 50, ?string $search = '', ?string $userFilter = '', ?string $actionFilter = '')
    {
        $query = AuditLog::with(['user', 'auditable'])
            ->orderBy('created_at', 'desc');

        // Apply search filter
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'LIKE', "%{$search}%");
                  })
                  ->orWhere('action', 'LIKE', "%{$search}%")
                  ->orWhere('ip_address', 'LIKE', "%{$search}%");
            });
        }

        // Apply user filter
        if (!empty($userFilter)) {
            $query->whereHas('user', function ($userQuery) use ($userFilter) {
                $userQuery->where('name', 'LIKE', "%{$userFilter}%");
            });
        }

        // Apply action filter
        if (!empty($actionFilter)) {
            $query->where('action', 'LIKE', "%{$actionFilter}%");
        }

        $paginatedLogs = $query->paginate($perPage);

        // Transform the items while preserving pagination
        $paginatedLogs->getCollection()->transform(function ($log) {
            return [
                'id' => $log->id,
                'action' => $log->action,
                'description' => $log->description,
                'user_id' => $log->user_id,
                'user' => $log->user ? $log->user->name : 'Unknown User',
                'user_type' => $log->user ? $log->user->user_type : 'unknown',
                'ip_address' => $log->ip_address,
                'timestamp' => $log->created_at,
                'auditable_type' => $log->auditable_type,
                'auditable_id' => $log->auditable_id,
            ];
        });

        return $paginatedLogs;
    }

    /**
     * Get recent audit activities
     */
    public function getRecentActivities(int $limit = 50): array
    {
        return AuditLog::with(['user', 'auditable'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'description' => $log->description,
                    'user' => $log->user ? $log->user->name : 'Unknown User',
                    'user_type' => $log->user ? $log->user->user_type : 'unknown',
                    'ip_address' => $log->ip_address,
                    'timestamp' => $log->created_at,
                    'auditable_type' => $log->auditable_type,
                    'auditable_id' => $log->auditable_id,
                ];
            })
            ->toArray();
    }

    /**
     * Get audit activities for specific date range
     */
    public function getActivitiesByDateRange(string $startDate, string $endDate): array
    {
        return AuditLog::with(['user'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'action' => $log->action,
                    'description' => $log->description,
                    'user' => $log->user ? $log->user->name : 'Unknown User',
                    'user_type' => $log->user ? $log->user->user_type : 'unknown',
                    'ip_address' => $log->ip_address,
                    'timestamp' => $log->created_at,
                ];
            })
            ->toArray();
    }
}
