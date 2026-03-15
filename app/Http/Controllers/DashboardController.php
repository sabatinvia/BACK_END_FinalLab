<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\SchoolDay;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function getStats()
    {
        return response()->json([
            'totalStudents' => Student::count(),
            'totalCourses' => Course::count(),
            'averageAttendance' => SchoolDay::avg('students_present') ?? 0,
            'activeEnrollments' => Student::count(),
        ]);
    }

    public function getEnrollmentTrends()
    {
        $data = Student::select(
                DB::raw("DATE_FORMAT(enrollment_date, '%b') as month"),
                DB::raw('count(id) as enrolled')
            )
            ->groupBy('month')
            ->orderBy(DB::raw("MIN(enrollment_date)"))
            ->get();

        return response()->json($data);
    }

    public function getCourseDistribution()
    {
        $data = Course::withCount('students')
            ->get()
            ->map(fn($c) => [
                'name' => $c->name,
                'value' => $c->students_count,
            ]);

        return response()->json($data);
    }

    public function getAttendancePatterns()
    {
        $data = SchoolDay::orderBy('date', 'asc')
            ->take(20)
            ->get()
            ->map(fn($d) => [
                'day' => $d->date,
                'present' => $d->students_present,
                'absent' => $d->students_absent,
            ]);

        return response()->json($data);
    }
}