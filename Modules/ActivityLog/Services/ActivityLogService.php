<?php

namespace Modules\ActivityLog\Services;

use Modules\ActivityLog\Models\ActivityLog;
use Modules\ActivityLog\Repositories\ActivityLogRepository;
use Illuminate\Support\Facades\Request;

class ActivityLogService
{
    protected $activityLogRepository;

    public function __construct(ActivityLogRepository $activityLogRepository)
    {
        $this->activityLogRepository = $activityLogRepository;
    }

    public function log(string $action, string $description, $subject = null, array $properties = []): ActivityLog
    {
        $data = [
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id' => $subject ? $subject->id : null,
            'description' => $description,
            'properties' => $properties,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ];

        return $this->activityLogRepository->create($data);
    }

    public function logTicketCreated($ticket): ActivityLog
    {
        return $this->log(
            'created',
            "Created ticket #{$ticket->ticket_number}: {$ticket->title}",
            $ticket,
            [
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->title,
                'priority' => $ticket->priority,
                'category' => $ticket->category->name ?? null,
            ]
        );
    }

    public function logTicketUpdated($ticket, array $changes): ActivityLog
    {
        return $this->log(
            'updated',
            "Updated ticket #{$ticket->ticket_number}: {$ticket->title}",
            $ticket,
            array_merge([
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->title,
            ], $changes)
        );
    }

    public function logTicketAssigned($ticket, $assignedTo): ActivityLog
    {
        return $this->log(
            'assigned',
            "Assigned ticket #{$ticket->ticket_number} to {$assignedTo->name}",
            $ticket,
            [
                'ticket_number' => $ticket->ticket_number,
                'assigned_to' => $assignedTo->id,
                'assigned_to_name' => $assignedTo->name,
            ]
        );
    }

    public function logTicketStatusChanged($ticket, string $oldStatus, string $newStatus): ActivityLog
    {
        return $this->log(
            'status_changed',
            "Changed ticket #{$ticket->ticket_number} status from {$oldStatus} to {$newStatus}",
            $ticket,
            [
                'ticket_number' => $ticket->ticket_number,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]
        );
    }

    public function logTicketDeleted($ticket): ActivityLog
    {
        return $this->log(
            'deleted',
            "Deleted ticket #{$ticket->ticket_number}: {$ticket->title}",
            null,
            [
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->title,
            ]
        );
    }

    public function logUserLogin($user): ActivityLog
    {
        return $this->log(
            'login',
            "User {$user->name} logged in",
            $user,
            [
                'email' => $user->email,
            ]
        );
    }

    public function logUserLogout($user): ActivityLog
    {
        return $this->log(
            'logout',
            "User {$user->name} logged out",
            $user,
            [
                'email' => $user->email,
            ]
        );
    }

    public function logUserCreated($user): ActivityLog
    {
        return $this->log(
            'created',
            "Created user account for {$user->name}",
            $user,
            [
                'name' => $user->name,
                'email' => $user->email,
                'roles' => $user->roles->pluck('name')->toArray(),
            ]
        );
    }

    public function logUserUpdated($user, array $changes): ActivityLog
    {
        return $this->log(
            'updated',
            "Updated user profile for {$user->name}",
            $user,
            array_merge([
                'name' => $user->name,
                'email' => $user->email,
            ], $changes)
        );
    }

    public function logUserDeleted($user): ActivityLog
    {
        return $this->log(
            'deleted',
            "Deleted user account: {$user->name}",
            null,
            [
                'name' => $user->name,
                'email' => $user->email,
            ]
        );
    }

    public function logDepartmentCreated($department): ActivityLog
    {
        return $this->log(
            'created',
            "Created department: {$department->name}",
            $department,
            [
                'name' => $department->name,
                'code' => $department->code,
            ]
        );
    }

    public function logDepartmentUpdated($department, array $changes): ActivityLog
    {
        return $this->log(
            'updated',
            "Updated department: {$department->name}",
            $department,
            array_merge([
                'name' => $department->name,
                'code' => $department->code,
            ], $changes)
        );
    }

    public function logDepartmentDeleted($department): ActivityLog
    {
        return $this->log(
            'deleted',
            "Deleted department: {$department->name}",
            null,
            [
                'name' => $department->name,
                'code' => $department->code,
            ]
        );
    }

    public function getActivityLogs(array $filters = [], int $perPage = 50)
    {
        return $this->activityLogRepository->getFiltered($filters, $perPage);
    }

    public function getUserActivity(int $userId, array $filters = [], int $perPage = 50)
    {
        return $this->activityLogRepository->getUserActivity($userId, $filters, $perPage);
    }

    public function getSubjectActivity(string $subjectType, int $subjectId, array $filters = [], int $perPage = 50)
    {
        return $this->activityLogRepository->getSubjectActivity($subjectType, $subjectId, $filters, $perPage);
    }

    public function getRecentActivity(int $limit = 20)
    {
        return $this->activityLogRepository->getRecent($limit);
    }

    public function getActivityStats(array $filters = []): array
    {
        return $this->activityLogRepository->getStats($filters);
    }

    public function searchActivity(string $term, int $perPage = 50)
    {
        return $this->activityLogRepository->search($term, $perPage);
    }

    public function deleteActivityLog(int $logId): bool
    {
        return $this->activityLogRepository->delete($logId);
    }

    public function deleteOldActivityLogs(int $daysOld = 90): bool
    {
        return $this->activityLogRepository->deleteOld($daysOld);
    }
}
