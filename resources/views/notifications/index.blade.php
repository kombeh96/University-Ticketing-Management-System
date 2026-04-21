@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <!-- Header -->
            <div class="bg-white dark:bg-gray-800 px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Notifications</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            View and manage your ticket notifications
                        </p>
                    </div>
                    @php
                        $unreadCount = \Modules\Ticket\Models\TicketNotification::where('user_id', auth()->id())->where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <button onclick="markAllAsRead()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-check-double mr-2"></i>
                            Mark All as Read
                        </button>
                    @endif
                </div>
            </div>

            <!-- Notifications List -->
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @if($notifications->count() > 0)
                    @foreach($notifications as $notification)
                        <div class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700 {{ !$notification->is_read ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    @if($notification->type == 'new_ticket')
                                        <i class="fas fa-ticket-alt text-blue-500 text-xl"></i>
                                    @elseif($notification->type == 'assignment')
                                        <i class="fas fa-user-tag text-green-500 text-xl"></i>
                                    @elseif($notification->type == 'reply')
                                        <i class="fas fa-reply text-purple-500 text-xl"></i>
                                    @elseif($notification->type == 'status_change')
                                        <i class="fas fa-sync text-orange-500 text-xl"></i>
                                    @else
                                        <i class="fas fa-bell text-gray-500 text-xl"></i>
                                    @endif
                                </div>
                                <div class="ml-4 flex-1">
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                {{ $notification->title }}
                                            </h3>
                                            @if($notification->ticket)
                                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                                    Ticket: <a href="{{ route('tickets.show', $notification->ticket_id) }}" class="text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                                        #{{ $notification->ticket->ticket_number }} - {{ $notification->ticket->title }}
                                                    </a>
                                                </p>
                                            @endif
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            @if(!$notification->is_read)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                                    New
                                                </span>
                                            @endif
                                            <span class="text-xs text-gray-500 dark:text-gray-400">
                                                {{ $notification->created_at->format('M j, Y g:i A') }}
                                            </span>
                                        </div>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $notification->message }}
                                    </p>
                                    @if(!$notification->is_read)
                                        <div class="mt-3">
                                            <button onclick="markAsRead({{ $notification->id }})" class="text-sm text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                                <i class="fas fa-check mr-1"></i>
                                                Mark as read
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="px-6 py-12 text-center">
                        <i class="fas fa-bell-slash text-gray-400 text-4xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No notifications</h3>
                        <p class="text-gray-600 dark:text-gray-400">You don't have any notifications yet.</p>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="bg-white dark:bg-gray-800 px-6 py-3 border-t border-gray-200 dark:border-gray-700">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markAsRead(notificationId) {
    fetch(`/notifications/${notificationId}/read`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error marking notification as read:', error));
}

function markAllAsRead() {
    fetch('/notifications/mark-all-read', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error marking all notifications as read:', error));
}
</script>
@endpush
