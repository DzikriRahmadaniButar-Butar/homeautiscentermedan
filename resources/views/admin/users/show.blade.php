@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    {{-- Main Content Area (Optimized to max-w-5xl, which is already set) --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6"> {{-- Reduced mb-8 to mb-6 --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Kelola User</h1> {{-- Adjusted text-3xl for slightly smaller feel --}}
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kelola semua user yang terdaftar di sistem</p> {{-- Reduced mt-2 to mt-1 and text size to sm --}}
                </div>
                <div class="mt-4 sm:mt-0 flex space-x-3">
                    <a href="{{ route('admin.users.export') }}" 
                       class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export CSV
                    </a>
                    <a href="{{ route('admin.users.create') }}" 
                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Tambah User
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 mb-6 p-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm">Menampilkan detail untuk: <span class="font-semibold text-gray-900 dark:text-white">{{ $user->name }}</span></p>
        </div>
    </div>

    {{-- User Detail Modal Overlay --}}
    {{-- Added overflow-hidden to prevent document scroll --}}
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-hidden" onclick="closeModal()">
        
        {{-- Modal Container (Max-width is good, removed max-height to use flex for scrolling) --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl max-w-xl w-full mx-4 flex flex-col h-auto max-h-[90vh] transform transition-all duration-300 scale-100" onclick="event.stopPropagation()">
            
            <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-t-lg flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3B82F6&color=ffffff" alt="{{ $user->name }}"> {{-- Reduced image size --}}
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail User</h3> {{-- Reduced text size --}}
                        <p class="text-xs text-gray-500 dark:text-gray-400">Informasi lengkap pengguna</p> {{-- Reduced text size --}}
                    </div>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full p-1.5 transition-colors duration-200" onclick="closeModal()"> {{-- Reduced padding --}}
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"> {{-- Reduced icon size --}}
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-4 overflow-y-auto"> {{-- Adjusted p-6 to p-4 --}}
                <div class="grid gap-4"> {{-- Adjusted gap-6 to gap-4 --}}
                    
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-gray-700 dark:to-gray-600 rounded-lg p-3"> {{-- Adjusted p-6 to p-3 --}}
                        <div class="flex items-center space-x-3"> {{-- Adjusted space-x-4 to space-x-3 --}}
                            <div class="flex-shrink-0">
                                <img class="h-12 w-12 rounded-full ring-2 ring-white dark:ring-gray-800" src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3B82F6&color=ffffff&size=64" alt="{{ $user->name }}"> {{-- Reduced image size (h-16 w-16 -> h-12 w-12) and ring --}}
                            </div>
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $user->name }}</h4> {{-- Reduced text size --}}
                                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $user->email }}</p>
                                <div class="mt-1 flex items-center space-x-1"> {{-- Reduced mt and space-x --}}
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' : 
                                            ($user->role === 'therapist' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                             'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                        {{ $user->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' }}">
                                        {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-1 gap-4"> {{-- Enforced single column on MD screens for compactness --}}
                        
                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4"> {{-- Adjusted p-5 to p-4 --}}
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center"> {{-- Reduced text size and margin --}}
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"> {{-- Reduced icon size --}}
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Informasi Dasar
                            </h5>
                            <div class="space-y-2"> {{-- Reduced space-y-3 to space-y-2 --}}
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">ID</span> {{-- Reduced text size --}}
                                    <span class="text-xs text-gray-900 dark:text-white font-mono bg-gray-100 dark:bg-gray-600 px-1.5 py-0.5 rounded">#{{ $user->id }}</span> {{-- Reduced text size and padding --}}
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</span> {{-- Reduced text size --}}
                                    <span class="text-xs text-gray-900 dark:text-white font-semibold">{{ $user->name }}</span> {{-- Reduced text size --}}
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Email</span> {{-- Reduced text size --}}
                                    <span class="text-xs text-gray-900 dark:text-white">{{ $user->email }}</span> {{-- Reduced text size --}}
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Role</span> {{-- Reduced text size --}}
                                    <span class="inline-flex items-center px-1.5 py-0.5 text-xs font-medium rounded
                                        {{ $user->role === 'admin' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300' : 
                                            ($user->role === 'therapist' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300' : 
                                             'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300') }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4 md:col-span-1"> {{-- Adjusted p-5 to p-4 and col-span-2 to col-span-1 for grid consistency --}}
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center"> {{-- Reduced text size and margin --}}
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"> {{-- Reduced icon size --}}
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Timeline
                            </h5>
                            <div class="grid grid-cols-2 gap-3"> {{-- Reduced gap-4 to gap-3 --}}
                                <div class="flex items-center space-x-3 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg"> {{-- Reduced p-3 to p-2 --}}
                                    <div class="flex-shrink-0">
                                        <div class="w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center"> {{-- Reduced size --}}
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"> {{-- Reduced icon size --}}
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-900 dark:text-white">Bergabung</p> {{-- Reduced text size --}}
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($user->created_at)->format('d M Y, H:i') }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ \Carbon\Carbon::parse($user->created_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg"> {{-- Reduced p-3 to p-2 --}}
                                    <div class="flex-shrink-0">
                                        <div class="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center"> {{-- Reduced size --}}
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"> {{-- Reduced icon size --}}
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-900 dark:text-white">Update Terakhir</p> {{-- Reduced text size --}}
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($user->updated_at)->format('d M Y, H:i') }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ \Carbon\Carbon::parse($user->updated_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-b-lg flex-shrink-0"> {{-- Adjusted p-6 to p-4 and added flex-shrink-0 --}}
                <button type="button" 
                    class="px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200" 
                    onclick="closeModal()">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Tutup
                </button>
                <a href="{{ route('admin.users.edit', $user) }}" 
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit User
                </a>
            </div>
            
        </div>
    </div>
</div>

<script>
    function closeModal() {
        // Redirect back to users index page
        window.location.href = "{{ route('admin.users.index') }}";
    }

    // Close modal when pressing Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeModal();
        }
    });

    // Add entrance animation
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.querySelector('[onclick="event.stopPropagation()"]');
        modal.style.transform = 'scale(0.9)';
        modal.style.opacity = '0';
        
        setTimeout(() => {
            modal.style.transition = 'all 0.3s ease-out';
            modal.style.transform = 'scale(1)';
            modal.style.opacity = '1';
        }, 10);
    });
</script>
@endsection