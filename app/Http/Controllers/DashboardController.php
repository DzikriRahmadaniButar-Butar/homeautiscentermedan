<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Goal;
use App\Models\Activity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalGoals = Goal::count();
        $totalActivities = Activity::count();
        $recentActivities = Activity::with(['student', 'goal'])->latest()->take(5)->get();

        return view('dashboard', compact('totalStudents', 'totalGoals', 'totalActivities', 'recentActivities'));
    }
}