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
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-200" :class="{ 'dark': darkMode }" x-data="{ sidebarOpen: false, darkMode: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches) }" x-cloak>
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
                
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Management</h3>
                </div>
                
                <a href="/profile" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Profile
                </a>
            </div>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="lg:pl-64">
        <!-- Top Navigation Bar -->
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
                        <input type="text" placeholder="Search..." class="w-40 sm:w-56 px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400"></i>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleDarkMode()" 
                            id="darkModeToggle"
                            class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i id="moonIcon" class="fas fa-moon text-xl"></i>
                        <i id="sunIcon" class="fas fa-sun text-xl hidden"></i>
                    </button>
                    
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

                        <!-- Notifications Dropdown -->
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
                                                <div class="flex-1">
                                                    <p class="text-sm text-gray-900 dark:text-gray-100">{{ $notification->message }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $notification->created_at->format('M j, Y g:i A') }}</p>
                                                </div>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <div class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                    No notifications
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                            <span class="ml-3 text-gray-700 dark:text-gray-200 font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                        </button>
                        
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
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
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
                    </nav>
                </div>
            </div>

            <div class="p-4 sm:p-6 lg:p-8">
                <!-- Header Section -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Ticket #{{ $ticket['id'] }}</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $ticket['title'] }}</p>
                </div>

                <!-- Success/Error Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-circle text-red-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Ticket Information -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Ticket Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-6">
                            <!-- Category and Priority Row -->
                            <div class="flex flex-col sm:flex-row sm:space-x-8 space-y-4 sm:space-y-0">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Category</label>
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        @if($ticket->category && $ticket->category->name)
                                            {{ $ticket->category->name }}
                                        @elseif($ticket['category'] == 'hardware') Hardware Issue
                                        @elseif($ticket['category'] == 'software') Software Issue
                                        @elseif($ticket['category'] == 'network') Network Issue
                                        @elseif($ticket['category'] == 'security') Security Issue
                                        @elseif($ticket['category'] == 'account') Account Issue
                                        @elseif($ticket['category'] == 'access') Access Issue
                                        @elseif($ticket['category'] == 'training') Training Request
                                        @elseif($ticket['category'] == 'maintenance') Maintenance
                                        @elseif($ticket['category'] == 'other') Other
                                        @else {{ ucfirst($ticket['category']) }} @endif
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Priority</label>
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            @if($ticket['priority'] == 'critical') bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400
                                            @elseif($ticket['priority'] == 'high') bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400
                                            @elseif($ticket['priority'] == 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400
                                            @else bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400 @endif">
                                            {{ ucfirst($ticket['priority']) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Department and Created By Row -->
                            <div class="flex flex-col sm:flex-row sm:space-x-8 space-y-4 sm:space-y-0">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Department</label>
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        @if($ticket->department && $ticket->department->name)
                                            {{ $ticket->department->name }}
                                        @elseif($ticket['department'] == 'it') IT Department
                                        @elseif($ticket['department'] == 'hr') Human Resources
                                        @elseif($ticket['department'] == 'finance') Finance
                                        @elseif($ticket['department'] == 'operations') Operations
                                        @elseif($ticket['department'] == 'marketing') Marketing
                                        @elseif($ticket['department'] == 'sales') Sales
                                        @elseif($ticket['department'] == 'customer_service') Customer Service
                                        @elseif($ticket['department'] == 'legal') Legal
                                        @elseif($ticket['department'] == 'administration') Administration
                                        @else {{ ucfirst($ticket['department']) }} @endif
                                    </div>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Created By</label>
                                    <div class="text-sm text-gray-900 dark:text-gray-100">
                                        @if($ticket->user && $ticket->user->name)
                                            {{ $ticket->user->name }}
                                        @else
                                            {{ $ticket['user_name'] ?? 'Unknown' }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Created At and Last Updated Row -->
                            <div class="flex flex-col sm:flex-row sm:space-x-8 space-y-4 sm:space-y-0">
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Created At</label>
                                    <div class="text-sm text-gray-900 dark:text-gray-100">{{ \Carbon\Carbon::parse($ticket['created_at'])->format('M j, Y g:i A') }}</div>
                                </div>
                                <div class="flex-1">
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
                                    <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                                        <div class="h-2 rounded-full
                                            @if($ticket['status'] == 'open') bg-blue-500
                                            @elseif($ticket['status'] == 'assigned') bg-purple-500
                                            @elseif($ticket['status'] == 'in-progress') bg-yellow-500
                                            @elseif($ticket['status'] == 'pending') bg-orange-500
                                            @elseif($ticket['status'] == 'resolved') bg-green-500
                                            @elseif($ticket['status'] == 'closed') bg-gray-500
                                            @else bg-gray-500 @endif"
                                            style="width: @php
                                                $workflow = ['open', 'assigned', 'in-progress', 'pending', 'resolved', 'closed'];
                                                $currentIndex = array_search($ticket['status'], $workflow);
                                                $progress = $currentIndex >= 0 ? (($currentIndex + 1) / count($workflow)) * 100 : 0;
                                                echo $progress . '%';
                                            @endphp">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Assignment Controls (Staff Only) -->
                @if(auth()->user()->hasPermission('tickets.manage'))
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Assignment Controls</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign To Staff</label>
                                    <div class="relative">
                                        <select x-model="selectedStaff" x-init="selectedStaff = null" 
                                                class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                            <option value="">Select staff member...</option>
                                            @foreach($departmentStaff as $staff)
                                                <option value="{{ $staff->id }}">{{ $staff->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div x-show="selectedStaff" class="mt-4">
                                    <button type="button" @click="assignTicket(selectedStaff)" 
                                            class="w-full px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                        Assign Ticket
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Officer Action Controls -->
                @if(auth()->user()->hasPermission('tickets.edit') && $ticket['assigned_to'] == auth()->id())
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Ticket Actions</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-check-circle text-green-600 text-2xl"></i>
                                        </div>
                                        <div class="ml-4">
                                            <h4 class="text-lg font-medium text-green-900 dark:text-green-100">Ticket Status</h4>
                                            <p class="mt-2 text-sm text-green-700 dark:text-green-300">
                                                Update the status of this ticket to show your progress and communicate with the ticket creator.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status Update Buttons -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @if($ticket['status'] != 'in_progress')
                                        <button type="button" @click="showInProgressDialog()" 
                                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                            <i class="fas fa-play mr-2"></i>
                                            Start Working
                                        </button>
                                    @endif
                                    
                                    @if($ticket['status'] != 'pending')
                                        <button type="button" @click="showPendingDialog()" 
                                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-orange-600 hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500">
                                            <i class="fas fa-clock mr-2"></i>
                                            Waiting for User
                                        </button>
                                    @endif
                                    
                                    @if($ticket['status'] != 'resolved')
                                        <button type="button" @click="showResolutionDialog()" 
                                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                            <i class="fas fa-check mr-2"></i>
                                            Mark as Handled
                                        </button>
                                    @endif
                                    
                                    @if($ticket['status'] != 'closed')
                                        <button type="button" @click="showCloseDialog()" 
                                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-gray-600 hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
                                            <i class="fas fa-times mr-2"></i>
                                            Close Ticket
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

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

                <!-- Public Replies -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Public Replies</h3>
                    </div>
                    <div class="p-6">
                        @php
                            $ticketModel = \Modules\Ticket\Models\Ticket::find($ticket['id']);
                            $publicReplies = $ticketModel ? $ticketModel->replies()->public()->orderBy('created_at', 'asc')->get() : collect();
                        @endphp
                        
                        @if($publicReplies->count() > 0)
                            <div class="space-y-4">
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
                                                    <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                                        <div class="flex items-center mb-2">
                                                            <i class="fas fa-paperclip text-gray-500 mr-2"></i>
                                                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Attachments</span>
                                                        </div>
                                                        <div class="space-y-2">
                                                            @php
                                                                $replyAttachments = $reply->ticket->attachments()->where('user_id', $reply->user_id)->where('created_at', '>=', $reply->created_at)->get();
                                                            @endphp
                                                            @foreach($replyAttachments as $attachment)
                                                                <div class="flex items-center justify-between p-2 bg-white dark:bg-gray-600 rounded border border-gray-200 dark:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-500 transition-colors">
                                                                    <div class="flex items-center space-x-3">
                                                                        <div class="flex-shrink-0">
                                                                            @if($attachment->isImage())
                                                                                <img src="{{ route('tickets.download-attachment', $attachment->id) }}" alt="{{ $attachment->original_filename }}" class="h-8 w-8 rounded object-cover">
                                                                            @else
                                                                                @php
                                                                                    $filename = $attachment->original_filename ?? '';
                                                                                    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                                                                @endphp
                                                                                <i class="fas 
                                                                                    @if($extension == 'pdf') fa-file-pdf text-red-500
                                                                                    @elseif(in_array($extension, ['doc', 'docx'])) fa-file-word text-blue-500
                                                                                    @else fa-paperclip text-gray-500 @endif">
                                                                                </i>
                                                                            @endif
                                                                        </div>
                                                                        <div class="flex-1 min-w-0">
                                                                            <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $attachment->original_filename }}</p>
                                                                            <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                @if($attachment->size) 
                                                                                    {{ number_format($attachment->size / 1024, 2) }} KB
                                                                                @endif
                                                                                • {{ $attachment->created_at->format('M j, Y g:i A') }}
                                                                            </p>
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex items-center space-x-2">
                                                                        @if($attachment->isImage())
                                                                            <button type="button" onclick="window.open('{{ route('tickets.download-attachment', $attachment->id) }}', '_blank')" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                                                <i class="fas fa-eye mr-1"></i>
                                                                                View
                                                                            </button>
                                                                        @endif
                                                                        <a href="{{ route('tickets.download-attachment', $attachment->id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                                            <i class="fas fa-download mr-1"></i>
                                                                            Download
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                <i class="fas fa-comments text-4xl mb-4"></i>
                                <p class="text-lg font-medium">No public replies yet</p>
                                <p class="text-sm">Be the first to reply to this ticket.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Internal Notes (Staff Only) -->
                @if(auth()->user()->hasPermission('tickets.manage'))
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Internal Notes</h3>
                        </div>
                        <div class="p-6">
                            @php
                                $ticketModel = \Modules\Ticket\Models\Ticket::find($ticket['id']);
                                $internalReplies = $ticketModel ? $ticketModel->replies()->internal()->orderBy('created_at', 'asc')->get() : collect();
                            @endphp
                            
                            @if($internalReplies->count() > 0)
                                <div class="space-y-4">
                                    @foreach($internalReplies as $reply)
                                        <div class="flex space-x-3 justify-start">
                                            <div class="flex-shrink-0">
                                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ $reply->user->name }}&background=random" alt="{{ $reply->user->name }}">
                                            </div>
                                            <div class="flex-1">
                                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $reply->user->name }}</span>
                                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400">
                                                                Staff
                                                            </span>
                                                        </div>
                                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ $reply->created_at->format('M j, Y g:i A') }}</span>
                                                    </div>
                                                    <div class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap">{{ $reply->message }}</div>
                                                    
                                                    <!-- Internal Note Attachments -->
                                                    @if($reply->ticket->attachments()->where('user_id', $reply->user_id)->where('created_at', '>=', $reply->created_at)->count() > 0)
                                                        <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                                            <div class="flex items-center mb-2">
                                                                <i class="fas fa-paperclip text-gray-500 mr-2"></i>
                                                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Attachments</span>
                                                            </div>
                                                            <div class="space-y-2">
                                                                @php
                                                                    $replyAttachments = $reply->ticket->attachments()->where('user_id', $reply->user_id)->where('created_at', '>=', $reply->created_at)->get();
                                                                @endphp
                                                                @foreach($replyAttachments as $attachment)
                                                                    <div class="flex items-center justify-between p-2 bg-white dark:bg-gray-600 rounded border border-gray-200 dark:border-gray-500 hover:bg-gray-100 dark:hover:bg-gray-500 transition-colors">
                                                                        <div class="flex items-center space-x-3">
                                                                            <div class="flex-shrink-0">
                                                                                @if($attachment->isImage())
                                                                                    <img src="{{ route('tickets.download-attachment', $attachment->id) }}" alt="{{ $attachment->original_filename }}" class="h-8 w-8 rounded object-cover">
                                                                                @else
                                                                                    @php
                                                                                        $filename = $attachment->original_filename ?? '';
                                                                                        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                                                                                    @endphp
                                                                                    <i class="fas 
                                                                                        @if($extension == 'pdf') fa-file-pdf text-red-500
                                                                                        @elseif(in_array($extension, ['doc', 'docx'])) fa-file-word text-blue-500
                                                                                        @else fa-paperclip text-gray-500 @endif">
                                                                                    </i>
                                                                                @endif
                                                                            </div>
                                                                            <div class="flex-1 min-w-0">
                                                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100 truncate">{{ $attachment->original_filename }}</p>
                                                                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                                                                    @if($attachment->size) 
                                                                                        {{ number_format($attachment->size / 1024, 2) }} KB
                                                                                    @endif
                                                                                    • {{ $attachment->created_at->format('M j, Y g:i A') }}
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                        <div class="flex items-center space-x-2">
                                                                            @if($attachment->isImage())
                                                                                <button type="button" onclick="window.open('{{ route('tickets.download-attachment', $attachment->id) }}', '_blank')" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                                                    <i class="fas fa-eye mr-1"></i>
                                                                                    View
                                                                                </button>
                                                                            @endif
                                                                            <a href="{{ route('tickets.download-attachment', $attachment->id) }}" class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 text-sm">
                                                                                <i class="fas fa-download mr-1"></i>
                                                                                Download
                                                                            </a>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-sticky-note text-4xl mb-4"></i>
                                    <p class="text-lg font-medium">No internal notes yet</p>
                                    <p class="text-sm">Add internal notes for staff communication.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Reply Form -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Add Reply</h4>
                        
                        <form action="{{ route('tickets.reply', $ticket['id']) }}" method="POST" enctype="multipart/form-data" class="space-y-4" id="replyForm">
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
                                <label for="attachment" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Attachments (Optional)</label>
                                <div class="flex items-center justify-center w-full">
                                    <div id="dropZone" class="flex flex-col items-center justify-center w-full px-4 py-6 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-gray-400 dark:hover:border-gray-500 transition-colors">
                                        <div class="flex flex-col items-center space-y-2">
                                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400"></i>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                <span class="font-medium">Click to upload</span>
                                                <span>or drag and drop</span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">PDF, DOC, DOCX, JPG, PNG up to 10MB</p>
                                        </div>
                                        <input id="attachment" name="attachment[]" type="file" class="hidden" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                        <div id="fileList" class="mt-4 space-y-2"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="flex space-x-3">
                                <button type="submit" class="flex-1 px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Send Reply
                                </button>
                                <button type="button" onclick="window.location.href='/tickets'" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-times mr-2"></i>
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- File Attachments -->
                @if($ticket['attachments'] && count($ticket['attachments']) > 0)
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700 mt-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">File Attachments</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                @foreach($ticket['attachments'] as $attachment)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600">
                                        <div class="flex items-center space-x-3">
                                            <i class="fas 
                                                @if($attachment->isImage()) fa-image text-green-500
                                                @elseif($attachment->isDocument()) fa-file-word text-blue-500
                                                @else fa-paperclip text-gray-500 @endif">
                                            </i>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $attachment->original_filename }}</p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $attachment->size_formatted }} • {{ $attachment->created_at->format('M j, Y g:i A') }}</p>
                                            </div>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('tickets.download-attachment', $attachment->id) }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                                <i class="fas fa-download mr-1"></i>
                                                Download
                                            </a>
                                            @if(auth()->user()->hasPermission('tickets.delete'))
                                                <form method="POST" action="{{ route('tickets.delete-attachment', [$ticket->id, $attachment->id]) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                                        <i class="fas fa-trash mr-1"></i>
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex space-x-3 mt-6">
                    @if(auth()->user()->hasPermission('tickets.edit') && auth()->id() == $ticket['user_id'] && !in_array($ticket['status'], ['assigned', 'in_progress', 'resolved', 'closed']))
                        <a href="/tickets/{{ $ticket['id'] }}/edit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-edit mr-2"></i>
                            Edit Ticket
                        </a>
                    @endif
                    <button type="button" onclick="window.location.href='/tickets'" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Back to Tickets
                    </button>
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
            const departmentSelect = document.getElementById('department_id');
            const staffSelect = document.getElementById('assigned_to');
            
            if (departmentSelect && staffSelect) {
                const departmentId = departmentSelect.value;
                
                if (departmentId) {
                    fetch(`/api/departments/${departmentId}/staff`)
                        .then(response => response.json())
                        .then(data => {
                            staffSelect.innerHTML = '<option value="">Select staff member...</option>';
                            data.forEach(staff => {
                                staffSelect.innerHTML += `<option value="${staff.id}">${staff.name}</option>`;
                            });
                        })
                        .catch(error => console.error('Error loading department staff:', error));
                } else {
                    staffSelect.innerHTML = '<option value="">Select department first...</option>';
                }
            }
        }

        function assignTicket(staffId) {
            if (confirm('Are you sure you want to assign this ticket to this staff member?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/tickets/{{ $ticket['id'] }}/assign`;
                form.innerHTML = `
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="assigned_to" value="${staffId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Handle reply form submission
        document.addEventListener('DOMContentLoaded', function() {
            const replyForm = document.getElementById('replyForm');
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('attachment');
            const fileList = document.getElementById('fileList');
            
            // File upload functionality
            if (dropZone && fileInput && fileList) {
                // Click to upload
                dropZone.addEventListener('click', function(e) {
                    if (e.target !== fileInput) {
                        fileInput.click();
                    }
                });
                
                // File selection change
                fileInput.addEventListener('change', function(e) {
                    handleFiles(e.target.files);
                });
                
                // Drag and drop
                dropZone.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.add('border-blue-400', 'bg-blue-50', 'dark:bg-blue-900/20');
                });
                
                dropZone.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.remove('border-blue-400', 'bg-blue-50', 'dark:bg-blue-900/20');
                });
                
                dropZone.addEventListener('drop', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    dropZone.classList.remove('border-blue-400', 'bg-blue-50', 'dark:bg-blue-900/20');
                    
                    const files = e.dataTransfer.files;
                    handleFiles(files);
                });
                
                function handleFiles(files) {
                    fileList.innerHTML = '';
                    
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        const fileItem = document.createElement('div');
                        fileItem.className = 'flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded border border-gray-200 dark:border-gray-600';
                        
                        // Check file size (10MB limit)
                        const maxSize = 10 * 1024 * 1024; // 10MB in bytes
                        if (file.size > maxSize) {
                            fileItem.className = 'flex items-center justify-between p-3 bg-red-50 dark:bg-red-900/20 rounded border border-red-200 dark:border-red-600';
                            fileItem.innerHTML = `
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-exclamation-triangle text-red-500"></i>
                                    <div>
                                        <p class="text-sm font-medium text-red-800 dark:text-red-200">${file.name}</p>
                                        <p class="text-xs text-red-600 dark:text-red-400">File too large (max 10MB)</p>
                                    </div>
                                </div>
                                <button type="button" class="text-red-600 hover:text-red-800 dark:text-red-400" onclick="this.parentElement.remove()">
                                    <i class="fas fa-times"></i>
                                </button>
                            `;
                            fileList.appendChild(fileItem);
                            continue;
                        }
                        
                        // Check file type
                        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/jpg', 'image/png'];
                        if (!allowedTypes.includes(file.type)) {
                            fileItem.className = 'flex items-center justify-between p-3 bg-red-50 dark:bg-red-900/20 rounded border border-red-200 dark:border-red-600';
                            fileItem.innerHTML = `
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-exclamation-triangle text-red-500"></i>
                                    <div>
                                        <p class="text-sm font-medium text-red-800 dark:text-red-200">${file.name}</p>
                                        <p class="text-xs text-red-600 dark:text-red-400">File type not allowed</p>
                                    </div>
                                </div>
                                <button type="button" class="text-red-600 hover:text-red-800 dark:text-red-400" onclick="this.parentElement.remove()">
                                    <i class="fas fa-times"></i>
                                </button>
                            `;
                            fileList.appendChild(fileItem);
                            continue;
                        }
                        
                        // Valid file
                        const fileIcon = getFileIcon(file.type);
                        const fileSize = formatFileSize(file.size);
                        
                        fileItem.innerHTML = `
                            <div class="flex items-center space-x-3">
                                <i class="fas ${fileIcon} text-green-500"></i>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">${file.name}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">${fileSize}</p>
                                </div>
                            </div>
                            <button type="button" class="text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300" onclick="removeFile(this, ${i})">
                                <i class="fas fa-times"></i>
                            </button>
                        `;
                        
                        fileList.appendChild(fileItem);
                    }
                }
                
                function getFileIcon(fileType) {
                    if (fileType === 'application/pdf') return 'fa-file-pdf';
                    if (fileType === 'application/msword' || fileType === 'application/vnd.openxmlformats-officedocument.wordprocessingml.document') return 'fa-file-word';
                    if (fileType === 'image/jpeg' || fileType === 'image/jpg' || fileType === 'image/png') return 'fa-image';
                    return 'fa-file';
                }
                
                function formatFileSize(bytes) {
                    if (bytes === 0) return '0 Bytes';
                    const k = 1024;
                    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
                    const i = Math.floor(Math.log(bytes) / Math.log(k));
                    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
                }
                
                window.removeFile = function(button, index) {
                    button.parentElement.remove();
                    // Create new FileList without the removed file
                    const dt = new DataTransfer();
                    const files = fileInput.files;
                    for (let i = 0; i < files.length; i++) {
                        if (i !== index) {
                            dt.items.add(files[i]);
                        }
                    }
                    fileInput.files = dt.files;
                };
            }
            
            if (replyForm) {
                replyForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    // Show loading state
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Sending...';
                    
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Show success message
                            const successDiv = document.createElement('div');
                            successDiv.className = 'mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md';
                            successDiv.innerHTML = `
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-check-circle text-green-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-green-800 dark:text-green-200">${data.message}</p>
                                    </div>
                                </div>
                            `;
                            
                            // Insert success message at the top of the content area
                            const contentArea = document.querySelector('.p-4.sm\\:p-6.lg\\:p-8');
                            if (contentArea) {
                                contentArea.insertBefore(successDiv, contentArea.firstChild);
                            }
                            
                            // Clear form
                            replyForm.reset();
                            
                            // Scroll to top to see success message
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                            
                            // Reload page after 2 seconds to show the new reply
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            // Show error message
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md';
                            errorDiv.innerHTML = `
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-exclamation-circle text-red-400"></i>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm font-medium text-red-800 dark:text-red-200">${data.message}</p>
                                    </div>
                                </div>
                            `;
                            
                            // Insert error message at the top of the content area
                            const contentArea = document.querySelector('.p-4.sm\\:p-6.lg\\:p-8');
                            if (contentArea) {
                                contentArea.insertBefore(errorDiv, contentArea.firstChild);
                            }
                            
                            // Scroll to top to see error message
                            window.scrollTo({ top: 0, behavior: 'smooth' });
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        // Show generic error message
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-md';
                        errorDiv.innerHTML = `
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <i class="fas fa-exclamation-circle text-red-400"></i>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-red-800 dark:text-red-200">An error occurred while sending your reply. Please try again.</p>
                                </div>
                            </div>
                        `;
                        
                        // Insert error message at the top of the content area
                        const contentArea = document.querySelector('.p-4.sm\\:p-6.lg\\:p-8');
                        if (contentArea) {
                            contentArea.insertBefore(errorDiv, contentArea.firstChild);
                        }
                    })
                    .finally(() => {
                        // Restore button state
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalText;
                    });
                });
            }
        });
    </script>
    
    <!-- Dark Mode Functionality -->
    <script>
        // Simple dark mode toggle
        function toggleDarkMode() {
            console.log('Toggle dark mode clicked');
            
            const html = document.documentElement;
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            const button = document.getElementById('darkModeToggle');
            
            console.log('Current dark class:', html.classList.contains('dark'));
            
            if (html.classList.contains('dark')) {
                // Switch to light mode
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                if (moonIcon) moonIcon.classList.remove('hidden');
                if (sunIcon) sunIcon.classList.add('hidden');
                if (button) {
                    button.classList.remove('text-yellow-400', 'hover:text-yellow-300');
                    button.classList.add('text-gray-400', 'hover:text-gray-500');
                }
                console.log('Switched to light mode');
            } else {
                // Switch to dark mode
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                if (moonIcon) moonIcon.classList.add('hidden');
                if (sunIcon) sunIcon.classList.remove('hidden');
                if (button) {
                    button.classList.remove('text-gray-400', 'hover:text-gray-500');
                    button.classList.add('text-yellow-400', 'hover:text-yellow-300');
                }
                console.log('Switched to dark mode');
            }
        }
        
        // Initialize on page load
        document.addEventListener('alpine:init', () => {
        Alpine.store('modals', {
            inProgressDialog: false,
            pendingDialog: false,
            resolutionDialog: false,
            resolutionNotes: '',
            closeDialog: false
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing dark mode');
            
            const html = document.documentElement;
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            const button = document.getElementById('darkModeToggle');
            
            console.log('Elements found:', {
                html: !!html,
                moonIcon: !!moonIcon,
                sunIcon: !!sunIcon,
                button: !!button
            });
            
            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme');
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const initialDarkMode = savedTheme === 'dark' || (!savedTheme && systemDark);
            
            console.log('Theme initialization:', {
                savedTheme,
                systemDark,
                initialDarkMode
            });
            
            // Apply initial theme
            if (initialDarkMode) {
                html.classList.add('dark');
                if (moonIcon) moonIcon.classList.add('hidden');
                if (sunIcon) sunIcon.classList.remove('hidden');
                if (button) {
                    button.classList.remove('text-gray-400', 'hover:text-gray-500');
                    button.classList.add('text-yellow-400', 'hover:text-yellow-300');
                }
                console.log('Applied dark mode on load');
            } else {
                html.classList.remove('dark');
                if (moonIcon) moonIcon.classList.remove('hidden');
                if (sunIcon) sunIcon.classList.add('hidden');
                if (button) {
                    button.classList.remove('text-yellow-400', 'hover:text-yellow-300');
                    button.classList.add('text-gray-400', 'hover:text-gray-500');
                }
                console.log('Applied light mode on load');
            }
        });
    function showInProgressDialog() {
            Alpine.store('modals').inProgressDialog = true;
        }
        
        function showPendingDialog() {
            Alpine.store('modals').pendingDialog = true;
        }
        
        function showResolutionDialog() {
            Alpine.store('modals').resolutionDialog = true;
        }
        
        function showCloseDialog() {
            Alpine.store('modals').closeDialog = true;
        }
        
        function confirmStatusUpdate(status) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/tickets/{{ $ticket['id'] }}/status`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = status;
            form.appendChild(statusInput);
            
            // Add form to document and submit it
            document.body.appendChild(form);
            form.submit();
        }
        
        function confirmResolution() {
            const notes = Alpine.store('modals').resolutionNotes || 'Ticket marked as handled by officer.';
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/tickets/{{ $ticket['id'] }}/status`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const statusInput = document.createElement('input');
            statusInput.type = 'hidden';
            statusInput.name = 'status';
            statusInput.value = 'resolved';
            form.appendChild(statusInput);
            
            const resolutionNotes = document.createElement('input');
            resolutionNotes.type = 'hidden';
            resolutionNotes.name = 'resolution_notes';
            resolutionNotes.value = notes;
            form.appendChild(resolutionNotes);
            
            // Add form to document and submit it
            document.body.appendChild(form);
            form.submit();
        }
    </script>
<!-- Status Update Modals -->
    <!-- In Progress Modal -->
    <div x-show="$store.modals.inProgressDialog" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-yellow-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-play text-yellow-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Start Working on This Ticket?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    This will mark the ticket as "In Progress" and show the ticket creator that you are actively working on their issue.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="confirmStatusUpdate('in_progress'); $store.modals.inProgressDialog = false" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-yellow-600 text-base font-medium text-white hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Yes, Start Working
                    </button>
                    <button type="button" @click="$store.modals.inProgressDialog = false" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Modal -->
    <div x-show="$store.modals.pendingDialog" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-orange-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-clock text-orange-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Mark as Waiting for User?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    This will mark the ticket as "Pending" and notify the ticket creator that you need their input or additional information.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="confirmStatusUpdate('pending'); $store.modals.pendingDialog = false" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Yes, Mark as Pending
                    </button>
                    <button type="button" @click="$store.modals.pendingDialog = false" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resolution Modal -->
    <div x-show="$store.modals.resolutionDialog" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-green-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-check text-green-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Mark This Ticket as Handled?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500 mb-4">
                                    This will mark the ticket as "Resolved" and notify the ticket creator that their issue has been resolved.
                                </p>
                                <label for="resolution-notes" class="block text-sm font-medium text-gray-700">What did you do to resolve this issue?</label>
                                <textarea id="resolution-notes" x-model="$store.modals.resolutionNotes" rows="3" 
                                          class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:ring-green-500 focus:border-green-500 sm:text-sm"
                                          placeholder="Please provide a brief summary of what you did to resolve this issue..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="confirmResolution(); $store.modals.resolutionDialog = false" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Yes, Mark as Handled
                    </button>
                    <button type="button" @click="$store.modals.resolutionDialog = false" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Close Ticket Modal -->
    <div x-show="$store.modals.closeDialog" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity" aria-hidden="true">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-gray-100 sm:mx-0 sm:h-10 sm:w-10">
                            <i class="fas fa-times text-gray-600"></i>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Close This Ticket?</h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">
                                    This will close the ticket and end the workflow. The ticket creator will be notified that the ticket has been closed.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" @click="confirmStatusUpdate('closed'); $store.modals.closeDialog = false" 
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-gray-600 text-base font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Yes, Close Ticket
                    </button>
                    <button type="button" @click="$store.modals.closeDialog = false" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
