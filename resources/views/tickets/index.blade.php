<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tickets - USTMS</title>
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
        .menu-item-active { @apply bg-blue-50 text-blue-600; }
        .menu-item-inactive { @apply text-gray-700 hover:bg-gray-100 group-hover:text-gray-700; }
        .menu-item-icon { @apply text-gray-500 group-hover:text-gray-700; }
        .menu-item-icon-active { @apply text-blue-600; }
        .menu-item-icon-size svg { @apply size-6 !important; }
        .menu-item-icon-inactive { @apply text-gray-500 group-hover:text-gray-700; }
        
        /* Dark Mode Styles */
        .dark body {
            background-color: #111827 !important;
        }
        
        .dark .bg-white {
            background-color: #1f2937 !important;
        }
        
        .dark .bg-gray-50 {
            background-color: #111827 !important;
        }
        
        .dark .bg-gray-100 {
            background-color: #1f2937 !important;
        }
        
        .dark .bg-blue-50 {
            background-color: #1e3a8a !important;
        }
        
        .dark .text-gray-900 {
            color: #f9fafb !important;
        }
        
        .dark .text-gray-800 {
            color: #f3f4f6 !important;
        }
        
        .dark .text-gray-700 {
            color: #d1d5db !important;
        }
        
        .dark .text-gray-600 {
            color: #9ca3af !important;
        }
        
        .dark .text-gray-500 {
            color: #6b7280 !important;
        }
        
        .dark .text-gray-400 {
            color: #4b5563 !important;
        }
        
        .dark .border-gray-200 {
            border-color: #374151 !important;
        }
        
        .dark .border-gray-300 {
            border-color: #4b5563 !important;
        }
        
        .dark .hover\:bg-gray-100:hover {
            background-color: #374151 !important;
        }
        
        .dark .hover\:bg-gray-50:hover {
            background-color: #1f2937 !important;
        }
        
        .dark .menu-item-active {
            background-color: #1e3a8a !important;
            color: #60a5fa !important;
        }
        
        .dark .menu-item-inactive {
            color: #d1d5db !important;
        }
        
        .dark .menu-item-inactive:hover {
            background-color: #374151 !important;
            color: #f3f4f6 !important;
        }
        
        .dark .menu-item-icon {
            color: #6b7280 !important;
        }
        
        .dark .menu-item-icon:hover {
            color: #9ca3af !important;
        }
        
        .dark .menu-item-icon-active {
            color: #60a5fa !important;
        }
        
        .dark .menu-item-icon-inactive {
            color: #6b7280 !important;
        }
        
        .dark .menu-item-icon-inactive:hover {
            color: #9ca3af !important;
        }
    </style>
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false }" x-cloak>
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
                
                <!-- Tickets Menu -->
                @if(auth()->user()->hasPermission('tickets.view') || auth()->user()->hasPermission('tickets.create'))
                <div class="relative" x-data="{ ticketsMenuOpen: false }">
                    <button @click="ticketsMenuOpen = !ticketsMenuOpen" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20">
                        <i class="fas fa-ticket text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300 mr-3 w-5"></i>
                        <span class="flex-1 text-left">Tickets</span>
                        <i class="fas fa-chevron-down text-blue-400 transition-transform" :class="ticketsMenuOpen ? 'rotate-180' : ''"></i>
                    </button>
                    
                    <!-- Tickets Submenu -->
                    <div x-show="ticketsMenuOpen" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="mt-1 ml-4 space-y-1">
                        
                        <!-- All Tickets -->
                        @if(auth()->user()->hasPermission('tickets.view'))
                        <a href="/tickets" class="group flex items-center w-full gap-2 px-3 py-2 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                            <i class="fas fa-list text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 w-4"></i>
                            All Tickets
                        </a>
                        @endif
                        
                        <!-- My Tickets -->
                        <a href="/tickets/my" class="group flex items-center w-full gap-2 px-3 py-2 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                            <i class="fas fa-user text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 w-4"></i>
                            My Tickets
                        </a>
                        
                        <!-- Create Ticket -->
                        @if(auth()->user()->hasPermission('tickets.create'))
                        <a href="/tickets/create" class="group flex items-center w-full gap-2 px-3 py-2 text-sm rounded-lg text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100">
                            <i class="fas fa-plus text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 w-4"></i>
                            Create Ticket
                        </a>
                        @endif
                    </div>
                </div>
                @endif
                
                <!-- SLA Dashboard -->
                @if(auth()->user()->hasPermission('sla.view'))
                <a href="/sla/dashboard" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-chart-line text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    SLA Dashboard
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
                        <input type="text" placeholder="Search..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md leading-5 bg-white dark:bg-gray-700 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-500 sm:text-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Notifications -->
                    <button class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-bell text-xl"></i>
                    </button>
                    
                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleDarkMode()" id="darkModeToggle" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i id="darkModeIcon" class="fas text-xl transition-transform duration-200 fa-moon"></i>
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
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mr-2"></i>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">Tickets</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>

            <!-- Tickets Content -->
            <div class="p-4 sm:p-6 lg:p-8">
                <!-- Header Section -->
                <div class="mb-8 flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Tickets</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Manage and track all support tickets. 
                            @if($tickets->hasPages())
                                Showing {{ $tickets->firstItem() }}-{{ $tickets->lastItem() }} of {{ $tickets->total() }} tickets.
                            @else
                                {{ $tickets->count() }} total tickets.
                            @endif
                        </p>
                    </div>
                    <a href="/tickets/create" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-2"></i>
                        Create Ticket
                    </a>
                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-check-circle text-green-400"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-green-800 dark:text-green-200">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Filters and Controls -->
                <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <form method="GET" action="{{ route('tickets.index') }}" class="flex gap-2">
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Search tickets..." 
                                   class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                    
                    <!-- Filters and Per Page -->
                    <div class="flex items-center gap-4">
                        <!-- Status Filter -->
                        <form method="GET" action="{{ route('tickets.index') }}" class="flex items-center gap-2">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            
                            <select name="status" 
                                    onchange="this.form.submit()"
                                    class="block px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="">All Status</option>
                                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                                <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </form>
                        
                        <!-- Per Page -->
                        <form method="GET" action="{{ route('tickets.index') }}" class="flex items-center gap-2">
                            @if(request('search'))
                                <input type="hidden" name="search" value="{{ request('search') }}">
                            @endif
                            @if(request('status'))
                                <input type="hidden" name="status" value="{{ request('status') }}">
                            @endif
                            
                            <select name="per_page" 
                                    onchange="this.form.submit()"
                                    class="block px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm text-gray-900 dark:text-gray-100 bg-white dark:bg-gray-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <option value="5" {{ request('per_page') == '5' ? 'selected' : '' }}>5 per page</option>
                                <option value="10" {{ request('per_page') == '10' || !request('per_page') ? 'selected' : '' }}>10 per page</option>
                                <option value="25" {{ request('per_page') == '25' ? 'selected' : '' }}>25 per page</option>
                                <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 per page</option>
                            </select>
                        </form>
                    </div>
                </div>

                <!-- Tickets Table -->
                <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg border border-gray-200 dark:border-gray-700">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Ticket Number
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Title
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Category
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Department
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Priority
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        SLA
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Created By
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Created At
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($tickets as $ticket)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                                            {{ $ticket->ticket_number }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                            <a href="/tickets/{{ $ticket->id }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                                {{ $ticket->title }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $ticket->category->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($ticket->department->name == 'IT Department') bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400
                                                @elseif($ticket->department->name == 'Human Resources') bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400
                                                @elseif($ticket->department->name == 'Computer Science') bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400
                                                @elseif($ticket->department->name == 'Business Administration') bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400 @endif">
                                                {{ $ticket->department->name ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($ticket->priority == 'urgent') bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400
                                                @elseif($ticket->priority == 'high') bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400
                                                @elseif($ticket->priority == 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400
                                                @else bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400 @endif">
                                                {{ ucfirst($ticket->priority) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($ticket->status == 'open') bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400
                                                @elseif($ticket->status == 'assigned') bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400
                                                @elseif($ticket->status == 'in_progress') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400
                                                @elseif($ticket->status == 'pending') bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400
                                                @elseif($ticket->status == 'resolved') bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400
                                                @elseif($ticket->status == 'closed') bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400 @endif">
                                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($ticket->sla_status)
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $ticket->getSlaStatusColor() }}">
                                                    <i class="fas {{ $ticket->getSlaStatusIcon() }} mr-1"></i>
                                                    {{ ucfirst(str_replace('_', ' ', $ticket->sla_status)) }}
                                                </span>
                                            @else
                                                <span class="text-gray-400 text-xs">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $ticket->user->name ?? 'Unknown' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $ticket->created_at->format('M j, Y g:i A') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('tickets.show', $ticket->id) }}" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                
                                                <!-- Assign Icon - Only for Directors -->
                                                @if(auth()->user()->isDirector())
                                                    <button onclick="openAssignModal({{ $ticket->id }})" class="text-purple-600 hover:text-purple-900 dark:text-purple-400 dark:hover:text-purple-300" title="Assign Ticket">
                                                        <i class="fas fa-user-plus"></i>
                                                    </button>
                                                @endif
                                                
                                                <!-- Edit Icon - Only for Ticket Creator (if not assigned) -->
                                                @if(auth()->user()->id === $ticket->user_id && !$ticket->assigned_to)
                                                    <a href="{{ route('tickets.edit', $ticket->id) }}" class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-12 text-center">
                                            <div class="text-center">
                                                <i class="fas fa-ticket text-gray-400 text-4xl mb-4"></i>
                                                <p class="text-gray-500 dark:text-gray-400 text-lg font-medium">No tickets found</p>
                                                <p class="text-gray-400 dark:text-gray-500 text-sm mt-2">Create your first ticket to get started.</p>
                                                <a href="/tickets/create" class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                                    <i class="fas fa-plus mr-2"></i>
                                                    Create Ticket
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if($tickets->hasPages())
                    <div class="mt-6">
                        <nav class="flex items-center justify-between">
                            <div class="flex-1 flex justify-between sm:hidden">
                                <!-- Mobile pagination -->
                                @if($tickets->onFirstPage())
                                    <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 rounded-md">
                                        Previous
                                    </span>
                                @else
                                    <a href="{{ $tickets->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                                        Previous
                                    </a>
                                @endif

                                @if($tickets->hasMorePages())
                                    <a href="{{ $tickets->nextPageUrl() }}" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                                        Next
                                    </a>
                                @else
                                    <span class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium text-gray-700 bg-white dark:bg-gray-800 dark:border-gray-600 dark:text-gray-300 rounded-md">
                                        Next
                                    </span>
                                @endif
                            </div>
                            
                            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        Showing
                                        <span class="font-medium">{{ $tickets->firstItem() }}</span>
                                        to
                                        <span class="font-medium">{{ $tickets->lastItem() }}</span>
                                        of
                                        <span class="font-medium">{{ $tickets->total() }}</span>
                                        results
                                    </p>
                                </div>
                                <div>
                                    {{ $tickets->links('pagination::tailwind') }}
                                </div>
                            </div>
                        </nav>
                    </div>
                @endif
            </div>
        </main>
    </div>

    <!-- Assignment Modal -->
    <div id="assignModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
            <div class="mt-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Assign Ticket</h3>
                    <button onclick="closeAssignModal()" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="mt-4">
                    <form id="assignForm" onsubmit="assignTicket(event)">
                        @csrf
                        <input type="hidden" id="ticketId" name="ticket_id">
                        
                        <div class="mb-4">
                            <label for="assigned_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Assign To
                            </label>
                            <select id="assigned_to" name="assigned_to" required
                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">Select Staff Member</option>
                            </select>
                        </div>
                        
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeAssignModal()" 
                                    class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                Cancel
                            </button>
                            <button type="submit" 
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                Assign
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentTicketId = null;

        function openAssignModal(ticketId) {
            currentTicketId = ticketId;
            document.getElementById('ticketId').value = ticketId;
            document.getElementById('assignModal').classList.remove('hidden');
            
            // Load department staff
            loadDepartmentStaff(ticketId);
        }

        function closeAssignModal() {
            document.getElementById('assignModal').classList.add('hidden');
            document.getElementById('assignForm').reset();
            currentTicketId = null;
        }

        function loadDepartmentStaff(ticketId) {
            console.log('Loading department staff for ticket:', ticketId);
            console.log('Current user department:', '{{ auth()->user()->department }}');
            
            const select = document.getElementById('assigned_to');
            
            // Clear existing options
            select.innerHTML = '<option value="">Select Staff Member</option>';
            
            // Add "Assign to self" option
            select.innerHTML += '<option value="self">Assign to Self</option>';
            
            // Add IT Department staff members (hardcoded for now)
            @php
                $itStaff = \Modules\Auth\Models\User::where(function($query) {
                    $query->where('department', 'IT Department')
                          ->orWhere('department_id', 'IT Department');
                })
                ->where('user_type', 'staff')
                ->where('employment_status', 'active')
                ->where('is_active', true)
                ->where('id', '!=', auth()->id())
                ->get(['id', 'name']);
            @endphp
            
            @foreach($itStaff as $staff)
                select.innerHTML += '<option value="{{ $staff->id }}">{{ $staff->name }}</option>';
            @endforeach
            
            console.log('Staff loaded successfully');
        }

        function assignTicket(event) {
            event.preventDefault();
            
            const formData = new FormData(document.getElementById('assignForm'));
            const assignedTo = formData.get('assigned_to');
            
            console.log('Assigning ticket:', currentTicketId);
            console.log('Assigning to:', assignedTo);
            console.log('Form data:', Object.fromEntries(formData));
            
            // Use FormData properly for Laravel
            fetch(`/tickets/${currentTicketId}/assign`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    closeAssignModal();
                    location.reload();
                } else {
                    alert(data.message || 'Failed to assign ticket');
                }
            })
            .catch(error => {
                console.error('Error assigning ticket:', error);
                alert('Failed to assign ticket: ' + error.message);
            });
        }

        // Dark mode functionality
        function toggleDarkMode() {
            const body = document.body;
            const icon = document.getElementById('darkModeIcon');
            const isDark = body.classList.contains('dark');
            
            if (isDark) {
                body.classList.remove('dark');
                icon.classList.remove('fa-sun', 'text-yellow-500');
                icon.classList.add('fa-moon');
                localStorage.setItem('darkMode', 'false');
            } else {
                body.classList.add('dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun', 'text-yellow-500');
                localStorage.setItem('darkMode', 'true');
            }
        }

        // Initialize dark mode on page load
        document.addEventListener('DOMContentLoaded', function() {
            const darkMode = localStorage.getItem('darkMode') === 'true';
            const icon = document.getElementById('darkModeIcon');
            
            if (darkMode) {
                document.body.classList.add('dark');
                icon.classList.remove('fa-moon');
                icon.classList.add('fa-sun', 'text-yellow-500');
            }
        });
    </script>
</body>
</html>
