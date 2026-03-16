<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json(Course::withCount('students')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:20|unique:courses,code',
            'name'        => 'required|string|max:255',
            'department'  => 'required|string|max:255',
            'description' => 'nullable|string',
            'credits'     => 'sometimes|integer|min:1|max:6',
        ]);

        $course = Course::create($validated);
        return response()->json($course, 201);
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code'        => 'sometimes|string|max:20|unique:courses,code,' . $course->id,
            'name'        => 'sometimes|string|max:255',
            'department'  => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'credits'     => 'sometimes|integer|min:1|max:6',
        ]);

        $course->update($validated);
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully']);
    }
}
