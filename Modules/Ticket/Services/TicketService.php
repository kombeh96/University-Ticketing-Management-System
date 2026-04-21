<?php

namespace Modules\Ticket\Services;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketReply;
use Modules\Ticket\Models\TicketAttachment;
use Modules\Ticket\Models\TicketNotification;
use Modules\Ticket\Repositories\TicketRepository;
use Modules\Ticket\Repositories\TicketCategoryRepository;
use Modules\Department\Repositories\DepartmentRepository;
use Modules\Auth\Repositories\UserRepository;
use Modules\Auth\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class TicketService
{
    protected $ticketRepository;
    protected $categoryRepository;
    protected $departmentRepository;
    protected $userRepository;

    public function __construct(
        TicketRepository $ticketRepository,
        TicketCategoryRepository $categoryRepository,
        DepartmentRepository $departmentRepository,
        UserRepository $userRepository
    ) {
        $this->ticketRepository = $ticketRepository;
        $this->categoryRepository = $categoryRepository;
        $this->departmentRepository = $departmentRepository;
        $this->userRepository = $userRepository;
    }

    public function createTicket(array $data, array $attachments = []): Ticket
    {
        return DB::transaction(function () use ($data, $attachments) {
            // Set default status to open if not provided
            if (!isset($data['status'])) {
                $data['status'] = 'open';
            }

            // Auto-assign department based on category
            if (isset($data['category_id'])) {
                $category = $this->categoryRepository->find($data['category_id']);
                if ($category) {
                    $data['department_id'] = $category->department_id;
                }
            }

            $ticket = $this->ticketRepository->create($data);

            // Set due date based on SLA rules
            $this->setDueDate($ticket);

            // Handle attachments
            foreach ($attachments as $file) {
                $this->addAttachment($ticket, $file);
            }

            // Send notification to department director/manager
            $this->notifyDepartmentDirector($ticket);

            // Auto-assign ticket if possible (only if status is still open)
            if ($ticket->status === 'open') {
                $this->autoAssignTicket($ticket);
            }

            return $ticket;
        });
    }

    public function updateTicket(int $ticketId, array $data): Ticket
    {
        return DB::transaction(function () use ($ticketId, $data) {
            $ticket = $this->ticketRepository->update($ticketId, $data);

            // Update due date if priority or category changed
            if (isset($data['priority']) || isset($data['category_id'])) {
                $this->setDueDate($ticket);
            }

            return $ticket;
        });
    }

    public function assignTicket(int $ticketId, int $assignedTo): bool
    {
        return DB::transaction(function () use ($ticketId, $assignedTo) {
            $ticket = $this->ticketRepository->find($ticketId);
            $user = $this->userRepository->find($assignedTo);

            if (!$ticket || !$user) {
                return false;
            }

            $this->ticketRepository->update($ticketId, [
                'assigned_to' => $assignedTo,
                'status' => 'assigned'
            ]);

            // Send notification to assigned user
            $this->notifyAssignment($ticket, $user);

            return true;
        });
    }

    public function updateStatus(int $ticketId, string $status, array $data = []): bool
    {
        return DB::transaction(function () use ($ticketId, $status, $data) {
            $ticket = $this->ticketRepository->find($ticketId);
            
            if (!$ticket) {
                return false;
            }

            $updateData = array_merge($data, ['status' => $status]);

            // Set resolved timestamp
            if ($status === 'resolved') {
                $updateData['resolved_at'] = now();
            }

            $this->ticketRepository->update($ticketId, $updateData);

            // Send notifications
            if ($status === 'resolved') {
                $this->sendStatusChangeNotification($ticket, $ticket->status, $status);
            }

            return true;
        });
    }

    public function addReply(int $ticketId, int $userId, string $message, bool $isInternal = false): TicketReply
    {
        return DB::transaction(function () use ($ticketId, $userId, $message, $isInternal) {
            $reply = $this->ticketRepository->createReply([
                'ticket_id' => $ticketId,
                'user_id' => $userId,
                'message' => $message,
                'is_internal_note' => $isInternal,
            ]);

            // Update ticket status if customer replies
            $ticket = $this->ticketRepository->find($ticketId);
            $user = $this->userRepository->find($userId);

            if ($ticket->user_id === $userId && in_array($ticket->status, ['resolved', 'closed'])) {
                $this->ticketRepository->update($ticketId, ['status' => 'open']);
            }

            // Send notifications
            $this->notifyReply($ticket, $reply, $user);

            return $reply;
        });
    }

    public function addAttachment(Ticket $ticket, UploadedFile $file, int $userId = null): TicketAttachment
    {
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('tickets/' . $ticket->id, $filename, 'public');

        return $this->ticketRepository->createAttachment([
            'ticket_id' => $ticket->id,
            'user_id' => $userId ?? auth()->id(),
            'filename' => $filename,
            'original_filename' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'file_path' => $path,
        ]);
    }

    public function deleteAttachment(int $attachmentId): bool
    {
        $attachment = $this->ticketRepository->findAttachment($attachmentId);
        
        if (!$attachment) {
            return false;
        }

        // Delete file from storage
        Storage::disk('public')->delete($attachment->file_path);

        // Delete database record
        return $this->ticketRepository->deleteAttachment($attachmentId);
    }

    public function getTickets(array $filters = [], int $perPage = 10)
    {
        return $this->ticketRepository->getFiltered($filters, $perPage);
    }

    public function getTicketByNumber(string $ticketNumber): ?Ticket
    {
        return $this->ticketRepository->findByNumber($ticketNumber);
    }

    public function getUserTickets(int $userId, array $filters = [], int $perPage = 10)
    {
        return $this->ticketRepository->getUserTickets($userId, $filters, $perPage);
    }

    public function getAssignedTickets(int $userId, array $filters = [], int $perPage = 10)
    {
        return $this->ticketRepository->getAssignedTickets($userId, $filters, $perPage);
    }

    public function getDepartmentTickets(int $departmentId, array $filters = [], int $perPage = 10)
    {
        return $this->ticketRepository->getDepartmentTickets($departmentId, $filters, $perPage);
    }

    public function getTicketStats(array $filters = []): array
    {
        return $this->ticketRepository->getStats($filters);
    }

    public function getOverdueTickets(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->ticketRepository->getOverdueTickets();
    }

    protected function setDueDate(Ticket $ticket): void
    {
        // This would integrate with SLA module
        // For now, set basic due dates based on priority
        $hours = [
            'low' => 72,      // 3 days
            'medium' => 24,    // 1 day
            'high' => 8,       // 8 hours
            'urgent' => 2,      // 2 hours
        ];

        $dueHours = $hours[$ticket->priority] ?? 24;
        $ticket->due_date = now()->addHours($dueHours);
        $ticket->save();
    }

    protected function autoAssignTicket(Ticket $ticket): void
    {
        // Auto-assign to department manager or available support staff
        $department = $this->departmentRepository->find($ticket->department_id);
        
        if ($department && $department->manager_id) {
            $this->ticketRepository->update($ticket->id, [
                'assigned_to' => $department->manager_id,
                'status' => 'assigned'
            ]);
        }
    }

    protected function notifyAssignment(Ticket $ticket, $user): void
    {
        TicketNotification::create([
            'user_id' => $user->id,
            'ticket_id' => $ticket->id,
            'type' => 'assignment',
            'title' => 'Ticket Assigned to You',
            'message' => "Ticket #{$ticket->ticket_number} has been assigned to you. Please review and take appropriate action.",
            'data' => [
                'ticket_number' => $ticket->ticket_number,
                'title' => $ticket->title,
                'priority' => $ticket->priority,
                'department' => $ticket->department->name,
                'assigned_by' => auth()->user()->name ?? 'System',
            ],
        ]);
    }

    protected function notifyStatusChange(Ticket $ticket, string $status): void
    {
        // Implementation would send notification
        // This would integrate with Laravel Notifications
    }

    protected function notifyReply(Ticket $ticket, TicketReply $reply, $user): void
    {
        // Implementation would send notification
        // This would integrate with Laravel Notifications
    }

    public function sendReplyNotifications(Ticket $ticket, TicketReply $reply, bool $isInternalNote = false): void
    {
        // Don't send notifications for internal notes
        if ($isInternalNote) {
            return;
        }

        // Notify ticket creator if reply is from staff
        if ($reply->user_id !== $ticket->user_id) {
            TicketNotification::create([
                'user_id' => $ticket->user_id,
                'ticket_id' => $ticket->id,
                'type' => 'reply',
                'title' => 'New Reply to Ticket #' . $ticket->ticket_number,
                'message' => $reply->user->name . ' replied to your ticket: ' . $ticket->title,
                'data' => [
                    'reply_id' => $reply->id,
                    'replyer_name' => $reply->user->name,
                    'ticket_number' => $ticket->ticket_number,
                ],
            ]);
        }

        // Notify assigned staff if reply is from customer
        if ($reply->user_id === $ticket->user_id && $ticket->assigned_to) {
            TicketNotification::create([
                'user_id' => $ticket->assigned_to,
                'ticket_id' => $ticket->id,
                'type' => 'reply',
                'title' => 'Customer Reply to Ticket #' . $ticket->ticket_number,
                'message' => $reply->user->name . ' replied to assigned ticket: ' . $ticket->title,
                'data' => [
                    'reply_id' => $reply->id,
                    'customer_name' => $reply->user->name,
                    'ticket_number' => $ticket->ticket_number,
                ],
            ]);
        }
    }

    public function sendStatusChangeNotification(Ticket $ticket, string $oldStatus, string $newStatus): void
    {
        // Notify ticket creator
        TicketNotification::create([
            'user_id' => $ticket->user_id,
            'ticket_id' => $ticket->id,
            'type' => 'status_change',
            'title' => 'Ticket Status Updated',
            'message' => 'Ticket #' . $ticket->ticket_number . ' status changed from ' . ucfirst($oldStatus) . ' to ' . ucfirst($newStatus),
            'data' => [
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'ticket_number' => $ticket->ticket_number,
            ],
        ]);

        // Notify assigned staff if different from creator
        if ($ticket->assigned_to && $ticket->assigned_to !== $ticket->user_id) {
            TicketNotification::create([
                'user_id' => $ticket->assigned_to,
                'ticket_id' => $ticket->id,
                'type' => 'status_change',
                'title' => 'Assigned Ticket Status Updated',
                'message' => 'Ticket #' . $ticket->ticket_number . ' status changed to ' . ucfirst($newStatus),
                'data' => [
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'ticket_number' => $ticket->ticket_number,
                ],
            ]);
        }
    }

    public function sendAssignmentNotification(Ticket $ticket, $assignedTo): void
    {
        $user = $this->userRepository->find($assignedTo);
        if (!$user) return;

        TicketNotification::create([
            'user_id' => $assignedTo,
            'ticket_id' => $ticket->id,
            'type' => 'assignment',
            'title' => 'New Ticket Assignment',
            'message' => 'You have been assigned to ticket #' . $ticket->ticket_number . ': ' . $ticket->title,
            'data' => [
                'assigned_by' => auth()->user()->name,
                'ticket_number' => $ticket->ticket_number,
                'priority' => $ticket->priority,
            ],
        ]);
    }

    /**
     * Notify department director/manager about new ticket
     */
    public function notifyDepartmentDirector(Ticket $ticket): void
    {
        if (!$ticket->department) {
            return;
        }

        $departmentName = $ticket->department->name;
        $director = User::findDepartmentDirector($departmentName);

        if (!$director) {
            // If no director found, try to find any active manager
            $director = User::where('department', $departmentName)
                           ->where(function($query) {
                               $query->where('user_type', 'director')
                                     ->orWhere('user_type', 'faculty')
                                     ->orWhere('user_type', 'admin');
                           })
                           ->where('employment_status', 'active')
                           ->where('is_active', true)
                           ->first();
        }

        if ($director) {
            TicketNotification::create([
                'user_id' => $director->id,
                'ticket_id' => $ticket->id,
                'type' => 'new_ticket',
                'title' => 'New Ticket in Your Department',
                'message' => 'A new ticket #' . $ticket->ticket_number . ' has been created in the ' . $departmentName . ' department and requires your attention for assignment.',
                'data' => [
                    'ticket_number' => $ticket->ticket_number,
                    'title' => $ticket->title,
                    'priority' => $ticket->priority,
                    'department' => $departmentName,
                    'created_by' => $ticket->user ? $ticket->user->name : 'Unknown',
                    'requires_assignment' => true,
                ],
            ]);
        }
    }

    /**
     * Get available staff for department assignment
     */
    public function getDepartmentStaffForAssignment(string $department): array
    {
        $staff = User::findDepartmentStaff($department);
        
        return $staff->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'position' => $user->position,
                'user_type' => $user->user_type_label,
            ];
        })->toArray();
    }
}
