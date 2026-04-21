<?php

namespace Modules\Communication\Controllers;

use App\Http\Controllers\Controller;
use Modules\Communication\Services\CommunicationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    protected $communicationService;

    public function __construct(CommunicationService $communicationService)
    {
        $this->communicationService = $communicationService;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $notifications = $this->communicationService->getUserNotifications(auth()->id());
        $unreadCount = $this->communicationService->getUnreadCount(auth()->id());

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function unread(Request $request)
    {
        $notifications = $this->communicationService->notificationRepository->getUnreadNotifications(auth()->id());
        $unreadCount = $this->communicationService->getUnreadCount(auth()->id());

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAsRead(Request $request, int $id): JsonResponse
    {
        $success = $this->communicationService->markAsRead($id, auth()->id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Notification marked as read' : 'Failed to mark notification as read'
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $success = $this->communicationService->markAllAsRead(auth()->id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'All notifications marked as read' : 'Failed to mark notifications as read'
        ]);
    }

    public function delete(Request $request, int $id): JsonResponse
    {
        $success = $this->communicationService->deleteNotification($id, auth()->id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'Notification deleted successfully' : 'Failed to delete notification'
        ]);
    }

    public function deleteAll(Request $request): JsonResponse
    {
        $success = $this->communicationService->deleteAllNotifications(auth()->id());

        return response()->json([
            'success' => $success,
            'message' => $success ? 'All notifications deleted successfully' : 'Failed to delete notifications'
        ]);
    }

    public function count(Request $request): JsonResponse
    {
        $unreadCount = $this->communicationService->getUnreadCount(auth()->id());

        return response()->json([
            'success' => true,
            'unread_count' => $unreadCount,
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $request->validate([
            'term' => 'required|string|min:2'
        ]);

        $notifications = $this->communicationService->notificationRepository->searchNotifications(auth()->id(), $request->term);

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $stats = $this->communicationService->notificationRepository->getNotificationStats(auth()->id());

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }
}
