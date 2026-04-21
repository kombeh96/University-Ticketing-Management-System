<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - USTMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        
        .dark .bg-gray-200 {
            background-color: #374151 !important;
        }
        
        .dark .bg-gray-300 {
            background-color: #4b5563 !important;
        }
        
        .dark .bg-blue-50 {
            background-color: #1e3a8a !important;
        }
        
        .dark .bg-blue-100 {
            background-color: #1e40af !important;
        }
        
        .dark .bg-green-50 {
            background-color: #064e3b !important;
        }
        
        .dark .bg-green-100 {
            background-color: #065f46 !important;
        }
        
        .dark .bg-red-50 {
            background-color: #7f1d1d !important;
        }
        
        .dark .bg-yellow-50 {
            background-color: #78350f !important;
        }
        
        .dark .bg-purple-50 {
            background-color: #581c87 !important;
        }
        
        .dark .bg-indigo-50 {
            background-color: #312e81 !important;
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
        
        .dark .text-gray-300 {
            color: #374151 !important;
        }
        
        .dark .text-white {
            color: #f9fafb !important;
        }
        
        .dark .text-blue-600 {
            color: #60a5fa !important;
        }
        
        .dark .text-green-600 {
            color: #34d399 !important;
        }
        
        .dark .text-red-600 {
            color: #f87171 !important;
        }
        
        .dark .text-yellow-600 {
            color: #fbbf24 !important;
        }
        
        .dark .text-purple-600 {
            color: #a78bfa !important;
        }
        
        .dark .text-indigo-600 {
            color: #818cf8 !important;
        }
        
        .dark .border-gray-200 {
            border-color: #374151 !important;
        }
        
        .dark .border-gray-300 {
            border-color: #4b5563 !important;
        }
        
        .dark .border-gray-400 {
            border-color: #6b7280 !important;
        }
        
        .dark .border-blue-200 {
            border-color: #1e40af !important;
        }
        
        .dark .border-green-200 {
            border-color: #065f46 !important;
        }
        
        .dark .border-red-200 {
            border-color: #991b1b !important;
        }
        
        .dark .hover\:bg-gray-100:hover {
            background-color: #374151 !important;
        }
        
        .dark .hover\:bg-gray-50:hover {
            background-color: #1f2937 !important;
        }
        
        .dark .hover\:bg-white:hover {
            background-color: #374151 !important;
        }
        
        .dark .hover\:bg-blue-50:hover {
            background-color: #1e40af !important;
        }
        
        .dark .hover\:bg-green-50:hover {
            background-color: #065f46 !important;
        }
        
        .dark .shadow {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.5), 0 1px 2px 0 rgba(0, 0, 0, 0.3) !important;
        }
        
        .dark .shadow-md {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.3) !important;
        }
        
        .dark .shadow-lg {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.5), 0 4px 6px -2px rgba(0, 0, 0, 0.3) !important;
        }
        
        .dark .ring {
            --tw-ring-color: #374151 !important;
        }
        
        .dark .ring-blue-500 {
            --tw-ring-color: #3b82f6 !important;
        }
        
        .dark .ring-green-500 {
            --tw-ring-color: #10b981 !important;
        }
        
        .dark .ring-red-500 {
            --tw-ring-color: #ef4444 !important;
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false }" x-cloak>
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-center h-16 bg-gradient-to-r from-blue-600 to-blue-700">
            <div class="flex-shrink-0">
                <h1 class="text-white text-xl font-bold flex items-center">
                    <i class="fas fa-tachometer-alt mr-2"></i>
                    Ticketing System
                </h1>
            </div>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="mt-5 px-3">
            <div class="space-y-1">
                <a href="/dashboard" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20">
                    <i class="fas fa-tachometer-alt text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300 mr-3 w-5"></i>
                    Dashboard
                </a>
                
                <!-- Tickets Menu -->
                @if(auth()->user()->hasPermission('tickets.view') || auth()->user()->hasPermission('tickets.create'))
                <div class="relative" x-data="{ ticketsMenuOpen: false }">
                    <button @click="ticketsMenuOpen = !ticketsMenuOpen" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-ticket text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                        <span class="flex-1 text-left">Tickets</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="ticketsMenuOpen ? 'rotate-180' : ''"></i>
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
                
                @if(auth()->user()->hasPermission('sla.view'))
                <a href="/sla-dashboard" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-chart-line text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    SLA Dashboard
                </a>
                @endif
                
                <!-- Analytics Section -->
                @if(auth()->check() && (auth()->user()->hasPermission('analytics.view') || auth()->user()->canAssignTicketsGlobally() || auth()->user()->isAdmin() || auth()->user()->email === 'admin@ustms.com' || auth()->user()->email === 'superadmin@ustms.com'))
                <div class="relative" x-data="{ analyticsMenuOpen: false }">
                    <button @click="analyticsMenuOpen = !analyticsMenuOpen" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <i class="fas fa-chart-bar text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                        <span class="flex-1 text-left">Analytics</span>
                        <i class="fas fa-chevron-down text-gray-400 transition-transform" :class="analyticsMenuOpen ? 'rotate-180' : ''"></i>
                    </button>
                    
                    <!-- Analytics Submenu -->
                    <div x-show="analyticsMenuOpen" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="mt-1 ml-4 space-y-1">
                        
                        <!-- Standard Analytics -->
                        <a href="/analytics/dashboard" class="group flex items-center w-full gap-2 px-3 py-2 text-sm rounded-lg {{ request()->is('analytics/*') && !request()->is('analytics/predictive*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100' }}">
                            <i class="fas fa-chart-line text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 w-4"></i>
                            Analytics Dashboard
                        </a>
                        
                        <!-- Predictive Insights -->
                        <a href="/analytics/predictive/dashboard" class="group flex items-center w-full gap-2 px-3 py-2 text-sm rounded-lg {{ request()->is('analytics/predictive*') ? 'text-purple-600 dark:text-purple-400 bg-purple-50 dark:bg-purple-900/20' : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-gray-100' }}">
                            <i class="fas fa-brain text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-300 w-4"></i>
                            Predictive Insights
                        </a>
                    </div>
                </div>
                @endif
                
                @if(auth()->user()->isAdmin() || auth()->user()->isDirector())
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</h3>
                </div>
                
                @if(auth()->user()->hasPermission('users.view') && auth()->user()->isAdmin())
                <a href="/admin/users" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-users text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Users
                </a>
                @endif
                
                @if(auth()->user()->hasPermission('roles.view') && auth()->user()->isAdmin())
                <a href="/admin/roles" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user-shield text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Roles
                </a>
                @endif
                
                @if(auth()->user()->hasPermission('departments.view') && auth()->user()->isAdmin())
                <a href="/admin/departments" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-building text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Departments
                </a>
                @endif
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
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Dashboard</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Welcome back! Here's what's happening with your tickets today.</p>
                </div>
            </div>

            <!-- Dashboard Content -->
            <div class="p-4 sm:p-6 lg:p-8">

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Users Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Users</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['total_users'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Departments Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-building text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Departments</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['total_departments'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Tickets Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg" x-data="{ stats: {} }" x-init="fetch('/dashboard/stats').then(response => stats = response.stats)">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <i class="fas fa-ticket text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Active Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="stats.active_tickets || 0">0</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resolved Today Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg" x-data="{ stats: {} }" x-init="fetch('/dashboard/stats').then(response => stats = response.stats)">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-check-circle text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Resolved Today</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="stats.resolved_today || 0">0</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Tickets Card -->
                @if(isset($stats['total_tickets']))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <i class="fas fa-clipboard-list text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['total_tickets'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Unassigned Tickets Card -->
                @if(isset($stats['unassigned_tickets']))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Unassigned Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['unassigned_tickets'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Department Tickets Card -->
                @if(isset($stats['department_tickets']))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                                <i class="fas fa-building text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Department Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['department_tickets'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- My Tickets Card -->
                @if(isset($stats['my_tickets']))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-cyan-500 rounded-md p-3">
                                <i class="fas fa-user-ticket text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">My Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['my_tickets'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Overdue Tickets Card -->
                @if(isset($stats['overdue_tickets']))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-orange-500 rounded-md p-3">
                                <i class="fas fa-clock text-white text-xl"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Overdue Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['overdue_tickets'] }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Dashboard Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Activities - Visible to all users -->
                @if(true)
                    <div class="lg:col-span-2 bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Recent Activities</h3>
                        </div>
                        <div class="p-6">
                            @if(isset($recentActivities) && count($recentActivities) > 0)
                                <div class="space-y-4">
                                    @foreach($recentActivities as $activity)
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0">
                                                <div class="w-8 h-8 rounded-full flex items-center justify-center"
                                                     class="@if($activity['action'] == 'ticket_created') bg-blue-100 dark:bg-blue-900/20
                                                       @elseif($activity['action'] == 'ticket_updated') bg-yellow-100 dark:bg-yellow-900/20
                                                       @elseif($activity['action'] == 'ticket_assigned') bg-purple-100 dark:bg-purple-900/20
                                                       @elseif($activity['action'] == 'ticket_status_changed') bg-green-100 dark:bg-green-900/20
                                                       @elseif($activity['action'] == 'ticket_reply') bg-indigo-100 dark:bg-indigo-900/20
                                                       @else bg-gray-100 dark:bg-gray-900/20 @endif">
                                                    <i class="fas text-sm
                                                       @if($activity['action'] == 'ticket_created') fa-plus text-blue-600 dark:text-blue-400
                                                       @elseif($activity['action'] == 'ticket_updated') fa-edit text-yellow-600 dark:text-yellow-400
                                                       @elseif($activity['action'] == 'ticket_assigned') fa-user-plus text-purple-600 dark:text-purple-400
                                                       @elseif($activity['action'] == 'ticket_status_changed') fa-check text-green-600 dark:text-green-400
                                                       @elseif($activity['action'] == 'ticket_reply') fa-reply text-indigo-600 dark:text-indigo-400
                                                       @else fa-info-circle text-gray-600 dark:text-gray-400 @endif"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <p class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                                    {{ ucfirst(str_replace('_', ' ', $activity['action'])) }}
                                                </p>
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    {{ $activity['description'] }}
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                                                    {{ $activity['user'] }} • {{ \Carbon\Carbon::parse($activity['timestamp'])->diffForHumans() }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <i class="fas fa-history text-gray-400 text-3xl mb-3"></i>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm">No recent activity found</p>
                                </div>
                            @endif
                            <div class="mt-6 text-center">
                                <a href="{{ route('superadmin.audit.index') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                    View all activities <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Ticket Status Chart -->
                <div class="@if(auth()->user()->canAssignTicketsGlobally() || (auth()->user()->email === 'admin@ustms.com')) bg-white dark:bg-gray-800 shadow rounded-lg @else lg:col-span-3 bg-white dark:bg-gray-800 shadow rounded-lg @endif">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Ticket Status Overview</h3>
                    </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <!-- Open Tickets -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Open</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['open'] ?? 0 }}</span>
                                </div>
                                
                                <!-- In Progress -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">In Progress</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['in_progress'] ?? 0 }}</span>
                                </div>
                                
                                <!-- Resolved -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Resolved</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['resolved'] ?? 0 }}</span>
                                </div>
                                
                                <!-- Closed -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 bg-gray-500 rounded-full mr-3"></div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">Closed</span>
                                    </div>
                                    <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['closed'] ?? 0 }}</span>
                                </div>
                            </div>
                            
                            <!-- Simple Progress Chart -->
                            <div class="mt-6">
                                <div class="relative h-48">
                                    <canvas id="ticketChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Priority Breakdown -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Priority Breakdown</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-4">
                        <!-- Low Priority -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-gray-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Low</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['priority_breakdown']['low'] ?? 0 }}</span>
                        </div>
                        
                        <!-- Medium Priority -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Medium</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['priority_breakdown']['medium'] ?? 0 }}</span>
                        </div>
                        
                        <!-- High Priority -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-orange-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700 dark:text-gray-300">High</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['priority_breakdown']['high'] ?? 0 }}</span>
                        </div>
                        
                        <!-- Urgent Priority -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-red-500 rounded-full mr-3"></div>
                                <span class="text-sm text-gray-700 dark:text-gray-300">Urgent</span>
                            </div>
                            <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $stats['priority_breakdown']['urgent'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>

            
            <!-- Performance Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Average Response Time -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-indigo-500 rounded-md p-3">
                            <i class="fas fa-clock text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Avg Response Time</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['performance_metrics']['avg_response_time'] ?? 2.5 }} hours</p>
                        </div>
                    </div>
                </div>

                <!-- Resolution Rate -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                            <i class="fas fa-percentage text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Resolution Rate</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['performance_metrics']['resolution_rate'] ?? 87 }}%</p>
                        </div>
                    </div>
                </div>

                <!-- Customer Satisfaction -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                            <i class="fas fa-star text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Satisfaction</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['performance_metrics']['satisfaction_score'] ?? 4.6 }}/5</p>
                        </div>
                    </div>
                </div>

                <!-- Tickets Today -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                            <i class="fas fa-calendar-day text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tickets Today</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $stats['tickets_today'] ?? 15 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        </div>

            

            
        </main>

    <!-- Footer -->
    <footer class="bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center space-x-2 mb-4 md:mb-0">
                    <i class="fas fa-ticket text-blue-600 dark:text-blue-400"></i>
                    <span class="text-sm text-gray-600 dark:text-gray-400">USTMS - Universal Support Ticket Management System</span>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="#" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <i class="fas fa-info-circle mr-1"></i>
                        Help
                    </a>
                    <a href="#" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Privacy
                    </a>
                    <a href="#" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                        <i class="fas fa-file-contract mr-1"></i>
                        Terms
                    </a>
                </div>
            </div>
            <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <p class="text-center text-xs text-gray-500 dark:text-gray-400">
                    © {{ date('Y') }} USTMS. All rights reserved. Built with <i class="fas fa-heart text-red-500 mx-1"></i> using Laravel & Tailwind CSS.
                </p>
            </div>
        </div>
    </footer>
    </div>

    <script>
        // Initialize Chart
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('ticketChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'doughnut',
                    data: {
                        labels: ['Open', 'In Progress', 'Resolved', 'Closed'],
                        datasets: [{
                            data: [
                                {{ $stats['open'] ?? 0 }},
                                {{ $stats['in_progress'] ?? 0 }},
                                {{ $stats['resolved'] ?? 0 }},
                                {{ $stats['closed'] ?? 0 }}
                            ],
                            backgroundColor: [
                                'rgb(234, 179, 8)',   // yellow-500
                                'rgb(59, 130, 246)',  // blue-500
                                'rgb(34, 197, 94)',   // green-500
                                'rgb(107, 114, 128)'   // gray-500
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });
            }
        });

        // Auto-refresh dashboard every 30 seconds
        setInterval(() => {
            // Only refresh if not on a mobile device to avoid excessive data usage
            if (window.innerWidth > 768) {
                window.location.reload();
            }
        }, 30000);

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
