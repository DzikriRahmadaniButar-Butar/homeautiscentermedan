<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GoalController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\AdminUserController;

use App\Models\Activity;
use App\Models\Student;

Route::get('/report/access', [ReportController::class, 'showAccessForm'])->name('access.form');
Route::post('/report/access', [ReportController::class, 'checkAccessCode'])->name('access.check');
Route::get('/report/{student}', [ReportController::class, 'show'])->name('report.show');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Dashboard

    // PENTING: Bulk delete routes HARUS di atas resource routes
    Route::delete('/students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulk-delete');
    Route::delete('/goals/bulk-delete', [GoalController::class, 'bulkDelete'])->name('goals.bulk-delete');
    Route::delete('/activities/bulk-delete', [ActivityController::class, 'bulkDelete'])->name('activities.bulk-delete');
    Route::delete('activities/bulk-delete', [ActivityController::class, 'bulkDelete'])
         ->name('activities.bulk-delete');
    Route::patch('/activities/{activity}/status', [ActivityController::class, 'updateStatus'])
         ->name('activities.update-status');
    Route::patch('/activities/bulk-status', [ActivityController::class, 'bulkUpdateStatus'])
         ->name('activities.bulk-update-status');


    // Resource routes SETELAH bulk delete routes
    Route::resource('students', StudentController::class);
    Route::resource('goals', GoalController::class);
    Route::resource('activities', ActivityController::class);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // User bulk delete SEBELUM resource routes
    Route::delete('users/bulk-delete', [AdminUserController::class, 'bulkDelete'])->name('users.bulk-delete');
    
    // User Management Routes
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Additional User Management Routes
    Route::patch('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::get('users-export', [AdminUserController::class, 'export'])->name('users.export');
});

Route::get('/', function () {
    // Ambil 5 aktivitas mendatang (tanggal >= hari ini)
    $upcomingActivities = Activity::with(['student', 'goal'])
        ->where('date', '>=', now()->startOfDay())
        ->orderBy('date', 'asc')
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    
    // Statistik untuk quick stats section
    $totalActivities = Activity::count();
    $totalStudents = Student::count();
    $completedActivities = Activity::where('status', 'completed')->count();
    $completionRate = $totalActivities > 0 
        ? round(($completedActivities / $totalActivities) * 100) 
        : 0;
    
    return view('welcome', compact(
        'upcomingActivities',
        'totalActivities',
        'totalStudents',
        'completionRate'
    ));
});

require __DIR__.'/auth.php';