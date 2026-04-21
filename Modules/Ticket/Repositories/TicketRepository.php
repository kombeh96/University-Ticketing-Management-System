<?php

namespace Modules\Ticket\Repositories;

use Modules\Ticket\Models\Ticket;
use Modules\Ticket\Models\TicketReply;
use Modules\Ticket\Models\TicketAttachment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TicketRepository
{
    protected $model;

    public function __construct(Ticket $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with(['user', 'department', 'category', 'assignedTo'])->get();
    }

    public function find(int $id): ?Ticket
    {
        return $this->model->with(['user', 'department', 'category', 'assignedTo', 'replies.user', 'attachments'])->find($id);
    }

    public function findByNumber(string $ticketNumber): ?Ticket
    {
        return $this->model->with(['user', 'department', 'category', 'assignedTo', 'replies.user', 'attachments'])
            ->where('ticket_number', $ticketNumber)
            ->first();
    }

    public function create(array $data): Ticket
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Ticket
    {
        $ticket = $this->find($id);
        $ticket->update($data);
        return $ticket;
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getFiltered(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'department', 'category', 'assignedTo']);

        // Apply filters
        if (isset($filters['status'])) {
            $query->byStatus($filters['status']);
        }

        if (isset($filters['priority'])) {
            $query->byPriority($filters['priority']);
        }

        if (isset($filters['department_id'])) {
            $query->inDepartment($filters['department_id']);
        }

        if (isset($filters['assigned_to'])) {
            $query->assignedTo($filters['assigned_to']);
        }

        if (isset($filters['user_id'])) {
            $query->forUser($filters['user_id']);
        }

        if (isset($filters['assigned_or_created'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('assigned_to', $filters['assigned_or_created'])
                  ->orWhere('user_id', $filters['assigned_or_created']);
            });
        }

        if (isset($filters['department_director'])) {
            $query->where(function ($q) use ($filters) {
                // Get the director's department and filter tickets by that department
                $director = \Modules\Auth\Models\User::find($filters['department_director']);
                if ($director && $director->department) {
                    // Find the department by name to get its ID
                    $department = \Modules\Department\Models\Department::where('name', $director->department)->first();
                    if ($department) {
                        $q->where('department_id', $department->id);
                    }
                }
            });
        }

        if (isset($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getUserTickets(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $filters['user_id'] = $userId;
        return $this->getFiltered($filters, $perPage);
    }

    public function getAssignedTickets(int $userId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $filters['assigned_to'] = $userId;
        return $this->getFiltered($filters, $perPage);
    }

    public function getDepartmentTickets(int $departmentId, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $filters['department_id'] = $departmentId;
        return $this->getFiltered($filters, $perPage);
    }

    public function getStats(array $filters = []): array
    {
        $query = $this->model;

        // Apply same filters as getFiltered
        if (isset($filters['department_id'])) {
            $query = $query->inDepartment($filters['department_id']);
        }

        if (isset($filters['date_from'])) {
            $query = $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query = $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return [
            'total' => $query->count(),
            'open' => $query->clone()->byStatus('open')->count(),
            'assigned' => $query->clone()->byStatus('assigned')->count(),
            'in_progress' => $query->clone()->byStatus('in_progress')->count(),
            'pending' => $query->clone()->byStatus('pending')->count(),
            'resolved' => $query->clone()->byStatus('resolved')->count(),
            'closed' => $query->clone()->byStatus('closed')->count(),
            'overdue' => $query->clone()->overdue()->count(),
        ];
    }

    public function getOverdueTickets(): Collection
    {
        return $this->model->overdue()
            ->with(['user', 'department', 'category', 'assignedTo'])
            ->orderBy('due_date', 'asc')
            ->get();
    }

    public function createReply(array $data): TicketReply
    {
        return TicketReply::create($data);
    }

    public function createAttachment(array $data): TicketAttachment
    {
        return TicketAttachment::create($data);
    }

    public function findAttachment(int $id): ?TicketAttachment
    {
        return TicketAttachment::find($id);
    }

    public function deleteAttachment(int $id): bool
    {
        return TicketAttachment::destroy($id);
    }

    public function getTicketsByCategory(int $categoryId): Collection
    {
        return $this->model->where('category_id', $categoryId)
            ->with(['user', 'assignedTo'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getRecentTickets(int $limit = 10): Collection
    {
        return $this->model->with(['user', 'department', 'assignedTo'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getRecentReplies(int $limit = 10): Collection
    {
        return $this->model->with(['user', 'ticket'])
            ->whereHas('ticket')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getTicketsByPriority(string $priority): Collection
    {
        return $this->model->byPriority($priority)
            ->with(['user', 'department', 'assignedTo'])
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
