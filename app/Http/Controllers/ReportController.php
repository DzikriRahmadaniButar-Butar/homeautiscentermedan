<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function showAccessForm()
    {
        return view('auth.access-code');
    }

    public function checkAccessCode(Request $request)
    {
        $request->validate([
            'access_code' => 'required|string'
        ]);

        $student = Student::where('access_code', $request->access_code)->first();

        if (!$student) {
            return back()->withErrors(['access_code' => 'Kode akses tidak valid.']);
        }

        return redirect()->route('report.show', $student);
    }

    public function show(Student $student)
    {
        $student->load('goals.activities');
        return view('reports.show', compact('student'));
    }
}