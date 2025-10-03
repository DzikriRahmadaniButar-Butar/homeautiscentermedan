<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Student;
use App\Models\Goal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['student', 'goal']);

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('description', 'like', "%{$searchTerm}%")
                  ->orWhereHas('student', function ($studentQuery) use ($searchTerm) {
                      $studentQuery->where('name', 'like', "%{$searchTerm}%");
                  })
                  ->orWhereHas('goal', function ($goalQuery) use ($searchTerm) {
                      $goalQuery->where('title', 'like', "%{$searchTerm}%");
                  });
            });
        }

        // Student filter
        if ($request->filled('student_filter')) {
            $query->where('student_id', $request->student_filter);
        }

        // Goal filter
        if ($request->filled('goal_filter')) {
            $query->where('goal_id', $request->goal_filter);
        }

        // Date filter
        if ($request->filled('date_filter')) {
            $dateFilter = $request->date_filter;
            $today = Carbon::today();

            switch ($dateFilter) {
                case 'today':
                    $query->whereDate('date', $today);
                    break;
                case 'week':
                    $startOfWeek = $today->copy()->startOfWeek();
                    $endOfWeek = $today->copy()->endOfWeek();
                    $query->whereBetween('date', [$startOfWeek, $endOfWeek]);
                    break;
                case 'month':
                    $query->whereMonth('date', $today->month)
                          ->whereYear('date', $today->year);
                    break;
                case 'year':
                    $query->whereYear('date', $today->year);
                    break;
            }
        }

        // Sort by date (newest first)
        $query->orderBy('date', 'desc')->orderBy('created_at', 'desc');

        // Paginate results
        $activities = $query->paginate(12)->withQueryString();

        // Get all students and goals for filter dropdowns
        $students = Student::orderBy('name')->get();
        $goals = Goal::orderBy('title')->get();

        return view('activities.index', compact('activities', 'students', 'goals'));
    }

    public function bulkDelete(Request $request)
    {
        $request->validate([
            'activity_ids' => 'required|array',
            'activity_ids.*' => 'exists:activities,id'
        ]);

        try {
            $deletedCount = Activity::whereIn('id', $request->activity_ids)->delete();
            
            return redirect()->route('activities.index')
                ->with('success', "Berhasil menghapus {$deletedCount} aktivitas.");
        } catch (\Exception $e) {
            return redirect()->route('activities.index')
                ->with('error', 'Terjadi kesalahan saat menghapus aktivitas.');
        }
    }

    public function show(Activity $activity)
    {
        $activity->load(['student', 'goal']);
        return view('activities.show', compact('activity'));
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        $goals = Goal::orderBy('title')->get();
        return view('activities.create', compact('students', 'goals'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'goal_id' => 'nullable|exists:goals,id',
            'description' => 'required|string|max:1000',
            'date' => 'required|date',
        ]);

        Activity::create($request->all());

        return redirect()->route('activities.index')
            ->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        $students = Student::orderBy('name')->get();
        $goals = Goal::orderBy('title')->get();
        return view('activities.edit', compact('activity', 'students', 'goals'));
    }

    public function update(Request $request, Activity $activity)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'goal_id' => 'nullable|exists:goals,id',
            'description' => 'required|string|max:1000',
            'date' => 'required|date',
        ]);

        $activity->update($request->all());

        return redirect()->route('activities.index')
            ->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        try {
            $activity->delete();
            return redirect()->route('activities.index')
                ->with('success', 'Aktivitas berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('activities.index')
                ->with('error', 'Terjadi kesalahan saat menghapus aktivitas.');
        }
    }

    public function updateStatus(Activity $activity, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled'
        ]);

        $activity->update(['status' => $request->status]);

        return back()->with('success', 'Status aktivitas berhasil diubah.');
    }

    public function bulkUpdateStatus(Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'activity_ids' => 'required|array',
            'activity_ids.*' => 'exists:activities,id'
        ]);

        Activity::whereIn('id', $request->activity_ids)
            ->update(['status' => $request->status]);

        return back()->with('success', count($request->activity_ids) . ' aktivitas berhasil diupdate.');
    }
}