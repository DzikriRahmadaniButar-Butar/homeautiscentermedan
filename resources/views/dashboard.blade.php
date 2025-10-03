@extends('layouts.app')

@section('content')
<div class="w-full">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                <h2 class="text-2xl font-bold mb-6 text-gray-900 dark:text-gray-100">Dashboard</h2>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                    <div class="bg-blue-300 dark:bg-blue-900 p-4 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">TOTAL SISWA</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalStudents }}</p>
                    </div>
                    <div class="bg-green-300 dark:bg-green-900 p-4 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">TOTAL GOALS</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalGoals }}</p>
                    </div>
                    <div class="bg-yellow-300 dark:bg-yellow-900 p-4 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">TOTAL AKTIVITAS</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $totalActivities }}</p>
                    </div>
                </div>
                
                <hr class="my-6 border-gray-200 dark:border-gray-700">
                
                <!-- Aktivitas Terbaru -->
                <h3 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Aktivitas Terbaru</h3>
                <div class="space-y-4">
                    @foreach($recentActivities as $activity)
                    <div class="border border-gray-200 dark:border-gray-700 rounded p-4 bg-gray-100 dark:bg-gray-700">
                        <h4 class="font-bold text-gray-900 dark:text-gray-100">{{ $activity->student->name }}</h4>
                        <p class="text-gray-800 dark:text-gray-200">{{ $activity->goal->title }}</p>
                        <p class="text-gray-600 dark:text-gray-400">{{ Str::limit($activity->description, 100) }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-500">{{ $activity->date->format('d/m/Y') }}</p>
                    </div>
                    @endforeach
                </div>
                
                <hr class="my-6 border-gray-200 dark:border-gray-700">
                
                <!-- Quick Actions -->
                <h3 class="text-xl font-semibold mb-4 text-gray-900 dark:text-gray-100">Quick Actions</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('students.create') }}" class="bg-gray-300 dark:bg-gray-700 p-4 rounded text-center hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-100 transition duration-150 ease-in-out">
                        Tambah Siswa Baru
                    </a>
                    <a href="{{ route('goals.create') }}" class="bg-gray-300 dark:bg-gray-700 p-4 rounded text-center hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-100 transition duration-150 ease-in-out">
                        Buat Goal Baru
                    </a>
                    <a href="{{ route('activities.create') }}" class="bg-gray-300 dark:bg-gray-700 p-4 rounded text-center hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-100 transition duration-150 ease-in-out">
                        Input Aktivitas
                    </a>
                    <a href="{{ route('access.form') }}" class="bg-gray-300 dark:bg-gray-700 p-4 rounded text-center hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-900 dark:text-gray-100 transition duration-150 ease-in-out">
                        Lihat Laporan
                    </a>
                </div>
            </div>
    </div>
</div>
@endsection