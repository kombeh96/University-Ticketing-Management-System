<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Predictive Insights Dashboard - USTMS</title>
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
        .insight-card { transition: all 0.3s ease; }
        .insight-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .pulse { animation: pulse 2s infinite; }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.7; } 100% { opacity: 1; } }
        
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
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-50" x-data="{ sidebarOpen: false, loading: true, activeTab: 'trends' }" x-cloak>
    <!-- Sidebar -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 shadow-lg transform transition-transform duration-300 ease-in-out lg:translate-x-0" 
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
        
        <!-- Sidebar Header -->
        <div class="flex items-center justify-center h-16 bg-gradient-to-r from-purple-600 to-pink-600">
            <div class="flex-shrink-0">
                <h1 class="text-white text-xl font-bold flex items-center">
                    <i class="fas fa-brain mr-2"></i>
                    Predictive Insights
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
                    <h1 class="text-xl font-semibold text-gray-900 dark:text-white">🔮 Predictive Analytics</h1>
                    <span class="ml-2 px-2 py-1 text-xs font-medium bg-purple-100 text-purple-800 rounded-full pulse">
                        <i class="fas fa-circle text-purple-500 mr-1"></i>AI-Powered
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
            <!-- Navigation Tabs -->
            <div class="mb-8">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button @click="activeTab = 'trends'" 
                            :class="activeTab === 'trends' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-chart-line mr-2"></i>Trend Detection
                    </button>
                    <button @click="activeTab = 'peaks'" 
                            :class="activeTab === 'peaks' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-clock mr-2"></i>Peak Periods
                    </button>
                    <button @click="activeTab = 'issues'" 
                            :class="activeTab === 'issues' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-exclamation-triangle mr-2"></i>Common Issues
                    </button>
                    <button @click="activeTab = 'predictions'" 
                            :class="activeTab === 'predictions' ? 'border-purple-500 text-purple-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm">
                        <i class="fas fa-crystal-ball mr-2"></i>Predictions
                    </button>
                </nav>
            </div>

            <!-- 🔮 Trend Detection Tab -->
            <div x-show="activeTab === 'trends'" x-transition>
                <!-- Trend Insights Cards -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Category Trends -->
                    <div class="insight-card bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-blue-500 rounded-md p-3">
                                <i class="fas fa-tags text-white"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Category Trends</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Volume changes by category</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <template x-for="trend in Object.entries(trends.category_trends || {}).slice(0, 3)" :key="trend[0]">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium" x-text="trend[0]"></span>
                                    <span class="text-xs px-2 py-1 rounded-full"
                                          :class="trend[1].trend_direction === 'increasing' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'"
                                          x-text="trend[1].trend_direction"></span>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Department Trends -->
                    <div class="insight-card bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-purple-500 rounded-md p-3">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Department Trends</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Performance patterns</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <template x-for="trend in Object.entries(trends.department_trends || {}).slice(0, 3)" :key="trend[0]">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium" x-text="trend[0]"></span>
                                    <div class="text-right">
                                        <div class="text-xs" :class="trend[1].sla_compliance >= 80 ? 'text-green-600' : 'text-red-600'" 
                                             x-text="trend[1].sla_compliance + '% SLA'"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Seasonal Patterns -->
                    <div class="insight-card bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0 bg-green-500 rounded-md p-3">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Seasonal Patterns</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Time-based patterns</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Peak Month</span>
                                <span class="text-xs px-2 py-1 bg-orange-100 text-orange-800 rounded-full">October</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Peak Day</span>
                                <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">Monday</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium">Peak Hour</span>
                                <span class="text-xs px-2 py-1 bg-purple-100 text-purple-800 rounded-full">14:00</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trend Insights -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">🔮 AI-Generated Insights</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <template x-for="insight in trends.insights || []" :key="insight.message">
                                <div class="p-4 rounded-lg border-l-4"
                                     :class="insight.severity === 'high' ? 'bg-red-50 border-red-500' : 'bg-yellow-50 border-yellow-500'">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <i class="fas fa-exclamation-triangle text-red-400"></i>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm text-gray-700" x-text="insight.message"></p>
                                            <p class="text-sm text-gray-500 mt-1" x-text="insight.recommendation"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🔮 Peak Periods Tab -->
            <div x-show="activeTab === 'peaks'" x-transition>
                <!-- Peak Period Analysis -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Daily Patterns -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Daily Patterns</h3>
                        </div>
                        <div class="p-6">
                            <div class="chart-container">
                                <canvas id="dailyPatternsChart"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Weekly Patterns -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Weekly Patterns</h3>
                        </div>
                        <div class="p-6">
                            <div class="chart-container">
                                <canvas id="weeklyPatternsChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Staffing Recommendations -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">📋 Staffing Recommendations</h3>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template x-for="recommendation in peakPeriods.staffing_recommendations || []" :key="recommendation.insight">
                                <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                    <div class="flex items-center mb-2">
                                        <i class="fas fa-users text-blue-600 mr-2"></i>
                                        <h4 class="text-sm font-medium text-blue-900 dark:text-blue-100" x-text="recommendation.period"></h4>
                                    </div>
                                    <p class="text-sm text-blue-700 dark:text-blue-300" x-text="recommendation.insight"></p>
                                    <p class="text-sm text-blue-600 dark:text-blue-400 mt-2" x-text="recommendation.recommendation"></p>
                                    <p class="text-xs text-blue-500 dark:text-blue-400 mt-1" x-text="'Impact: ' + recommendation.impact"></p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🔮 Common Issues Tab -->
            <div x-show="activeTab === 'issues'" x-transition>
                <!-- Issue Frequency Analysis -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                    <!-- Top Keywords -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">🔍 Top Keywords</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <template x-for="(count, keyword) in Object.entries(commonIssues.frequency_analysis?.keywords || {}).slice(0, 10)" :key="keyword">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-medium" x-text="keyword"></span>
                                        <span class="text-xs px-2 py-1 bg-purple-100 text-purple-800 rounded-full" x-text="count + ' mentions'"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Problem Clusters -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">🎯 Problem Clusters</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-3">
                                <template x-for="(cluster, name) in commonIssues.problem_clusters || {}" :key="name">
                                    <div class="p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                                        <div class="flex justify-between items-center mb-2">
                                            <span class="text-sm font-medium text-red-900 dark:text-red-100" x-text="name.replace('_', ' ').toUpperCase()"></span>
                                            <span class="text-xs px-2 py-1 bg-red-100 text-red-800 rounded-full" x-text="cluster.percentage.toFixed(1) + '%'"></span>
                                        </div>
                                        <div class="flex flex-wrap gap-1">
                                            <template x-for="keyword in cluster.keywords" :key="keyword">
                                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-700 rounded" x-text="keyword"></span>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solution Recommendations -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">💡 Solution Recommendations</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <template x-for="solution in commonIssues.solutions || []" :key="solution.issue">
                                <div class="p-4 border-l-4 border-green-500 bg-green-50 dark:bg-green-900/20">
                                    <div class="flex justify-between items-start mb-2">
                                        <h4 class="text-sm font-medium text-green-900 dark:text-green-100" x-text="solution.issue"></h4>
                                        <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full" x-text="solution.roi"></span>
                                    </div>
                                    <p class="text-sm text-green-700 dark:text-green-300 mb-2" x-text="solution.solution"></p>
                                    <div class="flex justify-between text-xs text-green-600 dark:text-green-400">
                                        <span x-text="'Expected reduction: ' + solution.expected_reduction"></span>
                                        <span x-text="'Effort: ' + solution.implementation_effort"></span>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 🚀 Predictions Tab -->
            <div x-show="activeTab === 'predictions'" x-transition>
                <!-- Volume Predictions -->
                <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-8">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">📈 30-Day Volume Prediction</h3>
                    </div>
                    <div class="p-6">
                        <div class="chart-container">
                            <canvas id="volumePredictionChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Department Performance Predictions -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Performance Predictions Table -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">🎯 Department Performance Predictions</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Predicted Volume</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Trend</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">SLA Prediction</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <template x-for="(prediction, dept) in volumePredictions.department_predictions || {}" :key="dept">
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100" x-text="dept"></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400" x-text="Math.round(prediction.predicted_volume)"></td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <span class="px-2 py-1 text-xs font-medium rounded-full"
                                                      :class="prediction.trend_direction === 'increasing' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'"
                                                      x-text="prediction.trend_direction"></span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                <span class="px-2 py-1 text-xs font-medium rounded-full"
                                                      :class="prediction.predicted_sla_compliance >= 80 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                                                      x-text="prediction.predicted_sla_compliance.toFixed(1) + '%'"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Anomaly Detection -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">🔍 Anomaly Detection</h3>
                        </div>
                        <div class="p-6">
                            <div class="space-y-4">
                                <template x-for="anomaly in anomalies.volume || []" :key="anomaly.date">
                                    <div class="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm font-medium text-yellow-900 dark:text-yellow-100" x-text="anomaly.date"></span>
                                            <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full" x-text="anomaly.severity"></span>
                                        </div>
                                        <p class="text-sm text-yellow-700 dark:text-yellow-300 mt-1" x-text="'Unusual volume: ' + anomaly.value + ' tickets'"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Loading State -->
        <div class="flex items-center justify-center h-64" x-show="loading">
            <div class="text-center">
                <i class="fas fa-brain fa-spin text-4xl text-purple-600 mb-4"></i>
                <p class="text-gray-600 dark:text-gray-400">Analyzing patterns and generating insights...</p>
            </div>
        </div>
    </div>

    <script>
        // Global chart instances
        let dailyPatternsChart, weeklyPatternsChart, volumePredictionChart;

        // Initialize dashboard
        document.addEventListener('DOMContentLoaded', async function() {
            await loadPredictiveData();
            initializeCharts();
        });

        // Load all predictive analytics data
        async function loadPredictiveData() {
            try {
                const comprehensiveData = await fetch('/analytics/predictive/comprehensive-insights').then(r => r.json());
                
                // Store data in Alpine
                Alpine.store('predictive', comprehensiveData);
                
                // Update UI
                Alpine.effect(() => {
                    const data = Alpine.store('predictive');
                    if (data) {
                        Object.assign(window, data);
                    }
                });

                // Hide loading
                Alpine.data().loading = false;

            } catch (error) {
                console.error('Error loading predictive data:', error);
                Alpine.data().loading = false;
            }
        }

        // Initialize charts
        function initializeCharts() {
            // Daily Patterns Chart
            const dailyCtx = document.getElementById('dailyPatternsChart')?.getContext('2d');
            if (dailyCtx && window.peakPeriods?.daily_patterns) {
                dailyPatternsChart = new Chart(dailyCtx, {
                    type: 'bar',
                    data: {
                        labels: window.peakPeriods.daily_patterns.map(p => p.hour + ':00'),
                        datasets: [{
                            label: 'Ticket Volume',
                            data: window.peakPeriods.daily_patterns.map(p => p.count),
                            backgroundColor: 'rgba(147, 51, 234, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }

            // Weekly Patterns Chart
            const weeklyCtx = document.getElementById('weeklyPatternsChart')?.getContext('2d');
            if (weeklyCtx && window.peakPeriods?.weekly_patterns) {
                weeklyPatternsChart = new Chart(weeklyCtx, {
                    type: 'bar',
                    data: {
                        labels: window.peakPeriods.weekly_patterns.map(p => p.day),
                        datasets: [{
                            label: 'Ticket Volume',
                            data: window.peakPeriods.weekly_patterns.map(p => p.count),
                            backgroundColor: 'rgba(59, 130, 246, 0.8)'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }

            // Volume Prediction Chart
            const volumeCtx = document.getElementById('volumePredictionChart')?.getContext('2d');
            if (volumeCtx && window.volumePredictions?.linear_regression) {
                const dates = [];
                for (let i = 1; i <= 30; i++) {
                    dates.push(`Day ${i}`);
                }

                volumePredictionChart = new Chart(volumeCtx, {
                    type: 'line',
                    data: {
                        labels: dates,
                        datasets: [
                            {
                                label: 'Linear Regression',
                                data: window.volumePredictions.linear_regression,
                                borderColor: 'rgb(147, 51, 234)',
                                backgroundColor: 'rgba(147, 51, 234, 0.1)',
                                tension: 0.4
                            },
                            {
                                label: 'Moving Average',
                                data: window.volumePredictions.moving_average,
                                borderColor: 'rgb(59, 130, 246)',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top' }
                        },
                        scales: {
                            y: { beginAtZero: true }
                        }
                    }
                });
            }
        }

        // Refresh data every 60 seconds
        setInterval(async () => {
            await loadPredictiveData();
            updateCharts();
        }, 60000);

        // Update charts with new data
        function updateCharts() {
            // Update charts if data has changed
            if (dailyPatternsChart && window.peakPeriods?.daily_patterns) {
                dailyPatternsChart.data.datasets[0].data = window.peakPeriods.daily_patterns.map(p => p.count);
                dailyPatternsChart.update();
            }

            if (weeklyPatternsChart && window.peakPeriods?.weekly_patterns) {
                weeklyPatternsChart.data.datasets[0].data = window.peakPeriods.weekly_patterns.map(p => p.count);
                weeklyPatternsChart.update();
            }

            if (volumePredictionChart && window.volumePredictions) {
                volumePredictionChart.data.datasets[0].data = window.volumePredictions.linear_regression;
                volumePredictionChart.data.datasets[1].data = window.volumePredictions.moving_average;
                volumePredictionChart.update();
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
