<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('parent_name', 'like', "%{$search}%");
            });
        }

        // Age filter
        if ($request->filled('age_filter')) {
            $ageFilter = $request->age_filter;
            switch ($ageFilter) {
                case '3-5':
                    $query->whereBetween('age', [3, 5]);
                    break;
                case '6-8':
                    $query->whereBetween('age', [6, 8]);
                    break;
                case '9-12':
                    $query->whereBetween('age', [9, 12]);
                    break;
                case '13+':
                    $query->where('age', '>=', 13);
                    break;
            }
        }

        // Paginate results (15 per page)
        $students = $query->orderBy('created_at', 'desc')->paginate(15);

        // Append query parameters to pagination links
        $students->appends($request->query());

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:25',
            'parent_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'access_code' => 'required|string|max:255',
        ]);

        try {
            Student::create([
                'name' => $request->name,
                'age' => $request->age,
                'parent_name' => $request->parent_name,
                'phone' => $request->phone,
                'address' => $request->address,
                'access_code' => $request->access_code
            ]);

            return redirect()->route('students.index')->with('success', 'Student created successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error creating student: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:25',
            'parent_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        try {
            $student->update([
                'name' => $request->name,
                'age' => $request->age,
                'parent_name' => $request->parent_name,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            return redirect()->route('students.index')->with('success', 'Student updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error updating student: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        try {
            $student->delete();
            return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'Error deleting student: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete method
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id'
        ]);

        try {
            Student::whereIn('id', $request->student_ids)->delete();
            return redirect()->route('students.index')->with('success', 'Students deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('students.index')->with('error', 'Error deleting students: ' . $e->getMessage());
        }
    }
}