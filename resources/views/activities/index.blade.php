@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Kelola Aktivitas</h1>
                    <p class="mt-2 text-gray-600 dark:text-gray-400">Kelola semua aktivitas belajar siswa</p>
                </div>
                <div class="mt-4 sm:mt-0 flex space-x-3">
                    <a href="{{ route('activities.create') }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah Aktivitas
                    </a>
                </div>
            </div>
            <div class="mt-4">
                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg border border-green-300">
                        {{ session('success') }}
                    </div>
                @endif
    
                @if (session('error'))
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg border border-red-300">
                        {{ session('error') }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 mb-6">
            <div class="p-6">
                <form method="GET" class="flex flex-col lg:flex-row gap-4">
                    <!-- Search -->
                    <div class="flex-1">
                        <label for="search" class="sr-only">Search activities</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <input type="text" 
                                   name="search" 
                                   id="search"
                                   value="{{ request('search') }}"
                                   class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent" 
                                   placeholder="Cari deskripsi aktivitas atau nama siswa...">
                        </div>
                    </div>

                    <!-- Student Filter -->
                    <div class="sm:w-56">
                        <select name="student_filter" 
                                class="block w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Siswa</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ request('student_filter') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Goal Filter -->
                    <div class="sm:w-56">
                        <select name="goal_filter" 
                                class="block w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Goal</option>
                            @foreach($goals as $goal)
                                <option value="{{ $goal->id }}" {{ request('goal_filter') == $goal->id ? 'selected' : '' }}>
                                    {{ Str::limit($goal->title, 30) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="sm:w-48">
                        <select name="status_filter" 
                                class="block w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status_filter') == 'pending' ? 'selected' : '' }}>Tertunda</option>
                            <option value="in_progress" {{ request('status_filter') == 'in_progress' ? 'selected' : '' }}>Sedang Berlangsung</option>
                            <option value="completed" {{ request('status_filter') == 'completed' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ request('status_filter') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                    </div>

                    <!-- Date Filter -->
                    <div class="sm:w-48">
                        <select name="date_filter" 
                                class="block w-full py-2.5 px-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
                            <option value="">Semua Waktu</option>
                            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="year" {{ request('date_filter') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                        </select>
                    </div>

                    <!-- Filter Buttons -->
                    <div class="flex space-x-2">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                            Filter
                        </button>
                        @if(request('search') || request('student_filter') || request('goal_filter') || request('status_filter') || request('date_filter'))
                            <a href="{{ route('activities.index') }}" 
                               class="inline-flex items-center px-4 py-2.5 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Bulk Actions -->
        <div id="bulk-actions" class="hidden bg-green-50 dark:bg-green-900/20 rounded-lg p-4 mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <span id="selected-count" class="text-sm font-medium text-green-900 dark:text-green-100">0 aktivitas dipilih</span>
                </div>
                <div class="flex space-x-2">
                    <!-- Bulk Status Update -->
                    <div class="relative">
                        <select id="bulk-status-select" 
                                class="text-sm border border-green-300 rounded-md px-3 py-2 bg-white text-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <option value="">Update Status</option>
                            <option value="pending">Tertunda</option>
                            <option value="in_progress">Sedang Berlangsung</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <button type="button" 
                            id="bulk-delete-btn"
                            class="inline-flex items-center px-3 py-2 border border-red-300 text-red-700 bg-white hover:bg-red-50 text-sm font-medium rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus Terpilih
                    </button>
                </div>
            </div>
        </div>

        <!-- Activities Grid/List -->
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
            @forelse($activities as $activity)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow duration-200">
                    <!-- Card Header -->
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center space-x-3">
                                <input id="activity-{{ $activity->id }}" type="checkbox" value="{{ $activity->id }}" 
                                       class="activity-checkbox w-4 h-4 text-green-600 bg-gray-100 border-gray-300 rounded focus:ring-green-500 dark:focus:ring-green-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600">
                                <div class="flex-shrink-0">
                                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status Badge -->
                            <div class="flex items-center space-x-2">
                                @if($activity->status)
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400',
                                            'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400',
                                            'completed' => 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400',
                                            'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                                        ];
                                        $statusLabels = [
                                            'pending' => 'Tertunda',
                                            'in_progress' => 'Berlangsung',
                                            'completed' => 'Selesai',
                                            'cancelled' => 'Dibatalkan'
                                        ];
                                    @endphp
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$activity->status] ?? 'bg-gray-100 text-gray-800' }}">
                                        {{ $statusLabels[$activity->status] ?? ucfirst($activity->status) }}
                                    </span>
                                @endif
                                
                                <!-- Actions Dropdown -->
                                <div class="relative dropdown-container">
                                    <button 
                                        type="button" 
                                        class="dropdown-toggle p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-opacity-50"
                                        data-activity-id="{{ $activity->id }}"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z" />
                                        </svg>
                                    </button>
                                    
                                    <!-- Dropdown Menu -->
                                    <div 
                                        id="dropdown-{{ $activity->id }}"
                                        class="hidden absolute right-0 mt-2 w-48 bg-white dark:bg-gray-700 rounded-lg shadow-lg border border-gray-200 dark:border-gray-600 py-1 z-50 dropdown-menu"
                                    >
                                        <a 
                                            href="{{ route('activities.show', $activity) }}" 
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-150 dropdown-item"
                                        >
                                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat Detail
                                        </a>
                                        
                                        <a 
                                            href="{{ route('activities.edit', $activity) }}" 
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-150 dropdown-item"
                                        >
                                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            Edit
                                        </a>

                                        <div class="border-t border-gray-200 dark:border-gray-600 my-1"></div>
                                        
                                        <!-- Quick Status Updates -->
                                        <div class="px-4 py-2">
                                            <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-medium mb-2">Update Status</p>
                                            <form method="POST" action="{{ route('activities.update-status', $activity) }}" class="space-y-1">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" name="status" value="pending" 
                                                        class="w-full text-left px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-50 rounded {{ $activity->status === 'pending' ? 'bg-yellow-50 font-medium' : '' }}">
                                                    Tertunda
                                                </button>
                                                <button type="submit" name="status" value="in_progress" 
                                                        class="w-full text-left px-2 py-1 text-xs text-blue-700 hover:bg-blue-50 rounded {{ $activity->status === 'in_progress' ? 'bg-blue-50 font-medium' : '' }}">
                                                    Sedang Berlangsung
                                                </button>
                                                <button type="submit" name="status" value="completed" 
                                                        class="w-full text-left px-2 py-1 text-xs text-green-700 hover:bg-green-50 rounded {{ $activity->status === 'completed' ? 'bg-green-50 font-medium' : '' }}">
                                                    Selesai
                                                </button>
                                                <button type="submit" name="status" value="cancelled" 
                                                        class="w-full text-left px-2 py-1 text-xs text-red-700 hover:bg-red-50 rounded {{ $activity->status === 'cancelled' ? 'bg-red-50 font-medium' : '' }}">
                                                    Dibatalkan
                                                </button>
                                            </form>
                                        </div>
                                        
                                        <div class="border-t border-gray-200 dark:border-gray-600 mt-1 pt-1">
                                            <form 
                                                method="POST" 
                                                action="{{ route('activities.destroy', $activity) }}" 
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus aktivitas ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button 
                                                    type="submit" 
                                                    class="flex items-center w-full px-4 py-2 text-sm text-red-700 dark:text-red-400 hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors duration-150 dropdown-item"
                                                >
                                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Activity Date -->
                        <div class="flex items-center mb-3">
                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ $activity->date->format('d M Y') }}
                            </span>
                        </div>

                        <!-- Activity Description -->
                        <p class="text-gray-900 dark:text-white mb-4 line-clamp-3">
                            {{ Str::limit($activity->description, 120) }}
                        </p>

                        <!-- Student Info -->
                        <div class="flex items-center mb-3">
                            <img class="h-6 w-6 rounded-full mr-2" 
                                 src="https://ui-avatars.com/api/?name={{ urlencode($activity->student->name) }}&background=10B981&color=ffffff&size=24" 
                                 alt="{{ $activity->student->name }}">
                            <span class="text-sm text-gray-600 dark:text-gray-400">{{ $activity->student->name }}</span>
                        </div>

                        <!-- Related Goal -->
                        @if($activity->goal)
                            <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <div class="flex items-start">
                                    <svg class="w-4 h-4 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider font-medium mb-1">Terkait Goal</p>
                                        <p class="text-sm text-gray-700 dark:text-gray-300">{{ Str::limit($activity->goal->title, 60) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak ada aktivitas ditemukan</h3>
                            <p class="text-gray-500 dark:text-gray-400 mb-6">Mulai dengan menambahkan aktivitas baru atau ubah filter pencarian.</p>
                            <a href="{{ route('activities.create') }}" 
                               class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                Tambah Aktivitas Pertama
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(method_exists($activities, 'hasPages') && $activities->hasPages())
        <div class="mt-8">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 px-4 py-3 sm:px-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        @if ($activities->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 rounded-md">
                                Previous
                            </span>
                        @else
                            <a href="{{ $activities->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500 focus:outline-none focus:ring ring-gray-300 focus:border-green-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150">
                                Previous
                            </a>
                        @endif

                        @if ($activities->hasMorePages())
                            <a href="{{ $activities->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 leading-5 rounded-md hover:text-gray-500 focus:outline-none focus:ring ring-gray-300 focus:border-green-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150">
                                Next
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-default leading-5 rounded-md">
                                Next
                            </span>
                        @endif
                    </div>

                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300 leading-5">
                                Menampilkan
                                <span class="font-medium">{{ $activities->firstItem() }}</span>
                                sampai
                                <span class="font-medium">{{ $activities->lastItem() }}</span>
                                dari
                                <span class="font-medium">{{ $activities->total() }}</span>
                                hasil
                            </p>
                        </div>

                        <div>
                            {{ $activities->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

<!-- Bulk Delete Modal -->
<div id="bulk-delete-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mt-5">Hapus Aktivitas Terpilih</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Apakah Anda yakin ingin menghapus <span id="delete-count">0</span> aktivitas yang dipilih? Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirm-bulk-delete" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                    Hapus
                </button>
                <button id="cancel-bulk-delete" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md w-24 hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown functionality
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const activityId = this.getAttribute('data-activity-id');
                const dropdownMenu = document.getElementById('dropdown-' + activityId);
                
                // Close all other dropdowns
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    if (menu !== dropdownMenu) {
                        menu.classList.add('hidden');
                    }
                });
                
                // Toggle clicked dropdown
                dropdownMenu.classList.toggle('hidden');
            });
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown-container')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.add('hidden');
                });
            }
        });

        // Close dropdown with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.add('hidden');
                });
            }
        });

        // Bulk actions functionality
        const activityCheckboxes = document.querySelectorAll('.activity-checkbox');
        const bulkActionsDiv = document.getElementById('bulk-actions');
        const selectedCountSpan = document.getElementById('selected-count');
        const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
        const bulkStatusSelect = document.getElementById('bulk-status-select');
        const bulkDeleteModal = document.getElementById('bulk-delete-modal');
        const confirmBulkDeleteBtn = document.getElementById('confirm-bulk-delete');
        const cancelBulkDeleteBtn = document.getElementById('cancel-bulk-delete');
        const deleteCountSpan = document.getElementById('delete-count');

        function updateBulkActions() {
            const selectedCheckboxes = document.querySelectorAll('.activity-checkbox:checked');
            const count = selectedCheckboxes.length;
            
            if (count > 0) {
                bulkActionsDiv.classList.remove('hidden');
                selectedCountSpan.textContent = `${count} aktivitas dipilih`;
            } else {
                bulkActionsDiv.classList.add('hidden');
            }
        }

        activityCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', updateBulkActions);
        });

        // Bulk status update
        bulkStatusSelect.addEventListener('change', function() {
            const selectedStatus = this.value;
            if (!selectedStatus) return;
            
            const selectedCheckboxes = document.querySelectorAll('.activity-checkbox:checked');
            if (selectedCheckboxes.length === 0) {
                alert('Pilih aktivitas terlebih dahulu');
                this.value = '';
                return;
            }
            
            if (confirm(`Apakah Anda yakin ingin mengubah status ${selectedCheckboxes.length} aktivitas menjadi "${this.options[this.selectedIndex].text}"?`)) {
                const activityIds = Array.from(selectedCheckboxes).map(checkbox => checkbox.value);
                
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("activities.bulk-update-status") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'PATCH';
                form.appendChild(methodField);
                
                const statusField = document.createElement('input');
                statusField.type = 'hidden';
                statusField.name = 'status';
                statusField.value = selectedStatus;
                form.appendChild(statusField);
                
                activityIds.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'activity_ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
                
                document.body.appendChild(form);
                form.submit();
            } else {
                this.value = '';
            }
        });

        bulkDeleteBtn.addEventListener('click', function() {
            const selectedCheckboxes = document.querySelectorAll('.activity-checkbox:checked');
            deleteCountSpan.textContent = selectedCheckboxes.length;
            bulkDeleteModal.classList.remove('hidden');
        });

        cancelBulkDeleteBtn.addEventListener('click', function() {
            bulkDeleteModal.classList.add('hidden');
        });

        confirmBulkDeleteBtn.addEventListener('click', function() {
            const selectedCheckboxes = document.querySelectorAll('.activity-checkbox:checked');
            const activityIds = Array.from(selectedCheckboxes).map(checkbox => checkbox.value);
            
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("activities.bulk-delete") }}';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            form.appendChild(csrfToken);
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            form.appendChild(methodField);
            
            activityIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'activity_ids[]';
                input.value = id;
                form.appendChild(input);
            });
            
            document.body.appendChild(form);
            form.submit();
        });

        bulkDeleteModal.addEventListener('click', function(e) {
            if (e.target === bulkDeleteModal) {
                bulkDeleteModal.classList.add('hidden');
            }
        });
    });
</script>

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Hide Alpine.js elements until they're loaded */
[x-cloak] {
    display: none !important;
}
</style>
@endsection