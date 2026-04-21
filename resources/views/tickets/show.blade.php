<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket #{{ $ticket['id'] }} - USTMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
        .menu-item { @apply relative flex items-center w-full gap-3 px-3 py-2 font-medium rounded-lg text-sm; }
        .menu-item-active { @apply bg-blue-50 text-blue-600 dark:bg-blue-900/12 dark:text-blue-400; }
        .menu-item-inactive { @apply text-gray-700 hover:bg-gray-100 group-hover:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300; }
        .menu-item-icon { @apply text-gray-500 group-hover:text-gray-700 dark:text-gray-400; }
        .menu-item-icon-active { @apply text-blue-600 dark:text-blue-400; }
        .menu-item-icon-size svg { @apply size-6 !important; }
        .menu-item-icon-inactive { @apply text-gray-500 group-hover:text-gray-700 dark:text-gray-400 dark:group-hover:text-gray-300; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900" x-data="{ sidebarOpen: false, darkMode: false }" x-cloak>
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-center h-16 bg-gradient-to-r from-blue-600 to-blue-700">
            <div class="flex-shrink-0">
                <h1 class="text-white text-xl font-bold flex items-center">
                    <i class="fas fa-ticket mr-2"></i>
                    Ticketing System
                </h1>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="mt-5 px-3">
            <div class="space-y-1">
                <a href="/dashboard" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-tachometer-alt text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Dashboard
                </a>
                
                @if(auth()->user()->hasPermission('tickets.view'))
                <a href="/tickets" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-ticket text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Tickets
                </a>
                @endif
                
                @if(auth()->user()->hasPermission('tickets.create'))
                <a href="/tickets/create" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-plus text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Create Ticket
                </a>
                @endif
                
                @if(auth()->user()->hasPermission('users.view'))
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</h3>
                </div>
                
                <a href="/admin/users" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-users text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Users
                </a>
                
                <a href="/admin/roles" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user-shield text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Roles
                </a>
                
                <a href="/admin/departments" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-building text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Departments
                </a>
                @endif
                
                @if(auth()->user()->isSuperAdmin())
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-red-500 uppercase tracking-wider">Super Admin</h3>
                </div>
                
                <a href="/superadmin/settings" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-cog text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Settings
                </a>
                
                <a href="/superadmin/audit" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-history text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Audit Logs
                </a>
                
                <a href="/superadmin/reports" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-chart-bar text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Reports
                </a>
                @endif
                
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Management</h3>
                </div>
                
                <a href="{{ route('profile.edit') }}" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Profile
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="lg:pl-64">
        <main class="flex-1">
            <!-- Page Header -->
        <header class="sticky top-0 z-40 bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                <!-- Mobile menu button -->
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                
                <!-- Right side items -->
                <div class="flex items-center space-x-4">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text" placeholder="Search..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md leading-5 bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 sm:text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Notifications -->
                    <div class="relative" x-data="{ notificationOpen: false }">
                        <button @click="notificationOpen = !notificationOpen" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-bell text-xl"></i>
                            @php
                                $notificationCount = \Modules\Ticket\Models\TicketNotification::where('user_id', auth()->id())->where('is_read', false)->count();
                            @endphp
                            @if($notificationCount > 0)
                                <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"></span>
                            @endif
                        </button>
                        
                        <div x-show="notificationOpen" 
                             @click.away="notificationOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-10 mt-2 w-80 origin-top-right rounded-md bg-white dark:bg-gray-700 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">Notifications</h3>
                            </div>
                            @php
                                $notifications = \Modules\Ticket\Models\TicketNotification::where('user_id', auth()->id())->orderBy('created_at', 'desc')->limit(5)->get();
                            @endphp
                            @if($notifications->count() > 0)
                                <div class="max-h-64 overflow-y-auto">
                                    @foreach($notifications as $notification)
                                        <a href="/tickets/{{ $notification->ticket_id }}" class="block px-4 py-3 hover:bg-gray-50 dark:hover:bg-gray-600 border-b border-gray-100 dark:border-gray-600 last:border-b-0">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0">
                                                    <i class="fas {{ $notification->icon }} text-{{ $notification->color }}-500 mt-1"></i>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $notification->title }}</p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ $notification->message }}</p>
                                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                                                </div>
                                                @if(!$notification->is_read)
                                                    <div class="flex-shrink-0">
                                                        <span class="inline-block h-2 w-2 rounded-full bg-blue-400"></span>
                                                    </div>
                                                @endif
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                                <div class="px-4 py-2 border-t border-gray-100 dark:border-gray-600">
                                    <a href="/notifications" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                        View all notifications
                                    </a>
                                </div>
                            @else
                                <div class="px-4 py-6 text-center text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-bell-slash text-2xl mb-2"></i>
                                    <p class="text-sm">No notifications</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'" class="text-xl"></i>
                    </button>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <a href="{{ route('profile.edit') }}" @click.prevent="open = !open" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <img class="h-8 w-8 rounded-full cursor-pointer hover:opacity-80 transition-opacity" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                            <span class="ml-3 text-gray-700 dark:text-gray-200 font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                        </a>
                        
                        <div x-show="open" 
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 z-10 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-700 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                            <div class="px-4 py-2 border-b border-gray-100 dark:border-gray-600">
                                <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">Signed in as</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                <i class="fas fa-user mr-2"></i>
                                Your Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1">
            <!-- Page Header -->
            <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-2">
                            <li>
                                <a href="/dashboard" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                    <i class="fas fa-home mr-1"></i>
                                    Home
                                </a>
                            </li>
                            <li>
                                <a href="/tickets" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                    Tickets
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Ticket #{{ $ticket['id'] }}</span>
                                </div>
                            </li>
                        </ol>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1">
                <!-- Page Header -->
                <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                    <div class="px-4 sm:px-6 lg:px-8 py-4">
                        <nav class="flex" aria-label="Breadcrumb">
                            <ol class="flex items-center space-x-2">
                                <li>
                                        @else bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400 @endif">
                                        {{ ucfirst($ticket['priority']) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Department</label>
                                <div class="text-sm text-gray-900 dark:text-gray-100">
                                    @if($ticket['department'] == 'it') IT Support
                                    @elseif($ticket['department'] == 'hr') Human Resources
                                    @elseif($ticket['department'] == 'finance') Finance
                                    @elseif($ticket['department'] == 'operations') Operations
                                    @else {{ $ticket['department'] }} @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Created By</label>
                                <div class="text-sm text-gray-900 dark:text-gray-100">{{ $ticket['user_name'] }}</div>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Created At</label>
                                <div class="text-sm text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($ticket['created_at'])->format('M j, Y g:i A') }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Updated</label>
                                <div class="text-sm text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($ticket['updated_at'])->format('M j, Y g:i A') }}</div>
                            </div>
                        </div>
                        @if($ticket['due_date'])
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Due Date</label>
                            <div class="text-sm text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($ticket['due_date'])->format('M j, Y g:i A') }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Assignment Information -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Assignment</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assigned To</label>
                                <div class="text-sm text-gray-900 dark:text-gray-100">
                                    @if($ticket['assigned_to'])
                                        @php
                                            $assignedUser = \App\Models\User::find($ticket['assigned_to']);
                                            echo $assignedUser ? $assignedUser->name : 'Unknown User';
                                        @endphp
                                    @else
                                        <span class="text-gray-500">Unassigned</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Workflow Stage</label>
                                <div class="relative">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-xs font-medium text-gray-500">Open</span>
                                        <span class="text-xs font-medium text-gray-500">→</span>
                                        <span class="text-xs font-medium text-gray-500">Assigned</span>
                                        <span class="text-xs font-medium text-gray-500">→</span>
                                        <span class="text-xs font-medium text-gray-500">In Progress</span>
                                        <span class="text-xs font-medium text-gray-500">→</span>
                                        <span class="text-xs font-medium text-gray-500">Pending</span>
                                        <span class="text-xs font-medium text-gray-500">→</span>
                                        <span class="text-xs font-medium text-gray-500">Resolved</span>
                                        <span class="text-xs font-medium text-gray-500">→</span>
                                        <span class="text-xs font-medium text-gray-500">Closed</span>
                                            </div>
                                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                                <div class="h-2 rounded-full transition-all duration-500 ease-out
                                                    @if($ticket['status'] == 'open') bg-blue-500
                                                    @elseif($ticket['status'] == 'assigned') bg-purple-500
                                                    @elseif($ticket['status'] == 'in-progress') bg-yellow-500
                                                    @elseif($ticket['status'] == 'pending') bg-orange-500
                                                    @elseif($ticket['status'] == 'resolved') bg-green-500
                                                    @elseif($ticket['status'] == 'closed') bg-gray-500
                                                    @else bg-gray-500 @endif"
                                                    style="width: {{ $this->getWorkflowProgress($ticket['status']) }}%"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Assignment Controls for Department Directors/Managers -->
                            @if(auth()->user()->canManageDepartmentTickets($ticket['department']['name'] ?? null))
                                <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                    <h4 class="text-sm font-medium text-blue-900 dark:text-blue-100 mb-3">
                                        <i class="fas fa-user-tie mr-2"></i>Department Assignment
                                    </h4>
                                    
                                    @if(!$ticket['assigned_to'])
                                        <div x-data="{ 
                                                    showStaffList: false, 
                                                    selectedStaff: null,
                                                    init() {
                                                        loadDepartmentStaff();
                                                        document.addEventListener('select-staff', (event) => {
                                                            this.selectedStaff = event.detail;
                                                            this.showStaffList = false;
                                                        });
                                                    }
                                                }">
                                            
                                            <button @click="showStaffList = !showStaffList" 
                                                    class="w-full px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                <i class="fas fa-users mr-2"></i>Assign to Department Staff
                                            </button>
                                            
                                            <div x-show="showStaffList" 
                                                 x-transition:enter="transition ease-out duration-200"
                                                 x-transition:enter-start="opacity-0 transform scale-95"
                                                 x-transition:enter-end="opacity-100 transform scale-100"
                                                 x-transition:leave="transition ease-in duration-150"
                                                 x-transition:leave-start="opacity-100 transform scale-100"
                                                 x-transition:leave-end="opacity-0 transform scale-95"
                                                 class="mt-3 p-3 bg-white dark:bg-gray-800 rounded-md border border-blue-200 dark:border-blue-700">
                                                
                                                <div class="space-y-2 max-h-48 overflow-y-auto" id="departmentStaffList">
                                                    <div class="text-center py-4">
                                                        <i class="fas fa-spinner fa-spin text-blue-600"></i>
                                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Loading staff...</p>
                                                    </div>
                                                </div>
                                                
                                                <form method="POST" action="/tickets/{{ $ticket['id'] }}/assign" 
                                                      x-show="selectedStaff"
                                                      x-transition
                                                      class="mt-3 pt-3 border-t border-gray-200 dark:border-gray-700">
                                                    @csrf
                                                    <input type="hidden" name="assigned_to" x-model="selectedStaff">
                                                    <button type="submit" 
                                                            class="w-full px-3 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
                                                        <i class="fas fa-check mr-2"></i>Confirm Assignment
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-between">
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                This ticket is already assigned to 
                                                <span class="font-medium">
                                                    @php 
                                                        $assignedUser = \App\Models\User::find($ticket['assigned_to']);
                                                        echo $assignedUser ? $assignedUser->name : 'Unknown User';
                                                    @endphp
                                                </span>
                                            </div>
                                            <form method="POST" action="/tickets/{{ $ticket['id'] }}/assign" class="inline">
                                                @csrf
                                                <input type="hidden" name="assigned_to" value="">
                                                <button type="submit" 
                                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-red-500"
                                                        onclick="return confirm('Are you sure you want to unassign this ticket?')">
                                                    <i class="fas fa-times mr-1"></i>Unassign
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Description</h3>
                        </div>
                        <div class="p-6">
                            <div class="prose max-w-none text-gray-700 dark:text-gray-300">
                                <p>{{ $ticket['description'] }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Ticket Communication Section -->
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Communication</h3>
                        </div>
                        <div class="p-6">
                            <!-- Public Replies Section -->
                            <div class="space-y-4 mb-6">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">Public Replies</h4>
                                
                                @php
                                    $ticketModel = \Modules\Ticket\Models\Ticket::find($ticket['id']);
                                    $publicReplies = $ticketModel ? $ticketModel->replies()->public()->orderBy('created_at', 'asc')->get() : collect();
                                @endphp
                                
                                @if($publicReplies->count() > 0)
                                    @foreach($publicReplies as $reply)
                                        <div class="flex space-x-3 {{ $reply->user_id == $ticket['user_id'] ? 'justify-start' : 'justify-end' }}">
                                            <div class="flex-shrink-0">
                                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ $reply->user->name }}&background=random" alt="{{ $reply->user->name }}">
                                            </div>
                                            <div class="flex-1">
                                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 {{ $reply->user_id == $ticket['user_id'] ? 'bg-blue-50 dark:bg-blue-900/20' : '' }}">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $reply->user->name }}</span>
                                                            @if($reply->user_id == $ticket['user_id'])
                                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                                                    Customer
                                                                </span>
                                                            @else
                                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                                                                    Staff
                                                                </span>
                                                            @endif
                                                        </div>
                                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $reply->created_at->format('M j, Y g:i A') }}</span>
                                                    </div>
                                                    <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $reply->message }}</div>
                                                    
                                                    <!-- Reply Attachments -->
                                                    @if($reply->ticket->attachments()->where('user_id', $reply->user_id)->where('created_at', '>=', $reply->created_at)->count() > 0)
                                                        <div class="mt-3 space-y-2">
                                                            @php
                                                                $replyAttachments = $reply->ticket->attachments()->where('user_id', $reply->user_id)->where('created_at', '>=', $reply->created_at)->get();
                                                            @endphp
                                                            @foreach($replyAttachments as $attachment)
                                                                <div class="flex items-center space-x-2 p-2 bg-white dark:bg-gray-600 rounded border border-gray-200 dark:border-gray-500">
                                                                    <i class="fas 
                                                                        @if($attachment->isImage()) fa-image text-green-500
                                                                        @elseif($attachment->isPdf()) fa-file-pdf text-red-500
                                                                        @elseif($attachment->isDocument()) fa-file-word text-blue-500
                                                                        @else fa-paperclip text-gray-500 @endif">
                                                                    </i>
                                                                    <a href="{{ route('tickets.download-attachment', $attachment->id) }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                                                        {{ $attachment->original_filename }}
                                                                    </a>
                                                                    <span class="text-xs text-gray-500 dark:text-gray-400">({{ $attachment->file_size_formatted }})</span>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-comments text-4xl mb-3"></i>
                                        <p>No public replies yet. Be the first to respond!</p>
                                    </div>
                                @endif
                            </div>

                            <!-- Internal Notes Section (Staff Only) -->
                            @if(auth()->user()->hasPermission('tickets.manage'))
                                <div class="space-y-4 mb-6 border-t border-gray-200 dark:border-gray-700 pt-6">
                                    <h4 class="text-md font-medium text-gray-900 dark:text-gray-100">Internal Notes</h4>
                                    
                                    @php
                                        $internalNotes = $ticketModel ? $ticketModel->replies()->internal()->orderBy('created_at', 'asc')->get() : collect();
                                    @endphp
                                    
                                    @if($internalNotes->count() > 0)
                                        @foreach($internalNotes as $note)
                                            <div class="flex space-x-3">
                                                <div class="flex-shrink-0">
                                                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ $note->user->name }}&background=random" alt="{{ $note->user->name }}">
                                                </div>
                                                <div class="flex-1">
                                                    <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-lg p-4 border border-yellow-200 dark:border-yellow-800">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <div class="flex items-center space-x-2">
                                                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $note->user->name }}</span>
                                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400">
                                                                    Internal Note
                                                                </span>
                                                            </div>
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $note->created_at->format('M j, Y g:i A') }}</span>
                                                        </div>
                                                        <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $note->message }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-4 text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-sticky-note text-2xl mb-2"></i>
                                            <p class="text-sm">No internal notes yet.</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- Reply Form -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Add Reply</h4>
                                
                                <form action="{{ route('tickets.reply', $ticket['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    
                                    <!-- Reply Type Selection (Staff Only) -->
                                    @if(auth()->user()->hasPermission('tickets.manage'))
                                        <div class="flex space-x-4">
                                            <label class="flex items-center">
                                                <input type="radio" name="reply_type" value="public" checked class="mr-2">
                                                <span class="text-sm text-gray-700 dark:text-gray-300">Public Reply</span>
                                            </label>
                                            <label class="flex items-center">
                                                <input type="radio" name="reply_type" value="internal" class="mr-2">
                                                <span class="text-sm text-gray-700 dark:text-gray-300">Internal Note</span>
                                            </label>
                                        </div>
                                    @else
                                        <input type="hidden" name="reply_type" value="public">
                                    @endif
                                    
                                    <!-- Message Field -->
                                    <div>
                                        <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Message</label>
                                        <textarea id="message" name="message" rows="4" required
                                                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                                  placeholder="Type your reply here..."></textarea>
                                    </div>
                                    
                                    <!-- File Upload -->
                                    <div>
                                        <label for="attachments" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Attachments</label>
                                        <div class="flex items-center space-x-4">
                                            <input type="file" id="attachments" name="attachments[]" multiple
                                                   class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900/20 dark:file:text-blue-400">
                                            <span class="text-xs text-gray-500 dark:text-gray-400">Max 10MB per file</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Submit Buttons -->
                                    <div class="flex justify-end space-x-3">
                                        <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            <i class="fas fa-paper-plane mr-2"></i>
                                            Send Reply
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- File Attachments Section -->
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Attachments</h3>
                        </div>
                        <div class="p-6">
                            @php
                                $allAttachments = $ticketModel ? $ticketModel->attachments()->orderBy('created_at', 'desc')->get() : collect();
                            @endphp
                            
                            @if($allAttachments->count() > 0)
                                <div class="space-y-3">
                                    @foreach($allAttachments as $attachment)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                            <div class="flex items-center space-x-3">
                                                <i class="fas 
                                                    @if($attachment->isImage()) fa-image text-green-500 text-lg
                                                    @elseif($attachment->isPdf()) fa-file-pdf text-red-500 text-lg
                                                    @elseif($attachment->isDocument()) fa-file-word text-blue-500 text-lg
                                                    @else fa-paperclip text-gray-500 text-lg @endif">
                                                </i>
                                                <div>
                                                    <a href="/attachments/{{ $attachment->id }}/download" class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                                        {{ $attachment->original_filename }}
                                                    </a>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                                        Uploaded by {{ $attachment->user->name }} • {{ $attachment->file_size_formatted }} • {{ $attachment->created_at->format('M j, Y g:i A') }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                @if($attachment->isImage())
                                                    <button onclick="window.open('{{ route('tickets.preview-attachment', $attachment->id) }}', '_blank')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                @endif
                                                <a href="{{ route('tickets.download-attachment', $attachment->id) }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-paperclip text-4xl mb-3"></i>
                                    <p>No attachments uploaded yet.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex justify-end space-x-4">
                        <a href="/tickets" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Back to Tickets
                        </a>
                        @if(auth()->user()->hasPermission('tickets.edit'))
                            <a href="/tickets/{{ $ticket['id'] }}/edit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <i class="fas fa-edit mr-2"></i>
                                Edit Ticket
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        function getWorkflowProgress(status) {
            const workflow = ['open', 'assigned', 'in-progress', 'pending', 'resolved', 'closed'];
            const currentIndex = workflow.indexOf(status);
            return currentIndex >= 0 ? ((currentIndex + 1) / workflow.length) * 100 : 0;
        }

        function loadDepartmentStaff() {
            const department = '{{ $ticket['department']['name'] ?? '' }}';
            const staffList = document.getElementById('departmentStaffList');
            
            if (!department || !staffList) return;
            
            fetch(`/api/department-staff/${encodeURIComponent(department)}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        staffList.innerHTML = data.map(staff => `
                            <div class="flex items-center justify-between p-2 hover:bg-gray-50 dark:hover:bg-gray-700 rounded cursor-pointer"
                                 onclick="selectStaff(${staff.id})">
                                <div class="flex items-center">
                                    <img class="h-6 w-6 rounded-full mr-2" 
                                         src="https://ui-avatars.com/api/?name=${encodeURIComponent(staff.name)}&background=random" 
                                         alt="${staff.name}">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">${staff.name}</div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400">${staff.position}</div>
                                    </div>
                                </div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400">
                                    ${staff.user_type}
                                </span>
                            </div>
                        `).join('');
                    } else {
                        staffList.innerHTML = `
                            <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">
                                No active staff available in this department
                            </p>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Error loading department staff:', error);
                    staffList.innerHTML = `
                        <p class="text-sm text-red-500 dark:text-red-400 text-center py-4">
                            Error loading staff. Please try again.
                        </p>
                    `;
                });
        }

        function selectStaff(staffId) {
            // This will be handled by Alpine.js
            const event = new CustomEvent('select-staff', { detail: staffId });
            document.dispatchEvent(event);
        }
    </script>
</body>
</html>
