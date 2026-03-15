<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    /**
     * GET /api/courses
     * Returns all courses
     */
    public function index()
    {
        $courses = Course::withCount('students')
            ->orderBy('name')
            ->get();

        return response()->json($courses);
    }

    /**
     * GET /api/courses/{id}
     * Returns a single course with its students
     */
    public function show($id)
    {
        $course = Course::withCount('students')->findOrFail($id);
        return response()->json($course);
    }
}