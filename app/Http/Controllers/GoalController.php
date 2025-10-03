<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Goal;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class GoalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $query = Goal::with(['student']);

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->get('search');
                $query->where(function($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('student', function($studentQuery) use ($search) {
                          $studentQuery->where('name', 'like', "%{$search}%");
                      });
                });
            }

            // Student filter
            if ($request->filled('student_filter')) {
                $query->where('student_id', $request->get('student_filter'));
            }

            // Date filter
            if ($request->filled('date_filter')) {
                $dateFilter = $request->get('date_filter');
                switch ($dateFilter) {
                    case 'today':
                        $query->whereDate('created_at', today());
                        break;
                    case 'week':
                        $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                        break;
                    case 'month':
                        $query->whereMonth('created_at', now()->month)
                              ->whereYear('created_at', now()->year);
                        break;
                    case 'year':
                        $query->whereYear('created_at', now()->year);
                        break;
                }
            }

            // Get goals with pagination
            $goals = $query->orderBy('created_at', 'desc')->paginate(12);

            // Preserve query parameters in pagination
            $goals->appends($request->query());

            // Get all students for filter dropdown
            $students = Student::orderBy('name', 'asc')->get();

            return view('goals.index', compact('goals', 'students'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data goals: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            // Ambil semua student untuk dropdown
            $students = Student::orderBy('name', 'asc')->get();

            // Jika tidak ada students, redirect dengan pesan
            if ($students->isEmpty()) {
                return redirect()->route('goals.index')
                    ->with('error', 'Tidak ada data siswa. Silakan tambahkan siswa terlebih dahulu.');
            }

            return view('goals.create', compact('students'));
        } catch (\Exception $e) {
            // Jika terjadi error, pastikan students tetap ada (kosong)
            $students = collect();
            return view('goals.create', compact('students'))
                ->with('error', 'Terjadi kesalahan saat memuat data siswa: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:10',
            'short_term_goals' => 'required|string|min:10',
        ], [
            'student_id.required' => 'Pilih siswa terlebih dahulu',
            'student_id.exists' => 'Siswa yang dipilih tidak valid',
            'title.required' => 'Judul goal wajib diisi',
            'title.min' => 'Judul goal minimal 3 karakter',
            'title.max' => 'Judul goal maksimal 255 karakter',
            'description.required' => 'Deskripsi goal wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter',
            'short_term_goals.required' => 'Target jangka pendek wajib diisi',
            'short_term_goals.min' => 'Target jangka pendek minimal 10 karakter',
        ]);

        try {
            DB::beginTransaction();

            // Buat goal baru
            $goal = Goal::create([
                'student_id' => $request->student_id,
                'title' => $request->title,
                'description' => $request->description,
                'short_term_goals' => $request->short_term_goals,
            ]);

            DB::commit();

            return redirect()->route('goals.show', $goal->id)
                ->with('success', 'Goal berhasil dibuat dan siap untuk dijalankan!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan goal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try {
            $goal = Goal::with(['student', 'activities'])
                ->findOrFail($id);

            // Hitung statistik progress jika ada
            $progressStats = [
                'total_activities' => $goal->activities->count(),
                'completed_activities' => $goal->activities->where('status', 'completed')->count(),
                'progress_percentage' => 0,
            ];

            if ($progressStats['total_activities'] > 0) {
                $progressStats['progress_percentage'] = round(
                    ($progressStats['completed_activities'] / $progressStats['total_activities']) * 100
                );
            }

            return view('goals.show', compact('goal', 'progressStats'));
        } catch (\Exception $e) {
            return redirect()->route('goals.index')->with('error', 'Goal tidak ditemukan atau terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $goal = Goal::with('student')->findOrFail($id);
            
            // Ambil semua student untuk dropdown
            $students = Student::orderBy('name', 'asc')->get();

            // Jika tidak ada students, redirect dengan pesan
            if ($students->isEmpty()) {
                return redirect()->route('goals.index')
                    ->with('error', 'Tidak ada data siswa. Tidak dapat mengedit goal.');
            }

            return view('goals.edit', compact('goal', 'students'));
        } catch (\Exception $e) {
            return redirect()->route('goals.index')
                ->with('error', 'Goal tidak ditemukan atau terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi input
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'title' => 'required|string|max:255|min:3',
            'description' => 'required|string|min:10',
            'short_term_goals' => 'required|string|min:10',
        ], [
            'student_id.required' => 'Pilih siswa terlebih dahulu',
            'student_id.exists' => 'Siswa yang dipilih tidak valid',
            'title.required' => 'Judul goal wajib diisi',
            'title.min' => 'Judul goal minimal 3 karakter',
            'title.max' => 'Judul goal maksimal 255 karakter',
            'description.required' => 'Deskripsi goal wajib diisi',
            'description.min' => 'Deskripsi minimal 10 karakter',
            'short_term_goals.required' => 'Target jangka pendek wajib diisi',
            'short_term_goals.min' => 'Target jangka pendek minimal 10 karakter',
        ]);

        try {
            DB::beginTransaction();

            $goal = Goal::findOrFail($id);

            // Update goal
            $goal->update([
                'student_id' => $request->student_id,
                'title' => $request->title,
                'description' => $request->description,
                'short_term_goals' => $request->short_term_goals,
            ]);

            DB::commit();

            return redirect()->route('goals.show', $goal->id)
                ->with('success', 'Goal berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui goal: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $goal = Goal::findOrFail($id);

            // Cek apakah goal bisa dihapus (misal: tidak boleh hapus jika ada aktivitas)
            if ($goal->activities && $goal->activities->count() > 0) {
                return redirect()->back()->with('error', 'Goal tidak dapat dihapus karena sudah memiliki aktivitas terkait.');
            }

            $studentName = $goal->student->name ?? 'Unknown';
            $goalTitle = $goal->title;

            $goal->delete();

            DB::commit();

            return redirect()->route('goals.index')
                ->with('success', "Goal '{$goalTitle}' untuk siswa {$studentName} berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus goal: ' . $e->getMessage());
        }
    }

    /**
     * Get goal data for AJAX requests
     */
    public function getGoalData(string $id)
    {
        try {
            $goal = Goal::with(['student', 'activities'])
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $goal
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Goal tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Bulk delete selected goals
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'goal_ids' => 'required|array|min:1',
            'goal_ids.*' => 'exists:goals,id',
        ], [
            'goal_ids.required' => 'Pilih setidaknya satu goal untuk dihapus',
            'goal_ids.min' => 'Pilih setidaknya satu goal untuk dihapus',
            'goal_ids.*.exists' => 'Salah satu goal yang dipilih tidak valid',
        ]);

        try {
            DB::beginTransaction();

            $goalIds = $request->get('goal_ids');
            
            // Cek apakah ada goal yang memiliki activities
            $goalsWithActivities = Goal::whereIn('id', $goalIds)
                ->whereHas('activities')
                ->count();

            if ($goalsWithActivities > 0) {
                return redirect()->back()->with('error', 
                    "Tidak dapat menghapus {$goalsWithActivities} goal karena sudah memiliki aktivitas terkait. Silakan hapus aktivitas terlebih dahulu.");
            }

            // Get goals info before deletion for success message
            $goals = Goal::with('student')->whereIn('id', $goalIds)->get();
            $deletedCount = $goals->count();

            // Delete the goals
            Goal::whereIn('id', $goalIds)->delete();

            DB::commit();

            return redirect()->route('goals.index')
                ->with('success', "Berhasil menghapus {$deletedCount} goal.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus goals: ' . $e->getMessage());
        }
    }
}