<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Course;
use App\Models\SchoolDay;

class DashboardController extends Controller
{
    public function stats()
    {
        return response()->json([
            'total_students'    => Student::count(),
            'total_courses'     => Course::count(),
            'total_school_days' => SchoolDay::where('type', 'school_day')->count(),
            'total_holidays'    => SchoolDay::where('type', 'holiday')->count(),
        ]);
    }

    public function monthlyEnrollment()
    {
        $monthNames = [
            'Jan','Feb','Mar','Apr','May','Jun',
            'Jul','Aug','Sep','Oct','Nov','Dec'
        ];

        $data = Student::selectRaw('MONTH(enrollment_date) as month, YEAR(enrollment_date) as year, COUNT(*) as count')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(fn($item) => [
                'month' => $monthNames[$item->month - 1] . ' ' . $item->year,
                'count' => $item->count,
            ]);

        return response()->json($data);
    }

    public function courseDistribution()
    {
        $data = Student::selectRaw('course_code, COUNT(*) as count')
            ->groupBy('course_code')
            ->orderByDesc('count')
            ->limit(10)
            ->get()
            ->map(fn($item) => [
                'name'  => $item->course_code,
                'value' => $item->count,
            ]);

        return response()->json($data);
    }

    public function attendancePatterns()
    {
        $data = SchoolDay::where('type', '!=', 'holiday')
            ->orderBy('date')
            ->get()
            ->map(fn($item) => [
                'date'       => $item->date->format('M d'),
                'attendance' => $item->attendance_count,
                'type'       => $item->type,
            ]);

        return response()->json($data);
    }
}