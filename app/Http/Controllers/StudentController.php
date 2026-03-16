<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return response()->json(Student::with('course')->paginate(20));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:students,email',
            'course_id'  => 'required|exists:courses,id',
            'year_level' => 'required|integer|between:1,4',
            'gender'     => 'required|in:Male,Female,Other',
            'status'     => 'sometimes|in:Active,Inactive',
        ]);

        $student = Student::create($validated);
        return response()->json($student->load('course'), 201);
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'       => 'sometimes|string|max:255',
            'email'      => 'sometimes|email|unique:students,email,' . $student->id,
            'course_id'  => 'sometimes|exists:courses,id',
            'year_level' => 'sometimes|integer|between:1,4',
            'gender'     => 'sometimes|in:Male,Female,Other',
            'status'     => 'sometimes|in:Active,Inactive',
        ]);

        $student->update($validated);
        return response()->json($student->load('course'));
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Student deleted successfully']);
    }
}
