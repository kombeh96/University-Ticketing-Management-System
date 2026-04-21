<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Ticket - USTMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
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
                
                <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
                    <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Management</h3>
                </div>
                
                <a href="{{ route('profile.edit') }}" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <i class="fas fa-user text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                    Profile
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    @csrf
                    <button type="submit" class="flex items-center w-full gap-3 text-left">
                        <i class="fas fa-sign-out-alt text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
                        Sign out
                    </button>
                </form>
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
                    
                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleDarkMode()" 
                            id="darkModeToggle"
                            class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i id="moonIcon" class="fas fa-moon text-xl"></i>
                        <i id="sunIcon" class="fas fa-sun text-xl hidden"></i>
                    </button>
                    
                    <!-- Notifications -->
                    <div class="relative" x-data="{ notificationsOpen: false }">
                        <button @click="notificationsOpen = !notificationsOpen" class="p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 relative">
                            <i class="fas fa-bell text-xl"></i>
                        </button>
                    </div>
                    
                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                            <span class="ml-3 text-gray-700 dark:text-gray-200 font-medium">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down ml-2 text-gray-400"></i>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1">
            <!-- Page Header -->
            <div class="bg-white dark:bg-gray-800 shadow-sm border-b border-gray-200 dark:border-gray-700">
                <div class="px-4 sm:px-6 lg:px-8 py-4">
                    <!-- Breadcrumb -->
                    <nav class="flex" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="/dashboard" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
                                    <i class="fas fa-home mr-2"></i>
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <a href="/tickets" class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">Tickets</a>
                                </div>
                            </li>
                            <li aria-current="page">
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 mx-2"></i>
                                    <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">Edit Ticket</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    
                    <!-- Page Title -->
                    <div class="mt-4">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Edit Ticket</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Update ticket information</p>
                    </div>
                </div>
            </div>
            
            <!-- Form Content -->
            <div class="p-4 sm:p-6 lg:p-8">

                <!-- Edit Ticket Form -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                    <div class="px-4 py-5 sm:px-6 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                            Ticket Information
                        </h3>
                    </div>
                    <div class="p-6">
                        <form method="POST" action="{{ route('tickets.update', $ticket->id) }}" enctype="multipart/form-data" class="space-y-6">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="sm:col-span-2">
                                    <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Ticket Title *</label>
                                    <div class="mt-1">
                                        <input id="title" name="title" type="text" value="{{ old('title', $ticket->title) }}" required
                                            class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    @error('title')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Category *</label>
                                    <div class="mt-1">
                                        <select id="category_id" name="category_id" required
                                                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Select a category</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $ticket->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('category_id')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="priority" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Priority *</label>
                                    <div class="mt-1">
                                        <select id="priority" name="priority" required
                                                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="low" {{ old('priority', $ticket->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                            <option value="medium" {{ old('priority', $ticket->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="high" {{ old('priority', $ticket->priority) == 'high' ? 'selected' : '' }}>High</option>
                                            <option value="urgent" {{ old('priority', $ticket->priority) == 'urgent' ? 'selected' : '' }}>Urgent</option>
                                        </select>
                                    </div>
                                    @error('priority')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="department_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Department *</label>
                                    <div class="mt-1">
                                        <select id="department_id" name="department_id" required
                                                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Select a department</option>
                                            @foreach($categories->groupBy('department_id') as $deptId => $cats)
                                                @if($deptId)
                                                    <option value="{{ $deptId }}" {{ old('department_id', $ticket->department_id) == $deptId ? 'selected' : '' }}>
                                                        {{ $cats->first()->department->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('department_id')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="assigned_to" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Assigned To</label>
                                    <div class="mt-1">
                                        <select id="assigned_to" name="assigned_to"
                                                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="">Unassigned</option>
                                            @if(auth()->user()->hasPermission('manage-tickets'))
                                                <!-- Load all users for assignment -->
                                                @foreach(App\Models\User::where('id', '!=', auth()->id())->get() as $user)
                                                    <option value="{{ $user->id }}" {{ old('assigned_to', $ticket->assigned_to) == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    @error('assigned_to')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description *</label>
                                    <div class="mt-1">
                                        <textarea id="description" name="description" rows="4" required
                                                  class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $ticket->description) }}</textarea>
                                    </div>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Please provide as much detail as possible to help us resolve this issue quickly.</p>
                                    @error('description')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Status *</label>
                                    <div class="mt-1">
                                        <select id="status" name="status" required
                                                class="block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                            <option value="open" {{ old('status', $ticket->status) == 'open' ? 'selected' : '' }}>Open</option>
                                            <option value="assigned" {{ old('status', $ticket->status) == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                            <option value="in_progress" {{ old('status', $ticket->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="pending" {{ old('status', $ticket->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="resolved" {{ old('status', $ticket->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                                            <option value="closed" {{ old('status', $ticket->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                                        </select>
                                    </div>
                                    @error('status')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <i class="fas fa-save mr-2"></i>
                                    Update Ticket
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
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
    
    <!-- Dark Mode Functionality -->
    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            const button = document.getElementById('darkModeToggle');
            
            const isDark = html.classList.contains('dark');
            
            if (isDark) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                moonIcon.classList.remove('hidden');
                sunIcon.classList.add('hidden');
                button.classList.remove('text-yellow-400', 'hover:text-yellow-300');
                button.classList.add('text-gray-400', 'hover:text-gray-500');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                moonIcon.classList.add('hidden');
                sunIcon.classList.remove('hidden');
                button.classList.remove('text-gray-400', 'hover:text-gray-500');
                button.classList.add('text-yellow-400', 'hover:text-yellow-300');
            }
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize dark mode from localStorage or system preference
            const html = document.documentElement;
            const moonIcon = document.getElementById('moonIcon');
            const sunIcon = document.getElementById('sunIcon');
            const button = document.getElementById('darkModeToggle');
            
            // Check for saved theme preference or default to light mode
            const savedTheme = localStorage.getItem('theme');
            const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const initialDarkMode = savedTheme === 'dark' || (!savedTheme && systemDark);
            
            // Apply initial theme
            if (initialDarkMode) {
                html.classList.add('dark');
                if (moonIcon) moonIcon.classList.add('hidden');
                if (sunIcon) sunIcon.classList.remove('hidden');
                if (button) {
                    button.classList.remove('text-gray-400', 'hover:text-gray-500');
                    button.classList.add('text-yellow-400', 'hover:text-yellow-300');
                }
            } else {
                html.classList.remove('dark');
                if (moonIcon) moonIcon.classList.remove('hidden');
                if (sunIcon) sunIcon.classList.add('hidden');
                if (button) {
                    button.classList.remove('text-yellow-400', 'hover:text-yellow-300');
                    button.classList.add('text-gray-400', 'hover:text-gray-500');
                }
            }
            
            // Listen for system theme changes
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                if (!localStorage.getItem('theme')) {
                    if (e.matches) {
                        html.classList.add('dark');
                        if (moonIcon) moonIcon.classList.add('hidden');
                        if (sunIcon) sunIcon.classList.remove('hidden');
                        if (button) {
                            button.classList.remove('text-gray-400', 'hover:text-gray-500');
                            button.classList.add('text-yellow-400', 'hover:text-yellow-300');
                        }
                    } else {
                        html.classList.remove('dark');
                        if (moonIcon) moonIcon.classList.remove('hidden');
                        if (sunIcon) sunIcon.classList.add('hidden');
                        if (button) {
                            button.classList.remove('text-yellow-400', 'hover:text-yellow-300');
                            button.classList.add('text-gray-400', 'hover:text-gray-500');
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
