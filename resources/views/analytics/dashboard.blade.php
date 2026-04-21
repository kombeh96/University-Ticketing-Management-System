<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Smart Analytics Dashboard - USTMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&display=swap" rel="stylesheet">
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Outfit', sans-serif; }
        .chart-container { position: relative; height: 300px; }
        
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
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false, loading: true }" x-cloak>
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-center h-16 bg-gradient-to-r from-indigo-600 to-purple-600">
            <div class="flex-shrink-0">
                <h1 class="text-white text-xl font-bold flex items-center">
                    <i class="fas fa-chart-line mr-2"></i>
                    Analytics Dashboard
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
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden">
                    <i class="fas fa-bars text-gray-500"></i>
                </button>

                <!-- Page Title -->
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Smart Analytics</h1>
                    <span class="ml-2 px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                        <i class="fas fa-circle text-green-500 mr-1"></i>Live Data
                    </span>
                </div>

                <!-- User Menu -->
                <div class="flex items-center space-x-4">
                    <!-- Dark Mode Toggle -->
                    <button onclick="toggleDarkMode()" id="darkModeToggle" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <i id="darkModeIcon" class="fas text-xl transition-transform duration-200 fa-moon"></i>
                    </button>
                    
                    <span class="text-sm text-gray-700 dark:text-gray-300">
                        {{ auth()->user()->name }}
                    </span>
                    <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="{{ auth()->user()->name }}">
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="p-6" x-show="!loading">
            <!-- Core Metrics -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Tickets -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <i class="fas fa-ticket-alt text-white"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="metrics.total_tickets || 0"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Open Tickets -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-yellow-500 rounded-md p-3">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Open Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="metrics.open_tickets || 0"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resolved Tickets -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Resolved Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="metrics.resolved_tickets || 0"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Overdue Tickets -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                    <div class="p-5">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 bg-red-500 rounded-md p-3">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <dl>
                                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Overdue Tickets</dt>
                                    <dd class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="metrics.overdue_tickets || 0"></dd>
                                </dl>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Metrics -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Average Response Time -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Response Time</h3>
                    </div>
                    <div class="p-6">
                        <div class="text-3xl font-bold text-blue-600" x-text="metrics.avg_response_time ? metrics.avg_response_time + ' hrs' : 'N/A'"></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Average response time</p>
                    </div>
                </div>

                <!-- Average Resolution Time -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Resolution Time</h3>
                    </div>
                    <div class="p-6">
                        <div class="text-3xl font-bold text-green-600" x-text="metrics.avg_resolution_time ? metrics.avg_resolution_time + ' hrs' : 'N/A'"></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Average resolution time</p>
                    </div>
                </div>

                <!-- SLA Compliance -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">SLA Compliance</h3>
                    </div>
                    <div class="p-6">
                        <div class="text-3xl font-bold" :class="metrics.sla_compliance >= 80 ? 'text-green-600' : 'text-red-600'" x-text="metrics.sla_compliance ? metrics.sla_compliance + '%' : 'N/A'"></div>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Tickets within SLA</p>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Tickets Over Time (Line Chart) -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tickets Over Time</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="ticketsOverTimeChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Tickets by Department (Bar Chart) -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tickets by Department</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="ticketsByDepartmentChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Department Performance Table -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-8">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Department Performance</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Department</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Total Tickets</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Resolved</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Open</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Resolution Rate</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Avg Resolution Time</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <template x-for="dept in departmentPerformance" :key="dept.name">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100" x-text="dept.name"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="dept.total_tickets"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="dept.resolved_tickets"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="dept.open_tickets"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs font-medium rounded-full"
                                              :class="dept.resolution_rate >= 80 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'"
                                              x-text="dept.resolution_rate + '%'"></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="dept.avg_resolution_time + ' hrs'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Additional Charts -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Tickets by Category (Pie Chart) -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tickets by Category</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="ticketsByCategoryChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Priority Distribution -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Priority Distribution</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="priorityDistributionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- AI Routing Stats -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">AI Routing Stats</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Total Routed</span>
                                    <span class="font-medium" x-text="aiRoutingStats.total_routed || 0"></span>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Keyword-Based</span>
                                    <span class="font-medium" x-text="aiRoutingStats.keyword_based || 0"></span>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Avg Confidence</span>
                                    <span class="font-medium" x-text="aiRoutingStats.avg_confidence ? (aiRoutingStats.avg_confidence * 100).toFixed(1) + '%' : 'N/A'"></span>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Processing Time</span>
                                    <span class="font-medium" x-text="aiRoutingStats.avg_processing_time ? aiRoutingStats.avg_processing_time.toFixed(2) + 'ms' : 'N/A'"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Loading State -->
        <div class="flex items-center justify-center h-64" x-show="loading">
            <div class="text-center">
                <i class="fas fa-spinner fa-spin text-4xl text-blue-600 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Loading analytics data...</p>
            </div>
        </div>
    </div>

    <script>
        // Global chart instances
        let ticketsOverTimeChart, ticketsByDepartmentChart, ticketsByCategoryChart, priorityDistributionChart;

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', async function() {
            await loadAnalyticsData();
            initializeCharts();
        });

        // Load all analytics data
        async function loadAnalyticsData() {
            try {
                const [metrics, departmentPerformance, ticketsOverTime, ticketsByDepartment, ticketsByCategory, priorityDistribution, aiRoutingStats] = await Promise.all([
                    fetch('/analytics/core-metrics').then(r => r.json()),
                    fetch('/analytics/department-performance').then(r => r.json()),
                    fetch('/analytics/tickets-over-time').then(r => r.json()),
                    fetch('/analytics/tickets-by-department').then(r => r.json()),
                    fetch('/analytics/tickets-by-category').then(r => r.json()),
                    fetch('/analytics/priority-distribution').then(r => r.json()),
                    fetch('/analytics/ai-routing-stats').then(r => r.json())
                ]);

                // Store data in Alpine
                Alpine.store('analytics', {
                    metrics,
                    departmentPerformance,
                    ticketsOverTime,
                    ticketsByDepartment,
                    ticketsByCategory,
                    priorityDistribution,
                    aiRoutingStats
                });

                // Update UI
                Alpine.effect(() => {
                    const data = Alpine.store('analytics');
                    if (data) {
                        Object.assign(window, data);
                    }
                });

                // Hide loading
                Alpine.data().loading = false;

            } catch (error) {
                console.error('Error loading analytics data:', error);
                Alpine.data().loading = false;
            }
        }

        // Initialize charts
        function initializeCharts() {
            // Tickets Over Time - Line Chart
            const ticketsOverTimeCtx = document.getElementById('ticketsOverTimeChart').getContext('2d');
            ticketsOverTimeChart = new Chart(ticketsOverTimeCtx, {
                type: 'line',
                data: {
                    labels: window.ticketsOverTime?.dates || [],
                    datasets: [{
                        label: 'Tickets Created',
                        data: window.ticketsOverTime?.counts || [],
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Tickets by Department - Bar Chart
            const ticketsByDepartmentCtx = document.getElementById('ticketsByDepartmentChart').getContext('2d');
            ticketsByDepartmentChart = new Chart(ticketsByDepartmentCtx, {
                type: 'bar',
                data: {
                    labels: window.ticketsByDepartment?.map(d => d.name) || [],
                    datasets: [{
                        label: 'Tickets',
                        data: window.ticketsByDepartment?.map(d => d.count) || [],
                        backgroundColor: 'rgba(147, 51, 234, 0.8)'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Tickets by Category - Pie Chart
            const ticketsByCategoryCtx = document.getElementById('ticketsByCategoryChart').getContext('2d');
            ticketsByCategoryChart = new Chart(ticketsByCategoryCtx, {
                type: 'doughnut',
                data: {
                    labels: window.ticketsByCategory?.map(c => c.name) || [],
                    datasets: [{
                        data: window.ticketsByCategory?.map(c => c.count) || [],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(147, 51, 234, 0.8)',
                            'rgba(34, 197, 94, 0.8)',
                            'rgba(251, 146, 60, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Priority Distribution - Horizontal Bar Chart
            const priorityDistributionCtx = document.getElementById('priorityDistributionChart').getContext('2d');
            priorityDistributionChart = new Chart(priorityDistributionCtx, {
                type: 'bar',
                data: {
                    labels: window.priorityDistribution?.map(p => p.priority) || [],
                    datasets: [{
                        label: 'Tickets',
                        data: window.priorityDistribution?.map(p => p.count) || [],
                        backgroundColor: [
                            'rgba(239, 68, 68, 0.8)', // critical - red
                            'rgba(251, 146, 60, 0.8)', // high - orange
                            'rgba(250, 204, 21, 0.8)', // medium - yellow
                            'rgba(34, 197, 94, 0.8)'  // low - green
                        ]
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        // Refresh data every 30 seconds
        setInterval(async () => {
            await loadAnalyticsData();
            updateCharts();
        }, 30000);

        // Update charts with new data
        function updateCharts() {
            if (ticketsOverTimeChart && window.ticketsOverTime) {
                ticketsOverTimeChart.data.labels = window.ticketsOverTime.dates;
                ticketsOverTimeChart.data.datasets[0].data = window.ticketsOverTime.counts;
                ticketsOverTimeChart.update();
            }

            if (ticketsByDepartmentChart && window.ticketsByDepartment) {
                ticketsByDepartmentChart.data.labels = window.ticketsByDepartment.map(d => d.name);
                ticketsByDepartmentChart.data.datasets[0].data = window.ticketsByDepartment.map(d => d.count);
                ticketsByDepartmentChart.update();
            }

            if (ticketsByCategoryChart && window.ticketsByCategory) {
                ticketsByCategoryChart.data.labels = window.ticketsByCategory.map(c => c.name);
                ticketsByCategoryChart.data.datasets[0].data = window.ticketsByCategory.map(c => c.count);
                ticketsByCategoryChart.update();
            }

            if (priorityDistributionChart && window.priorityDistribution) {
                priorityDistributionChart.data.labels = window.priorityDistribution.map(p => p.priority);
                priorityDistributionChart.data.datasets[0].data = window.priorityDistribution.map(p => p.count);
                priorityDistributionChart.update();
            }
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
