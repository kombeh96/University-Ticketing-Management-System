<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $department->name }} - Department Dashboard - USTMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
        .menu-item { @apply relative flex items-center w-full gap-3 px-3 py-2 font-medium rounded-lg text-sm; }
        .menu-item-active { @apply bg-blue-50 text-blue-600 dark:bg-blue-900/12 dark:text-blue-400; }
        .menu-item-inactive { @apply text-gray-700 hover:bg-gray-100 group-hover:text-gray-700 dark:text-gray-300 dark:hover:bg-white/5 dark:hover:text-gray-300; }
        .menu-item-icon { @apply text-gray-500 group-hover:text-gray-700 dark:text-gray-400; }
        .menu-item-icon-active { @apply text-blue-600 dark:text-blue-400; }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900" x-data="{ sidebarOpen: false, editModalOpen: false, darkMode: false }" x-init="window.departmentApp = $data">
    <div class="flex">
        <!-- Sidebar -->
        <aside x-cloak :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0">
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
            <x-sidebar />
    </aside>    
            <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ auth()->user()->roles->first()->name ?? 'User' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full text-left text-sm text-gray-700 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 ml-64 overflow-hidden">
            <!-- Top Navigation Bar -->
            <header class="sticky top-0 z-40 bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between h-16 px-4 sm:px-6 lg:px-8">
                    <!-- Mobile menu button -->
                    <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <!-- Left side items -->
                    <div class="flex items-center">
                        <a href="{{ route('admin.departments.unified.index') }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300 mr-4">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                        <div>
                            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">{{ $department->name }}</h1>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $department->code }} - Department Dashboard</p>
                        </div>
                    </div>
                    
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
                        <button @click="darkMode = !darkMode" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'" class="text-xl"></i>
                        </button>
                        
                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                                <span class="ml-3 text-gray-700 dark:text-gray-200 font-medium">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                            </button>
                            
                            <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100" x-transition:leave-end="transform opacity-0 scale-95" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5">
                                <div class="py-1">
                                    <div class="px-4 py-2 text-sm text-gray-700 dark:text-gray-300 border-b border-gray-100 dark:border-gray-700">
                                        <div class="font-medium">{{ auth()->user()->name }}</div>
                                        <div class="text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</div>
                                    </div>
                                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                        <i class="fas fa-user mr-2"></i> Profile
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto">
                <!-- Page Header with Breadcrumb -->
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
                                        <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <a href="/admin/departments" class="ml-2 text-sm font-medium text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">
                                            Departments
                                        </a>
                                    </div>
                                </li>
                                <li>
                                    <div class="flex items-center">
                                        <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                                        </svg>
                                        <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">{{ $department->name }}</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="px-4 sm:px-6 lg:px-8">
                    <!-- Department Info Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-16 h-16 bg-{{ $analytics['color'] ?? 'gray' }}-100 dark:bg-{{ $analytics['color'] ?? 'gray' }}-900/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-building text-{{ $analytics['color'] ?? 'gray' }}-600 dark:text-{{ $analytics['color'] ?? 'gray' }}-400 text-2xl"></i>
                                </div>
                                <div class="ml-6">
                                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $department->name }}</h2>
                                    <p class="text-gray-600 dark:text-gray-300">{{ $department->description }}</p>
                                    <div class="mt-2 flex items-center space-x-4">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-user mr-1"></i>
                                            Manager: {{ $department->manager ? $department->manager->name : 'Unassigned' }}
                                        </span>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-envelope mr-1"></i>
                                            {{ $department->email ?? 'No email' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full {{ $department->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400' }}">
                                    {{ $department->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                @if(auth()->user()->hasPermission('departments.manage'))
                                <button @click="editModalOpen = true" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors">
                                    <i class="fas fa-edit mr-2"></i>
                                    Edit Department
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Statistics Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-ticket text-blue-600 dark:text-blue-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Tickets</p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $analytics['total_tickets'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-spinner text-yellow-600 dark:text-yellow-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Active Tickets</p>
                                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $analytics['active_tickets'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Resolved Today</p>
                                    <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $analytics['resolved_today'] }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <div class="flex items-center">
                                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/20 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-purple-600 dark:text-purple-400"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg Resolution Time</p>
                                    <p class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $analytics['average_resolution_time'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                        <!-- Priority Breakdown -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Priority Breakdown</h3>
                            <div class="space-y-3">
                                @foreach($analytics['priority_breakdown'] as $priority => $count)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-3 
                                            @if($priority == 'critical') bg-red-500
                                            @elseif($priority == 'high') bg-orange-500
                                            @elseif($priority == 'medium') bg-yellow-500
                                            @else bg-green-500 @endif">
                                        </div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ ucfirst($priority) }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-3">
                                            @php
                                                $priorityColor = 'green';
                                                if ($priority == 'critical') $priorityColor = 'red';
                                                elseif ($priority == 'high') $priorityColor = 'orange';
                                                elseif ($priority == 'medium') $priorityColor = 'yellow';
                                            @endphp
                                            <div class="bg-{{ $priorityColor }}-500 h-2 rounded-full" 
                                                 style="width: {{ $analytics['total_tickets'] > 0 ? ($count / $analytics['total_tickets'] * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $count }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Status Breakdown -->
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Status Breakdown</h3>
                            <div class="space-y-3">
                                @foreach($analytics['status_breakdown'] as $status => $count)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-3 h-3 rounded-full mr-3 
                                            @if($status == 'open') bg-blue-500
                                            @elseif($status == 'assigned') bg-purple-500
                                            @elseif($status == 'in-progress') bg-yellow-500
                                            @elseif($status == 'pending') bg-orange-500
                                            @elseif($status == 'resolved') bg-green-500
                                            @else bg-gray-500 @endif">
                                        </div>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ ucfirst(str_replace('-', ' ', $status)) }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="w-32 bg-gray-200 dark:bg-gray-700 rounded-full h-2 mr-3">
                                            @php
                                                $colorClass = 'gray';
                                                if ($status == 'open') $colorClass = 'blue';
                                                elseif ($status == 'assigned') $colorClass = 'purple';
                                                elseif ($status == 'in-progress') $colorClass = 'yellow';
                                                elseif ($status == 'pending') $colorClass = 'orange';
                                                elseif ($status == 'resolved') $colorClass = 'green';
                                            @endphp
                                            <div class="bg-{{ $colorClass }}-500 h-2 rounded-full" 
                                                 style="width: {{ $analytics['total_tickets'] > 0 ? ($count / $analytics['total_tickets'] * 100) : 0 }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $count }}</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Recent Activity</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ticket</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Priority</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Assigned To</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Updated</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($analytics['recent_activity'] as $ticket)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">#{{ $ticket->id }} {{ $ticket->title }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($ticket->status == 'open') bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-800
                                                @elseif($ticket->status == 'assigned') bg-purple-500
                                                @elseif($ticket->status == 'in-progress') bg-yellow-500
                                                @elseif($ticket->status == 'pending') bg-orange-500
                                                @elseif($ticket->status == 'resolved') bg-green-500
                                                @else bg-gray-500 @endif">
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                                @if($ticket->priority == 'critical') bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-800
                                                @elseif($ticket->priority == 'high') bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-800
                                                @elseif($ticket->priority == 'medium') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-800
                                                @elseif($ticket->priority == 'low') bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-800
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-800 @endif">
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $ticket->assignedTo ? $ticket->assignedTo->name : 'Unassigned' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            {{ $ticket->updated_at->format('M j, Y g:i A') }}
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                            <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-2"></i>
                                            <p>No recent activity found</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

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

    <!-- Edit Department Modal -->
    @if(auth()->user()->hasPermission('departments.manage'))
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50" @click="editModalOpen = false">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800" @click.stop>
            <div class="mt-3">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">Edit Department</h3>
                <div class="mt-4">
                    <form id="editForm" onsubmit="updateDepartment(event)">
                        <input type="hidden" name="_method" value="PUT">
                        <input type="hidden" name="id" value="{{ $department->id }}">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Name *</label>
                            <input type="text" name="name" value="{{ $department->name }}" required class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Code *</label>
                            <input type="text" name="code" value="{{ $department->code }}" required maxlength="10" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description</label>
                            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">{{ $department->description }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Manager</label>
                            <select name="manager_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                                <option value="">Select Manager</option>
                                @foreach($users ?? [] as $user)
                                <option value="{{ $user->id }}" {{ $department->manager_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                            <input type="email" name="email" value="{{ $department->email ?? '' }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phone</label>
                            <input type="text" name="phone" value="{{ $department->phone ?? '' }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Location</label>
                            <input type="text" name="location" value="{{ $department->location ?? '' }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="is_active" value="1" {{ $department->is_active ? 'checked' : '' }} class="mr-2">
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Active</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" @click="editModalOpen = false" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition-colors">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif

    <script>
        function updateDepartment(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const id = formData.get('id');
            
            // Show loading state
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
            submitButton.disabled = true;
            
            console.log('Updating department ID:', id);
            console.log('Form data:', Object.fromEntries(formData));
            
            fetch(`/admin/departments/unified/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(Object.fromEntries(formData))
            })
            .then(response => {
                console.log('Response status:', response.status);
                console.log('Response headers:', response.headers);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Close modal using global Alpine.js data
                    if (window.departmentApp) {
                        window.departmentApp.editModalOpen = false;
                    }
                    // Refresh page after a short delay
                    setTimeout(() => {
                        location.reload();
                    }, 500);
                } else {
                    // Show error message
                    alert(data.message || 'Error updating department');
                    // Reset button
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                }
            })
            .catch(error => {
                console.error('Fetch error:', error);
                console.error('Error details:', error.message);
                alert('Network error: ' + error.message + '. Please try again.');
                // Reset button
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        }
    </script>
</body>
</html>
