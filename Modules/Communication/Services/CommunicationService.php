<?php

namespace Modules\Communication\Services;

use Modules\Communication\Repositories\NotificationRepository;
use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketReply;
use Modules\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class CommunicationService
{
    protected $notificationRepository;

    public function __construct(NotificationRepository $notificationRepository)
    {
        $this->notificationRepository = $notificationRepository;
    }

    public function sendTicketCreatedNotification(Ticket $ticket): void
    {
        $recipients = $this->getDepartmentStaff($ticket->department_id);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'New Ticket Created',
                'message' => "A new ticket #{$ticket->ticket_number} has been created: {$ticket->title}",
                'type' => 'ticket_created',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'title' => $ticket->title,
                ],
                'is_read' => false,
            ]);
        }
    }

    public function sendTicketAssignedNotification(Ticket $ticket, User $assignedTo): void
    {
        $this->notificationRepository->create([
            'user_id' => $assignedTo->id,
            'title' => 'Ticket Assigned',
            'message' => "Ticket #{$ticket->ticket_number} has been assigned to you: {$ticket->title}",
            'type' => 'ticket_assigned',
            'data' => [
                'ticket_id' => $ticket->id,
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->title,
                'assigned_by' => auth()->user()->name,
            ],
            'is_read' => false,
        ]);
    }

    public function sendTicketStatusChangedNotification(Ticket $ticket, string $oldStatus, string $newStatus): void
    {
        $recipients = $this->getTicketNotificationRecipients($ticket);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'Ticket Status Updated',
                'message' => "Ticket #{$ticket->ticket_number} status changed from {$oldStatus} to {$newStatus}",
                'type' => 'ticket_status_changed',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'updated_by' => auth()->user()->name,
                ],
                'is_read' => false,
            ]);
        }
    }

    public function sendTicketReplyNotification(Ticket $ticket, TicketReply $reply): void
    {
        $recipients = $this->getTicketNotificationRecipients($ticket);
        
        // Don't notify the person who replied
        $recipients = $recipients->where('id', '!=', $reply->user_id);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'New Reply',
                'message' => "New reply added to ticket #{$ticket->ticket_number}: {$ticket->title}",
                'type' => 'ticket_reply',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'reply_id' => $reply->id,
                    'replied_by' => $reply->user->name,
                ],
                'is_read' => false,
            ]);
        }
    }

    public function sendTicketResolvedNotification(Ticket $ticket): void
    {
        $recipients = $this->getTicketNotificationRecipients($ticket);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'Ticket Resolved',
                'message' => "Ticket #{$ticket->ticket_number} has been marked as resolved",
                'type' => 'ticket_resolved',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'resolved_by' => auth()->user()->name,
                    'resolution_notes' => $ticket->resolution_notes,
                ],
                'is_read' => false,
            ]);
        }
    }

    public function sendOverdueTicketNotification(Ticket $ticket): void
    {
        $recipients = $this->getDepartmentManagers($ticket->department_id);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'Overdue Ticket Alert',
                'message' => "Ticket #{$ticket->ticket_number} is overdue and requires attention",
                'type' => 'ticket_overdue',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'due_date' => $ticket->due_date,
                    'priority' => $ticket->priority,
                ],
                'is_read' => false,
            ]);
        }
    }

    public function sendSLABreachNotification(Ticket $ticket): void
    {
        $recipients = $this->getDepartmentManagers($ticket->department_id);
        
        foreach ($recipients as $user) {
            $this->notificationRepository->create([
                'user_id' => $user->id,
                'title' => 'SLA Breach Alert',
                'message' => "Ticket #{$ticket->ticket_number} has breached SLA requirements",
                'type' => 'sla_breach',
                'data' => [
                    'ticket_id' => $ticket->id,
                    'ticket_number' => $ticket->ticket_number,
                    'sla_breach_type' => 'response_time', // or 'resolution_time'
                ],
                'is_read' => false,
            ]);
        }
    }

    public function markAsRead(int $notificationId, int $userId): bool
    {
        return $this->notificationRepository->markAsRead($notificationId, $userId);
    }

    public function markAllAsRead(int $userId): bool
    {
        return $this->notificationRepository->markAllAsRead($userId);
    }

    public function getUserNotifications(int $userId, int $limit = 20)
    {
        return $this->notificationRepository->getUserNotifications($userId, $limit);
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->notificationRepository->getUnreadCount($userId);
    }

    public function deleteNotification(int $notificationId, int $userId): bool
    {
        return $this->notificationRepository->deleteForUser($notificationId, $userId);
    }

    public function deleteAllNotifications(int $userId): bool
    {
        return $this->notificationRepository->deleteAllForUser($userId);
    }

    protected function getTicketNotificationRecipients(Ticket $ticket): \Illuminate\Support\Collection
    {
        $recipients = collect();
        
        // Add ticket creator
        $recipients->push($ticket->user);
        
        // Add assigned user
        if ($ticket->assignedTo) {
            $recipients->push($ticket->assignedTo);
        }
        
        // Add department manager
        if ($ticket->department && $ticket->department->manager) {
            $recipients->push($ticket->department->manager);
        }
        
        // Remove duplicates and current user
        return $recipients->unique('id')->where('id', '!=', auth()->id());
    }

    protected function getDepartmentStaff(int $departmentId): \Illuminate\Database\Eloquent\Collection
    {
        return User::where('department_id', $departmentId)
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['department_manager', 'support_officer', 'staff']);
            })
            ->get();
    }

    protected function getDepartmentManagers(int $departmentId): \Illuminate\Database\Eloquent\Collection
    {
        return User::where('department_id', $departmentId)
            ->whereHas('roles', function ($query) {
                $query->where('name', 'department_manager');
            })
            ->get();
    }
}
