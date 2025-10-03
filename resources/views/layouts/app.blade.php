<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/alpinejs/3.13.3/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 dark:bg-gray-900">
    <!-- Main Container with full viewport height -->
    <div x-data="{ sidebarOpen: false, darkMode: false }" 
         x-init="
            // Initialize dark mode from localStorage or system preference
            darkMode = localStorage.getItem('darkMode') === 'true' || 
                       (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches);
            $watch('darkMode', value => {
                document.documentElement.classList.toggle('dark', value);
                localStorage.setItem('darkMode', value);
            });
            // Apply initial dark mode
            document.documentElement.classList.toggle('dark', darkMode);
         " 
         class="flex h-screen w-full overflow-hidden">

        <!-- Mobile Header - Fixed position -->
        <div class="md:hidden bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4 py-3 flex justify-between items-center fixed top-0 left-0 right-0 z-40">
            <!-- Logo -->
            <div class="shrink-0 flex items-center">
                <a href="/dashboard" class="flex items-center">
                    <img src="{{ asset('logohome.png') }}" class="h-16 w-auto fill-current dark:bg-white dark:rounded-full text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
                </a>
            </div>
            
            <!-- Hamburger Button -->
            <button @click="sidebarOpen = true" 
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-900 focus:outline-none">
                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile sidebar overlay -->
        <div x-show="sidebarOpen" 
             x-transition:enter="transition-opacity ease-linear duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-300"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-40 bg-gray-600 bg-opacity-75 md:hidden"
             @click="sidebarOpen = false">
        </div>

        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
             class="fixed inset-y-0 left-0 z-50 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 transform transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 flex flex-col h-full">
            
            @include('layouts.navigation') 
        </div>

        <!-- Main Content Area - takes remaining width and full height -->
        <div class="flex-1 flex flex-col min-w-0 h-full">
            <!-- Content dengan padding top untuk mobile header -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 pt-20 md:pt-6 h-full">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>