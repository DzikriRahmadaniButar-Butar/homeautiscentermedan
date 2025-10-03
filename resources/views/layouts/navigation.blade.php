<!-- Sidebar Navigation Component - layouts/navigation.blade.php -->

@guest
    <!-- ============================================ -->
    <!-- GUEST VERSION - Untuk user yang belum login -->
    <!-- ============================================ -->
    
    <!-- Header Sidebar dengan Logo (Desktop Only) -->
    <div class="hidden md:flex items-center justify-between px-4 py-4 border-b border-gray-200 dark:border-gray-700">
        <div class="shrink-0 flex items-center">
            <a href="/dashboard" class="flex items-center">
                <img src="{{ asset('logohome.png') }}" class="h-16 w-auto fill-current dark:bg-white dark:rounded-full text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
            </a>
        </div>
    </div>

    <!-- Mobile Header -->
    <div class="md:hidden flex items-center justify-between px-4 py-4 border-b border-gray-200 dark:border-gray-700">
        <div class="shrink-0 flex items-center">
            <a href="/dashboard" class="flex items-center">
                <img src="{{ asset('logohome.png') }}" class="h-16 w-auto fill-current dark:bg-white dark:rounded-full text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
            </a>
        </div>

        <button @click="sidebarOpen = false"
                class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigation Links untuk Guest -->
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <!-- Guest Info Card -->
        <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                        Mode Tamu
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">
                        Akses Terbatas
                    </p>
                </div>

                <!-- Dark Mode Toggle -->
                <button @click="darkMode = !darkMode"
                        class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-200"
                        aria-label="Toggle dark mode">
                    <svg x-show="!darkMode" class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 2.22a1 1 0 011.42 1.42l-.7.7a1 1 0 11-1.42-1.42l.7-.7zM18 9a1 1 0 100 2h-1a1 1 0 100-2h1zM4 10a1 1 0 10-2 0 1 1 0 002 0zm1.64-4.36a1 1 0 010 1.42l-.7.7a1 1 0 01-1.42-1.42l.7-.7a1 1 0 011.42 0zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm5.66-1.64a1 1 0 00-1.42 1.42l.7.7a1 1 0 001.42-1.42l-.7-.7zM10 5a5 5 0 100 10 5 5 0 000-10z" clip-rule="evenodd"/>
                    </svg>
                    <svg x-show="darkMode" class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8 8 0 1010.586 10.586z"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Menu untuk Guest -->
        <a href="{{ route('access.form') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                  {{ request()->routeIs('access.form') 
                     ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border-l-4 border-blue-500' 
                     : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <span class="truncate">Akses Laporan</span>
        </a>

        <!-- Login Button -->
        <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-600">
            <a href="{{ route('login') }}" 
               class="flex items-center justify-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 bg-blue-600 hover:bg-blue-700 text-white">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                </svg>
                <span>Login</span>
            </a>
        </div>
    </nav>

@else
    <!-- ================================================ -->
    <!-- AUTHENTICATED USER VERSION - Regular User/Admin -->
    <!-- ================================================ -->
    
    <!-- Header Sidebar dengan Logo (Desktop Only) -->
    <div class="hidden md:flex items-center justify-between px-4 py-4 border-b border-gray-200 dark:border-gray-700">
        <div class="shrink-0 flex items-center">
            <a href="/dashboard" class="flex items-center">
                <img src="{{ asset('logohome.png') }}" class="h-16 w-auto fill-current dark:bg-white dark:rounded-full text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
            </a>
        </div>
    </div>

    <!-- Mobile Header di dalam Sidebar -->
    <div class="md:hidden flex items-center justify-between px-4 py-4 border-b border-gray-200 dark:border-gray-700">
        <div class="shrink-0 flex items-center">
            <a href="/dashboard" class="flex items-center">
                <img src="{{ asset('logohome.png') }}" class="h-8 w-auto fill-current dark:bg-white dark:rounded-full text-gray-800 dark:text-gray-200" alt="Logo Home Autis Center Medan">
            </a>
        </div>

        <button @click="sidebarOpen = false"
                class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <!-- User Profile Card -->
        <div class="mb-4 p-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                        {{ auth()->user()->email }}
                    </p>
                    <span class="inline-flex items-center px-2 py-0.5 mt-1 text-xs font-medium rounded-full
                               {{ auth()->user()->role === 'admin' 
                                  ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' 
                                  : (auth()->user()->role === 'manager' 
                                     ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'
                                     : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300') }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>

                <!-- Dark/Light Mode Toggle & Profile Dropdown -->
                <div class="flex flex-col space-y-2">
                    <!-- Dark Mode Toggle -->
                    <button @click="darkMode = !darkMode"
                            class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-200"
                            :class="{ 'bg-blue-200 dark:bg-blue-800': darkMode }"
                            aria-label="Toggle dark mode">
                        <svg x-show="!darkMode" class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 2.22a1 1 0 011.42 1.42l-.7.7a1 1 0 11-1.42-1.42l.7-.7zM18 9a1 1 0 100 2h-1a1 1 0 100-2h1zM4 10a1 1 0 10-2 0 1 1 0 002 0zm1.64-4.36a1 1 0 010 1.42l-.7.7a1 1 0 01-1.42-1.42l.7-.7a1 1 0 011.42 0zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm5.66-1.64a1 1 0 00-1.42 1.42l.7.7a1 1 0 001.42-1.42l-.7-.7zM10 5a5 5 0 100 10 5 5 0 000-10z" clip-rule="evenodd"/>
                        </svg>
                        <svg x-show="darkMode" class="w-4 h-4 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M17.293 13.293A8 8 0 016.707 2.707a8 8 0 1010.586 10.586z"/>
                        </svg>
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center focus:outline-none text-black dark:text-white">
                            <svg width="24px" height="24px" fill="currentColor" viewBox="0 0 24 24"><path d="M7 10l5 5 5-5"/></svg>
                        </button>
                        <div x-show="open" @click.away="open=false"
                            class="absolute right-0 mt-2 w-40 bg-white dark:bg-gray-700 shadow-lg rounded-md py-2 z-50 items-center">
                            <a href="{{ route('profile.edit') }}" 
                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                Profil
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Navigation -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                  {{ request()->routeIs('dashboard') 
                     ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border-l-4 border-blue-500' 
                     : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z" />
            </svg>
            <span class="truncate">Dashboard</span>
        </a>

        <a href="{{ route('students.index') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                  {{ request()->routeIs('students.*') 
                     ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border-l-4 border-blue-500' 
                     : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
            </svg>
            <span class="truncate">Siswa</span>
        </a>

        <a href="{{ route('goals.index') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                  {{ request()->routeIs('goals.*') 
                     ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border-l-4 border-blue-500' 
                     : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            <span class="truncate">Tujuan</span>
        </a>

        <a href="{{ route('activities.index') }}" 
           class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                  {{ request()->routeIs('activities.*') 
                     ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border-l-4 border-blue-500' 
                     : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
            <svg class="w-5 h-5 mr-3 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/>
            </svg>
            <span class="truncate">Aktivitas</span>
        </a>

        <!-- Admin Only Section -->
        @if(auth()->user()->role === 'admin')
            <div class="my-3 border-t border-gray-200 dark:border-gray-600"></div>
            
            <!-- Admin Panel Header -->
            <div class="mb-2">
                <p class="px-3 text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                    Admin Panel
                </p>
            </div>

            <!-- User Management Menu -->
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors duration-200 
                      {{ request()->routeIs('admin.users.*') 
                         ? 'bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-300 border-l-4 border-red-500' 
                         : 'text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                </svg>
                <span class="truncate">Kelola User</span>
            </a>
        @endif
    </nav>
@endguest