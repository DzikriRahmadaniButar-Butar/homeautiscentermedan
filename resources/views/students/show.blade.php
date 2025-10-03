@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    {{-- Main Content Area --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-white">Detail Siswa</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Informasi lengkap data siswa</p>
                </div>
                <div class="mt-4 sm:mt-0 flex space-x-3">
                    <a href="{{ route('students.index') }}" 
                       class="inline-flex items-center px-3 py-1.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali
                    </a>
                    <a href="{{ route('students.edit', $student) }}" 
                       class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit Siswa
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 mb-6 p-6">
            <p class="text-gray-600 dark:text-gray-400 text-sm">Menampilkan detail untuk: <span class="font-semibold text-gray-900 dark:text-white">{{ $student->name }}</span></p>
        </div>
    </div>

    {{-- Student Detail Modal Overlay --}}
    <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 overflow-hidden" onclick="closeModal()">
        
        {{-- Modal Container --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl max-w-xl w-full mx-4 flex flex-col h-auto max-h-[90vh] transform transition-all duration-300 scale-100" onclick="event.stopPropagation()">
            
            <div class="flex justify-between items-center p-4 border-b border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-t-lg flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=10B981&color=ffffff" alt="{{ $student->name }}">
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Siswa</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Informasi lengkap siswa</p>
                    </div>
                </div>
                <button type="button" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-full p-1.5 transition-colors duration-200" onclick="closeModal()">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <div class="p-4 overflow-y-auto">
                <div class="grid gap-4">
                    
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 dark:from-gray-700 dark:to-gray-600 rounded-lg p-3">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <img class="h-12 w-12 rounded-full ring-2 ring-white dark:ring-gray-800" src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=10B981&color=ffffff&size=64" alt="{{ $student->name }}">
                            </div>
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $student->name }}</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-300">{{ $student->age }} tahun</p>
                                <div class="mt-1 flex items-center space-x-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                        Siswa Aktif
                                    </span>
                                    @if($student->gender)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300">
                                        {{ ucfirst($student->gender) }}
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-1 gap-4">
                        
                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                </svg>
                                Informasi Siswa
                            </h5>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">ID</span>
                                    <span class="text-xs text-gray-900 dark:text-white font-mono bg-gray-100 dark:bg-gray-600 px-1.5 py-0.5 rounded">#{{ $student->id }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</span>
                                    <span class="text-xs text-gray-900 dark:text-white font-semibold">{{ $student->name }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Usia</span>
                                    <span class="text-xs text-gray-900 dark:text-white">{{ $student->age }} tahun</span>
                                </div>
                                @if($student->gender)
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Jenis Kelamin</span>
                                    <span class="text-xs text-gray-900 dark:text-white">{{ ucfirst($student->gender) }}</span>
                                </div>
                                @endif
                                @if($student->birth_date)
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal Lahir</span>
                                    <span class="text-xs text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($student->birth_date)->format('d M Y') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                Informasi Orang Tua
                            </h5>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Nama Orang Tua</span>
                                    <span class="text-xs text-gray-900 dark:text-white font-semibold">{{ $student->parent_name }}</span>
                                </div>
                                @if($student->parent_phone)
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">No. Telepon</span>
                                    <span class="text-xs text-gray-900 dark:text-white">{{ $student->parent_phone }}</span>
                                </div>
                                @endif
                                @if($student->parent_email)
                                <div class="flex justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Email</span>
                                    <span class="text-xs text-gray-900 dark:text-white">{{ $student->parent_email }}</span>
                                </div>
                                @endif
                                @if($student->address)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Alamat</span>
                                    <span class="text-xs text-gray-900 dark:text-white leading-relaxed">{{ $student->address }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        @if($student->notes || $student->medical_conditions)
                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                Catatan Tambahan
                            </h5>
                            <div class="space-y-2">
                                @if($student->medical_conditions)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Kondisi Medis</span>
                                    <span class="text-xs text-gray-900 dark:text-white leading-relaxed">{{ $student->medical_conditions }}</span>
                                </div>
                                @endif
                                @if($student->notes)
                                <div class="flex flex-col space-y-1">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">Catatan</span>
                                    <span class="text-xs text-gray-900 dark:text-white leading-relaxed">{{ $student->notes }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="bg-white dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600 p-4">
                            <h5 class="text-base font-semibold text-gray-900 dark:text-white mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Timeline
                            </h5>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="flex items-center space-x-3 p-2 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                    <div class="flex-shrink-0">
                                        <div class="w-7 h-7 bg-green-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-900 dark:text-white">Terdaftar</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($student->created_at)->format('d M Y, H:i') }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ \Carbon\Carbon::parse($student->created_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 p-2 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                    <div class="flex-shrink-0">
                                        <div class="w-7 h-7 bg-blue-500 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-900 dark:text-white">Update Terakhir</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($student->updated_at)->format('d M Y, H:i') }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500">{{ \Carbon\Carbon::parse($student->updated_at)->diffForHumans() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-b-lg flex-shrink-0">
                <button type="button" 
                    class="px-3 py-1.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors duration-200" 
                    onclick="closeModal()">
                    <svg class="w-4 h-4 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Tutup
                </button>
                <a href="{{ route('students.edit', $student) }}" 
                    class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Siswa
                </a>
            </div>
            
        </div>
    </div>
</div>

<script>
    function closeModal() {
        // Redirect back to students index page
        window.location.href = "{{ route('students.index') }}";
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