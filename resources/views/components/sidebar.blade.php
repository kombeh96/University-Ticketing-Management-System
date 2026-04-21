<!-- Sidebar Navigation Component -->
<nav class="mt-5 px-3">
    <div class="space-y-1">
        <a href="/dashboard" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
            <i class="fas fa-tachometer-alt text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300 mr-3 w-5"></i>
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
        
        <!-- Calendar -->
        <a href="/calendar" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('calendar*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-calendar {{ request()->is('calendar*') ? 'text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Calendar
        </a>
        
        <!-- SLA Dashboard -->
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
        
        <!-- Administration Section -->
        @if(auth()->user()->hasPermission('users.view'))
        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
            <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administration</h3>
        </div>
        
        <a href="/admin/users" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('admin/users*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-users {{ request()->is('admin/users*') ? 'text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Users
        </a>
        
        <a href="/admin/roles" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('admin/roles*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-user-shield {{ request()->is('admin/roles*') ? 'text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Roles
        </a>
        
        <a href="/admin/departments" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('admin/departments*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-building {{ request()->is('admin/departments*') ? 'text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Departments
        </a>
        @endif
        
        <!-- Management Section -->
        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
            <h3 class="px-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Management</h3>
        </div>
        
        <a href="{{ route('profile.edit') }}" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('profile*') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-user {{ request()->is('profile*') ? 'text-blue-500 dark:text-blue-400 group-hover:text-blue-600 dark:group-hover:text-blue-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Profile
        </a>
        
        <!-- Super Admin Section -->
        @if(auth()->user()->isSuperAdmin())
        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
            <h3 class="px-3 text-xs font-semibold text-red-500 uppercase tracking-wider">Super Admin</h3>
        </div>
        
        <a href="/superadmin/settings" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('superadmin/*') ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-cog {{ request()->is('superadmin/*') ? 'text-red-500 dark:text-red-400 group-hover:text-red-600 dark:group-hover:text-red-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Settings
        </a>
        
        <a href="/superadmin/audit" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('superadmin/audit*') ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-history {{ request()->is('superadmin/audit*') ? 'text-red-500 dark:text-red-400 group-hover:text-red-600 dark:group-hover:text-red-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Audit Logs
        </a>
        
        <a href="/superadmin/reports" class="group flex items-center w-full gap-3 px-3 py-2.5 text-sm font-medium rounded-lg {{ request()->is('superadmin/reports*') ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            <i class="fas fa-chart-bar {{ request()->is('superadmin/reports*') ? 'text-red-500 dark:text-red-400 group-hover:text-red-600 dark:group-hover:text-red-300' : 'text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-300' }} mr-3 w-5"></i>
            Reports
        </a>
        @endif
    </div>
</nav>
