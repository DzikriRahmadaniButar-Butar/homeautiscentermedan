<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laporan Perkembangan - {{ $student->name }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-in-out',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0', transform: 'translateY(10px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        bounceGentle: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-5px)' }
                        }
                    }
                }
            }
        }
    </script>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-green-50 min-h-screen">
    <div class="container mx-auto p-4 sm:p-6 lg:p-8">
        <!-- Header Section -->
        <div class="text-center mb-8 animate-fade-in">
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-green-500 rounded-full flex items-center justify-center shadow-xl animate-bounce-gentle">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
            </div>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-green-600 bg-clip-text text-transparent mb-2">
                Laporan Perkembangan Anak
            </h1>
            <p class="text-gray-600 text-lg">Ringkasan pembelajaran dan aktivitas terkini</p>
        </div>

        <div class="max-w-6xl mx-auto space-y-8">
            <!-- Student Information Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-slide-up">
                <div class="bg-gradient-to-r from-blue-500 to-green-500 px-8 py-6">
                    <div class="flex items-center justify-between space-x-6">
                        <div class="flex">
                            <div class="w-16 h-16 bg-white  bg-opacity-20 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-white " fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <div class="text-white px-3">
                                <h2 class="text-3xl font-bold">{{ $student->name }}</h2>
                                <p class="text-blue-100 text-lg">Laporan Perkembangan Personal</p>
                            </div>
                        </div>
                        <a href="{{ url('/report/access') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-green-400 hover:border-4 border-4 border-green-500  hover:border-blue-500 text-gray-900 font-bold dark:text-gray-300 rounded-lg transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali
                        </a>
                    </div>
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="text-center p-4 bg-blue-100 rounded-xl border border-blue-300">
                            <div class="text-2xl font-bold text-blue-600">{{ $student->age }}</div>
                            <div class="text-sm text-gray-600 font-medium">Tahun</div>
                            <div class="text-xs text-gray-500 mt-1">Usia Saat Ini</div>
                        </div>
                        
                        <div class="text-center p-4 bg-green-100 rounded-xl border border-green-300">
                            <div class="text-2xl font-bold text-green-600">{{ $student->goals->count() }}</div>
                            <div class="text-sm text-gray-600 font-medium">Goal</div>
                            <div class="text-xs text-gray-500 mt-1">Target Pembelajaran</div>
                        </div>
                        
                        <div class="text-center p-4 bg-purple-100 rounded-xl border border-purple-300">
                            <div class="text-2xl font-bold text-purple-600">
                                {{ $student->goals->sum(function($goal) { return $goal->activities->count(); }) }}
                            </div>
                            <div class="text-sm text-gray-600 font-medium">Aktivitas</div>
                            <div class="text-xs text-gray-500 mt-1">Total Kegiatan</div>
                        </div>
                        
                        <div class="text-center p-4 bg-yellow-100 rounded-xl border border-yellow-300">
                            <div class="text-2xl font-bold text-yellow-600">
                                {{ $student->goals->sum(function($goal) { return $goal->activities->where('status', 'completed')->count(); }) }}
                            </div>
                            <div class="text-sm text-gray-600 font-medium">Selesai</div>
                            <div class="text-xs text-gray-500 mt-1">Aktivitas Tuntas</div>
                        </div>
                    </div>
                    
                    <div class="mt-8 p-6 bg-gray-100 rounded-xl">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Keluarga</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                                <span class="text-gray-600">Orang Tua:</span>
                                <span class="font-medium text-gray-800">{{ $student->parent_name }}</span>
                            </div>
                            @if($student->phone)
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-600">Telepon:</span>
                                <span class="font-medium text-gray-800">{{ $student->phone }}</span>
                            </div>
                            @endif
                            @if($student->address)
                            <div class="flex items-start space-x-3 md:col-span-2">
                                <svg class="w-5 h-5 text-gray-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-gray-600">Alamat:</span>
                                <span class="font-medium text-gray-800">{{ $student->address }}</span>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Goals and Activities Section -->
            @forelse($student->goals as $index => $goal)
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden animate-slide-up" style="animation-delay: {{ ($index + 1) * 0.1 }}s">
                <!-- Goal Header -->
                <div class="bg-gradient-to-r from-purple-500 to-pink-500 px-8 py-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-white">{{ $goal->title }}</h3>
                            <p class="text-purple-100 mt-1">Dimulai: {{ $goal->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-right">
                            <div class="bg-white bg-opacity-20 rounded-full px-4 py-2">
                                <span class="text-white font-semibold">{{ $goal->activities->count() }} Aktivitas</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-8">
                    <!-- Goal Description -->
                    <div class="mb-8">
                        <h4 class="text-lg font-semibold text-gray-800 mb-3">Deskripsi Program</h4>
                        <p class="text-gray-700 leading-relaxed bg-gray-100 p-4 rounded-xl">{{ $goal->description }}</p>
                    </div>

                    <!-- Short Term Goals -->
                    <div class="mb-8">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-green-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Target Jangka Pendek
                        </h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach(array_filter(explode("\n", $goal->short_term_goals)) as $stGoal)
                            <div class="flex items-start space-x-3 p-4 bg-green-50 rounded-xl border border-green-100">
                                <div class="w-2 h-2 bg-green-500 rounded-full mt-2 flex-shrink-0"></div>
                                <span class="text-gray-700">{{ trim($stGoal) }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Activities Progress -->
                    @if($goal->activities->count() > 0)
                    <div class="mb-6">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                            <svg class="w-5 h-5 text-blue-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Aktivitas & Progress
                        </h4>

                        <!-- Progress Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            @php
                                $totalActivities = $goal->activities->count();
                                $completedActivities = $goal->activities->where('status', 'completed')->count();
                                $inProgressActivities = $goal->activities->where('status', 'in_progress')->count();
                                $pendingActivities = $goal->activities->where('status', 'pending')->count();
                                $progressPercentage = $totalActivities > 0 ? ($completedActivities / $totalActivities) * 100 : 0;
                            @endphp
                            
                            <div class="text-center p-4 bg-green-100 rounded-xl">
                                <div class="text-xl font-bold text-green-600">{{ $completedActivities }}</div>
                                <div class="text-xs text-gray-600">Selesai</div>
                            </div>
                            <div class="text-center p-4 bg-blue-100 rounded-xl">
                                <div class="text-xl font-bold text-blue-600">{{ $inProgressActivities }}</div>
                                <div class="text-xs text-gray-600">Berlangsung</div>
                            </div>
                            <div class="text-center p-4 bg-yellow-100 rounded-xl">
                                <div class="text-xl font-bold text-yellow-600">{{ $pendingActivities }}</div>
                                <div class="text-xs text-gray-600">Tertunda</div>
                            </div>
                            <div class="text-center p-4 bg-purple-100 rounded-xl">
                                <div class="text-xl font-bold text-purple-600">{{ number_format($progressPercentage, 1) }}%</div>
                                <div class="text-xs text-gray-600">Progress</div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-6">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-600">Progress Keseluruhan</span>
                                <span class="text-sm font-medium text-gray-900">{{ number_format($progressPercentage, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-green-400 to-blue-500 h-3 rounded-full transition-all duration-1000 ease-out" 
                                     style="width: {{ $progressPercentage }}%"></div>
                            </div>
                        </div>

                        <!-- Activities List -->
                        <div class="space-y-4">
                            @foreach($goal->activities->sortByDesc('date')->take(10) as $activity)
                            <div class="border border-gray-200 rounded-xl p-6 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="text-sm font-medium text-gray-500">
                                            {{ $activity->date->format('d M Y') }}
                                        </div>
                                        @if($activity->status)
                                            @php
                                                $statusConfig = [
                                                    'pending' => ['bg-yellow-100', 'text-yellow-800', 'Tertunda'],
                                                    'in_progress' => ['bg-blue-100', 'text-blue-800', 'Berlangsung'], 
                                                    'completed' => ['bg-green-100', 'text-green-800', 'Selesai'],
                                                    'cancelled' => ['bg-red-100', 'text-red-800', 'Dibatalkan']
                                                ];
                                                $config = $statusConfig[$activity->status] ?? ['bg-gray-100', 'text-gray-800', ucfirst($activity->status)];
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $config[0] }} {{ $config[1] }}">
                                                {{ $config[2] }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        {{ $activity->date->diffForHumans() }}
                                    </div>
                                </div>
                                <p class="text-gray-700 leading-relaxed">{{ $activity->description }}</p>
                            </div>
                            @endforeach
                            
                            @if($goal->activities->count() > 10)
                            <div class="text-center p-4 bg-gray-50 rounded-xl">
                                <p class="text-gray-600 text-sm">
                                    Dan {{ $goal->activities->count() - 10 }} aktivitas lainnya...
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @else
                    <div class="text-center py-12 bg-gray-50 rounded-xl">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Aktivitas</h3>
                        <p class="text-gray-600">Aktivitas untuk goal ini akan segera dimulai.</p>
                    </div>
                    @endif
                </div>
            </div>
            @empty
            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-12 text-center animate-slide-up">
                <svg class="w-20 h-20 text-gray-400 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-2xl font-medium text-gray-900 mb-2">Belum Ada Program</h3>
                <p class="text-gray-600 text-lg">Program pembelajaran untuk {{ $student->name }} akan segera dimulai.</p>
            </div>
            @endforelse

            <!-- Footer Information -->
            <div class="bg-gradient-to-r from-blue-500 to-green-500 rounded-2xl p-8 text-white text-center animate-slide-up" style="animation-delay: 0.5s">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-lg font-medium">Diakses pada: {{ now()->format('d M Y, H:i') }} WIB</span>
                </div>
                <p class="text-blue-100 max-w-2xl mx-auto">
                    Laporan ini menampilkan perkembangan terkini dari program pembelajaran. 
                    Untuk informasi lebih lanjut, silakan hubungi terapis atau pendidik yang menangani.
                </p>
                <div class="mt-6 pt-6 border-t border-blue-400">
                    <p class="text-sm text-blue-100">
                        Laporan ini bersifat pribadi dan rahasia. Mohon jaga kerahasiaan informasi yang ada di dalamnya.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>