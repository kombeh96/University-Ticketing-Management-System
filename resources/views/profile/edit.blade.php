<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile Settings - USTMS</title>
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false, activeTab: 'personal' }" x-cloak>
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
        <x-sidebar />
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
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Profile Settings</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Manage your account settings and personal information</p>
            </div>

            <!-- Profile Tabs -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                <!-- Tab Navigation -->
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                        <button @click="activeTab = 'personal'" 
                                :class="activeTab === 'personal' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Personal Information
                        </button>
                        <button @click="activeTab = 'account'" 
                                :class="activeTab === 'account' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Account Details
                        </button>
                        <button @click="activeTab = 'security'" 
                                :class="activeTab === 'security' ? 'border-blue-500 text-blue-600 dark:text-blue-400' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                                class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                            Security
                        </button>
                    </nav>
                </div>

                <!-- Tab Content -->
                <div class="p-6">
                    <!-- Personal Information Tab -->
                    <div x-show="activeTab === 'personal'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                        <div class="space-y-6">
                            <!-- User Info Display -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <div class="flex items-center space-x-4">
                                    <img class="h-16 w-16 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">{{ auth()->user()->roles->first()->display_name ?? 'User' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Personal Details Grid -->
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Basic Information</h4>
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Full Name</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->name }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email Address</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->email }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User Type</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ ucfirst(auth()->user()->user_type) }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Professional Information</h4>
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Department</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->department ?? 'Not Assigned' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Position</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->position ?? 'Not Assigned' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Employment Status</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ ucfirst(auth()->user()->employment_status ?? 'active') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Identification Details -->
                            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Identification</h4>
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Student ID</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->student_id ?? 'Not Assigned' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Employee ID</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->employee_id ?? 'Not Assigned' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                    <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Employment Details</h4>
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Hire Date</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->hire_date ? \Carbon\Carbon::parse(auth()->user()->hire_date)->format('M d, Y') : 'Not Assigned' }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Account Created</p>
                                            <p class="text-sm text-gray-900 dark:text-gray-100 font-medium">{{ auth()->user()->created_at->format('M d, Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Details Tab -->
                    <div x-show="activeTab === 'account'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                        <div class="space-y-6">
                            <!-- User Info Display -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <div class="flex items-center space-x-4">
                                    <img class="h-16 w-16 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</h3>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                                        <p class="text-xs text-blue-600 dark:text-blue-400 mt-1">{{ auth()->user()->roles->first()->display_name ?? 'User' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Account Statistics -->
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-blue-500 rounded-md p-2">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Account Type</p>
                                            <p class="text-lg font-semibold text-blue-900 dark:text-blue-100">{{ ucfirst(auth()->user()->user_type) }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-green-500 rounded-md p-2">
                                            <i class="fas fa-building text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-green-600 dark:text-green-400">Department</p>
                                            <p class="text-lg font-semibold text-green-900 dark:text-green-100">{{ auth()->user()->department ?? 'Not Assigned' }}</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 bg-purple-500 rounded-md p-2">
                                            <i class="fas fa-briefcase text-white"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-purple-600 dark:text-purple-400">Position</p>
                                            <p class="text-lg font-semibold text-purple-900 dark:text-purple-100">{{ auth()->user()->position ?? 'Not Assigned' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Role Information -->
                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6">
                                <h4 class="text-md font-medium text-gray-900 dark:text-gray-100 mb-4">Assigned Roles</h4>
                                <div class="space-y-2">
                                    @foreach(auth()->user()->roles as $role)
                                        <div class="flex items-center justify-between bg-white dark:bg-gray-800 rounded-md p-3">
                                            <div class="flex items-center">
                                                <i class="fas fa-shield-alt text-blue-500 mr-3"></i>
                                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $role->display_name ?? $role->name }}</span>
                                            </div>
                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $role->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Security Tab -->
                    <div x-show="activeTab === 'security'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
                        <div class="space-y-8">
                            <!-- Change Password -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Change Password</h3>
                                <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
                                    @csrf
                                    @method('PATCH')
                                    
                                    <div>
                                        <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current Password</label>
                                        <input type="password" id="current_password" name="current_password" 
                                               class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700">
                                        @error('current_password')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    
                                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">New Password</label>
                                            <input type="password" id="password" name="password" 
                                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700">
                                            @error('password')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                        
                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Confirm New Password</label>
                                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                                   class="mt-1 block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700">
                                            @error('password_confirmation')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <button type="submit" class="bg-blue-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                            Update Password
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Two-Factor Authentication -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Two-Factor Authentication</h3>
                                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 dark:text-yellow-400 mr-3"></i>
                                        <div>
                                            <p class="text-sm text-yellow-800 dark:text-yellow-200">Two-factor authentication is not enabled</p>
                                            <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">Enable 2FA for enhanced security</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-4">
                                    <button class="bg-yellow-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                                        Enable Two-Factor Authentication
                                    </button>
                                </div>
                            </div>

                            <!-- Account Activity -->
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Recent Account Activity</h3>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div class="divide-y divide-gray-200 dark:divide-gray-600">
                                        <div class="p-4 flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fas fa-sign-in-alt text-green-500 mr-3"></i>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Successful login</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">IP: 192.168.1.100 - 2 hours ago</p>
                                                </div>
                                            </div>
                                            <span class="text-xs text-green-600 dark:text-green-400">Success</span>
                                        </div>
                                        <div class="p-4 flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i class="fas fa-user-edit text-blue-500 mr-3"></i>
                                                <div>
                                                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">Profile updated</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400">Yesterday at 3:45 PM</p>
                                                </div>
                                            </div>
                                            <span class="text-xs text-blue-600 dark:text-blue-400">Info</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <script>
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
