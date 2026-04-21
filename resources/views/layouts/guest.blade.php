<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome for dark mode icon -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            /* Dark Mode Styles */
            .dark body {
                background-color: #111827 !important;
            }
            
            .dark .bg-gray-100 {
                background-color: #1f2937 !important;
            }
            
            .dark .bg-white {
                background-color: #1f2937 !important;
            }
            
            .dark .bg-gray-50 {
                background-color: #111827 !important;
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
            
            .dark .border-gray-300 {
                border-color: #4b5563 !important;
            }
            
            .dark .border-gray-200 {
                border-color: #374151 !important;
            }
            
            .dark .border-gray-400 {
                border-color: #6b7280 !important;
            }
            
            .dark .shadow-md {
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5), 0 2px 4px -1px rgba(0, 0, 0, 0.3) !important;
            }
            
            .dark .shadow {
                box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.5), 0 1px 2px 0 rgba(0, 0, 0, 0.3) !important;
            }
            
            .dark .hover\:bg-gray-50:hover {
                background-color: #374151 !important;
            }
            
            .dark .hover\:bg-gray-100:hover {
                background-color: #374151 !important;
            }
            
            .dark .hover\:bg-white:hover {
                background-color: #374151 !important;
            }
            
            .dark .focus\:ring-blue-500:focus {
                --tw-ring-color: #3b82f6 !important;
            }
            
            .dark .ring {
                --tw-ring-color: #374151 !important;
            }
            
            .dark .ring-blue-500 {
                --tw-ring-color: #3b82f6 !important;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" x-init="$el.classList.toggle('dark', darkMode); $watch('darkMode', value => { localStorage.setItem('darkMode', value); $el.classList.toggle('dark', value) })">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <!-- Dark Mode Toggle -->
            <div class="absolute top-4 right-4">
                <button onclick="toggleDarkMode()" id="darkModeToggle" class="p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 dark:text-gray-400 dark:hover:text-gray-200 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <i id="darkModeIcon" class="fas text-xl transition-transform duration-200 fa-moon"></i>
                </button>
            </div>
            
            <div>
                <a href="/">
                    <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>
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
