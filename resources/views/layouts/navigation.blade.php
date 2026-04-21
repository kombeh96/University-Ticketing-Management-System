@php
use Illuminate\Support\Str;
@endphp

<nav x-data="{ open: false, darkMode: false }" class="bg-white border-b border-gray-100 dark:bg-gray-800 dark:border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-white" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Tickets Menu -->
                    <div class="relative" x-data="{ ticketsMenuOpen: false }">
                        <button @click="ticketsMenuOpen = !ticketsMenuOpen" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <i class="fas fa-ticket mr-2"></i>
                            Tickets
                            <i class="fas fa-chevron-down ml-2 text-gray-400 transition-transform" :class="ticketsMenuOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <!-- Tickets Dropdown -->
                        <div x-show="ticketsMenuOpen" 
                             @click.away="ticketsMenuOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute left-0 z-10 mt-2 w-48 origin-top-left rounded-md bg-white dark:bg-gray-700 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            
                            <div class="py-1">
                                <!-- All Tickets -->
                                @if(auth()->user() && auth()->user()->hasPermission('tickets.view'))
                                <a href="{{ route('tickets.index') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 hover:text-gray-900 dark:hover:text-gray-100">
                                    <div class="flex items-center">
                                        <i class="fas fa-list text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                                        All Tickets
                                    </div>
                                </a>
                                @endif
                                
                                <!-- My Tickets -->
                                <a href="{{ route('tickets.my.alternative') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 hover:text-gray-900 dark:hover:text-gray-100">
                                    <div class="flex items-center">
                                        <i class="fas fa-user text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                                        My Tickets
                                    </div>
                                </a>
                                
                                <!-- Create Ticket -->
                                @if(auth()->user() && auth()->user()->hasPermission('tickets.create'))
                                <a href="{{ route('tickets.create') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600 hover:text-gray-900 dark:hover:text-gray-100">
                                    <div class="flex items-center">
                                        <i class="fas fa-plus text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                                        Create Ticket
                                    </div>
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <!-- Center Search Bar -->
            <div class="flex-1 max-w-lg mx-4 hidden lg:block">
                <div class="relative">
                    <input type="text" placeholder="Search..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md leading-5 bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 sm:text-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>

            <!-- Right Side Items -->
            <div class="flex items-center space-x-4">
                <!-- Mobile Search -->
                <div class="lg:hidden">
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="block w-32 pl-8 pr-2 py-1.5 border border-gray-300 dark:border-gray-600 rounded-md text-sm bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500">
                        <div class="absolute inset-y-0 left-0 pl-2 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 text-sm"></i>
                        </div>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="relative" x-data="notificationDropdown()">
                    <button @click="notificationsOpen = !notificationsOpen" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 relative">
                        <i class="fas fa-bell text-xl"></i>
                        <span x-show="unreadCount > 0" class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"></span>
                    </button>

                    <div x-show="notificationsOpen" 
                         @click.away="notificationsOpen = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-80 bg-white dark:bg-gray-800 rounded-lg shadow-lg ring-1 ring-black ring-opacity-5 z-50">
                        
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Notifications</h3>
                                <span x-show="unreadCount > 0" class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                    <span x-text="unreadCount"></span>
                                </span>
                            </div>
                        </div>

                        <div class="max-h-96 overflow-y-auto">
                            <div x-show="notifications.length > 0">
                                <template x-for="notification in notifications" :key="notification.id">
                                    <a :href="`/tickets/${notification.data.ticket_id}`" 
                                       class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-600"
                                       :class="!notification.is_read ? 'bg-blue-50 dark:bg-blue-900/20' : ''"
                                       @click="markAsRead(notification.id)">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <i class="fas mt-0.5"
                                                   :class="{
                                                       'fa-ticket-alt text-blue-500': notification.type === 'ticket_created',
                                                       'fa-user-tag text-green-500': notification.type === 'ticket_assigned',
                                                       'fa-reply text-purple-500': notification.type === 'ticket_reply',
                                                       'fa-sync text-orange-500': notification.type === 'ticket_status_changed',
                                                       'fa-check text-green-500': notification.type === 'ticket_resolved',
                                                       'fa-exclamation-triangle text-red-500': notification.type === 'ticket_overdue',
                                                       'fa-bell text-gray-500': true
                                                   }"></i>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100" x-text="notification.title"></p>
                                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" x-text="notification.message"></p>
                                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1" x-text="notification.time_ago"></p>
                                            </div>
                                            <div x-show="!notification.is_read" class="flex-shrink-0 ml-2">
                                                <div class="h-2 w-2 rounded-full bg-blue-600"></div>
                                            </div>
                                        </div>
                                    </a>
                                </template>
                            </div>
                            <div x-show="notifications.length === 0" class="px-4 py-6 text-center">
                                <i class="fas fa-bell-slash text-gray-400 text-2xl mb-2"></i>
                                <p class="text-sm text-gray-500 dark:text-gray-400">No notifications</p>
                            </div>
                        </div>

                        <div x-show="notifications.length > 0" class="px-4 py-2 border-t border-gray-100 dark:border-gray-600">
                            <a href="/notifications" class="block text-center text-sm font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                View all notifications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'" class="text-xl"></i>
                </button>

                <!-- Settings Dropdown -->
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                        <img class="h-6 w-6 rounded-full mr-2" src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=random" alt="{{ Auth::user()->name }}">
                        <div>{{ Auth::user()->name }}</div>
                        <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                    </button>

                    <div x-show="dropdownOpen" 
                         @click.away="dropdownOpen = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-700 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600">
                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">Signed in as</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                            <i class="fas fa-user mr-2"></i>
                            {{ __('Profile') }}
                        </a>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="sm:hidden">
        <div class="space-y-1 pb-3 pt-2">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>
            
            <!-- Tickets Menu (Mobile) -->
            <div class="relative" x-data="{ ticketsMenuOpen: false }">
                <button @click="ticketsMenuOpen = !ticketsMenuOpen" class="w-full flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                    <i class="fas fa-ticket text-gray-400 dark:text-gray-300 mr-3 w-5"></i>
                    <span class="flex-1 text-left">Tickets</span>
                    <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="ticketsMenuOpen ? 'rotate-180' : ''"></i>
                </button>
                
                <!-- Tickets Dropdown (Mobile) -->
                <div x-show="ticketsMenuOpen" 
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="mt-1 ml-4 space-y-1">
                    
                    <!-- All Tickets -->
                    @if(auth()->user() && auth()->user()->hasPermission('tickets.view'))
                    <a href="{{ route('tickets.index') }}" class="block w-full text-left px-3 py-2 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                        <i class="fas fa-list text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                        All Tickets
                    </a>
                    @endif
                    
                    <!-- My Tickets -->
                    <a href="{{ route('tickets.my.alternative') }}" class="block w-full text-left px-3 py-2 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                        <i class="fas fa-user text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                        My Tickets
                    </a>
                    
                    <!-- Create Ticket -->
                    @if(auth()->user() && auth()->user()->hasPermission('tickets.create'))
                    <a href="{{ route('tickets.create') }}" class="block w-full text-left px-3 py-2 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                        <i class="fas fa-plus text-gray-400 dark:text-gray-300 mr-3 w-4"></i>
                        Create Ticket
                    </a>
                    @endif
                </div>
            </div>
        <div class="border-t border-gray-200 dark:border-gray-700 pb-3 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-gray-800 dark:text-white">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
            </div>
        </div>
        <div class="border-t border-gray-200 dark:border-gray-700">
            <div class="px-2">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-md text-base font-medium text-gray-400 hover:text-gray-800 hover:bg-gray-100 focus:outline-none focus:text-gray-800 focus:bg-gray-100 transition duration-150 ease-in-out">
                        {{ __('Log Out') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
// Alpine.js data for notifications
document.addEventListener('alpine:init', () => {
    Alpine.data('notificationDropdown', () => ({
        notificationsOpen: false,
        notifications: [],
        unreadCount: 0,
        
        init() {
            this.loadNotifications();
            // Refresh notifications every 30 seconds
            setInterval(() => this.loadNotifications(), 30000);
        },
        
        loadNotifications() {
            fetch('/notifications')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        this.notifications = data.notifications;
                        this.unreadCount = data.unread_count;
                    }
                })
                .catch(error => console.error('Error loading notifications:', error));
        },
        
        markAsRead(notificationId) {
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
                    // Update notification in the list
                    const notification = this.notifications.find(n => n.id === notificationId);
                    if (notification) {
                        notification.is_read = true;
                    }
                    // Update unread count
                    this.unreadCount = Math.max(0, this.unreadCount - 1);
                }
            })
            .catch(error => console.error('Error marking notification as read:', error));
        },
        
        markAllAsRead() {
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
                    // Mark all notifications as read
                    this.notifications.forEach(notification => {
                        notification.is_read = true;
                    });
                    this.unreadCount = 0;
                }
            })
            .catch(error => console.error('Error marking all notifications as read:', error));
        }
    }));
});

// Legacy functions for compatibility
function markAsRead(notificationId) {
    const dropdown = Alpine.$data(document.querySelector('[x-data]'));
    if (dropdown && dropdown.markAsRead) {
        dropdown.markAsRead(notificationId);
    }
}

function updateNotificationCount() {
    const dropdown = Alpine.$data(document.querySelector('[x-data]'));
    if (dropdown && dropdown.loadNotifications) {
        dropdown.loadNotifications();
    }
}
</script>
