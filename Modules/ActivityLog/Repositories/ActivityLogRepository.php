<?php

namespace Modules\ActivityLog\Repositories;

use Modules\ActivityLog\Models\ActivityLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ActivityLogRepository
{
    protected $model;

    public function __construct(ActivityLog $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->with(['user', 'subject'])->orderBy('created_at', 'desc')->get();
    }

    public function find(int $id): ?ActivityLog
    {
        return $this->model->with(['user', 'subject'])->find($id);
    }

    public function create(array $data): ActivityLog
    {
        return $this->model->create($data);
    }

    public function delete(int $id): bool
    {
        return $this->model->destroy($id);
    }

    public function getFiltered(array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'subject']);

        // Apply filters
        if (isset($filters['user_id'])) {
            $query->byUser($filters['user_id']);
        }

        if (isset($filters['action'])) {
            $query->byAction($filters['action']);
        }

        if (isset($filters['subject_type']) && isset($filters['subject_id'])) {
            $query->bySubject($filters['subject_type'], $filters['subject_id']);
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
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%")
                             ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    public function getUserActivity(int $userId, array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        $filters['user_id'] = $userId;
        return $this->getFiltered($filters, $perPage);
    }

    public function getSubjectActivity(string $subjectType, int $subjectId, array $filters = [], int $perPage = 50): LengthAwarePaginator
    {
        $filters['subject_type'] = $subjectType;
        $filters['subject_id'] = $subjectId;
        return $this->getFiltered($filters, $perPage);
    }

    public function getRecent(int $limit = 20): Collection
    {
        return $this->model->with(['user', 'subject'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getStats(array $filters = []): array
    {
        $query = $this->model;

        // Apply same filters as getFiltered
        if (isset($filters['user_id'])) {
            $query = $query->byUser($filters['user_id']);
        }

        if (isset($filters['date_from'])) {
            $query = $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query = $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return [
            'total' => $query->count(),
            'by_action' => $query->selectRaw('action, count(*) as count')
                ->groupBy('action')
                ->pluck('count', 'action')
                ->toArray(),
            'by_user' => $query->selectRaw('user_id, count(*) as count')
                ->with('user')
                ->groupBy('user_id')
                ->orderByDesc('count')
                ->limit(10)
                ->get()
                ->map(function ($item) {
                    return [
                        'user' => $item->user,
                        'count' => $item->count,
                    ];
                })
                ->toArray(),
        ];
    }

    public function search(string $term, int $perPage = 50): LengthAwarePaginator
    {
        $filters['search'] = $term;
        return $this->getFiltered($filters, $perPage);
    }

    public function deleteOld(int $daysOld = 90): bool
    {
        return $this->model->where('created_at', '<', now()->subDays($daysOld))->delete();
    }

    public function getActivityByDateRange(string $startDate, string $endDate): Collection
    {
        return $this->model->with(['user', 'subject'])
            ->inDateRange($startDate, $endDate)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getActivityByAction(string $action, int $limit = 100): Collection
    {
        return $this->model->with(['user', 'subject'])
            ->byAction($action)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
