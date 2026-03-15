<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    /**
     * GET /api/students
     * Returns paginated list of students
     */
    public function index(Request $request)
    {
        $students = Student::with('course')
            ->when($request->search, function ($query, $search) {
                $query->where('first_name', 'like', "%{$search}%")
                      ->orWhere('last_name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%");
            })
            ->when($request->course_id, function ($query, $courseId) {
                $query->where('course_id', $courseId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('last_name')
            ->paginate(15);

        return response()->json($students);
    }

    /**
     * GET /api/students/{id}
     * Returns a single student
     */
    public function show($id)
    {
        $student = Student::with('course')->findOrFail($id);
        return response()->json($student);
    }
}