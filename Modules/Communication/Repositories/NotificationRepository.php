<?php

namespace Modules\Communication\Repositories;

use Modules\Communication\Models\Notification;
use Illuminate\Database\Eloquent\Collection;

class NotificationRepository
{
    protected $model;

    public function __construct(Notification $model)
    {
        $this->model = $model;
    }

    public function create(array $data): Notification
    {
        return $this->model->create($data);
    }

    public function find(int $id): ?Notification
    {
        return $this->model->find($id);
    }

    public function getUserNotifications(int $userId, int $limit = 20): Collection
    {
        return $this->model->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function getUnreadNotifications(int $userId): Collection
    {
        return $this->model->where('user_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUnreadCount(int $userId): int
    {
        return $this->model->where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function markAsRead(int $notificationId, int $userId): bool
    {
        return $this->model->where('id', $notificationId)
            ->where('user_id', $userId)
            ->update(['is_read' => true]);
    }

    public function markAllAsRead(int $userId): bool
    {
        return $this->model->where('user_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function deleteForUser(int $notificationId, int $userId): bool
    {
        return $this->model->where('id', $notificationId)
            ->where('user_id', $userId)
            ->delete();
    }

    public function deleteAllForUser(int $userId): bool
    {
        return $this->model->where('user_id', $userId)->delete();
    }

    public function deleteOldNotifications(int $daysOld = 30): bool
    {
        return $this->model->where('created_at', '<', now()->subDays($daysOld))
            ->delete();
    }

    public function getNotificationsByType(int $userId, string $type): Collection
    {
        return $this->model->where('user_id', $userId)
            ->where('type', $type)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function searchNotifications(int $userId, string $term): Collection
    {
        return $this->model->where('user_id', $userId)
            ->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                      ->orWhere('message', 'like', "%{$term}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getNotificationStats(int $userId): array
    {
        $notifications = $this->model->where('user_id', $userId);
        
        return [
            'total' => $notifications->count(),
            'unread' => $notifications->where('is_read', false)->count(),
            'read' => $notifications->where('is_read', true)->count(),
            'by_type' => $notifications->selectRaw('type, count(*) as count')
                ->groupBy('type')
                ->pluck('count', 'type')
                ->toArray(),
        ];
    }
}
