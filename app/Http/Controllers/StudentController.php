<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    // ENDPOINT 1: GET /api/students — List all students
   public function index()
{
    $students = Student::all();

    return response()->json([
        'success' => true,
        'message' => 'List of all students',
        'data'    => $students,
    ], 200);
}

    // ENDPOINT 2: GET /api/students/{id} — Get student by ID
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
                'data'    => null,
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Student found',
            'data'    => $student,
        ], 200);
    }

    // ENDPOINT 3: POST /api/students — Create a student
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'  => 'required|string|max:255',
                'nim'   => 'required|string|unique:students,nim',
                'email' => 'required|email|unique:students,email',
                'major' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        }

        $student = Student::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student created successfully',
            'data'    => $student,
        ], 201);
    }

    // ENDPOINT 4: PUT /api/students/{id} — Edit a student
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
                'data'    => null,
            ], 404);
        }

        try {
            $validated = $request->validate([
                'name'  => 'sometimes|string|max:255',
                'nim'   => 'sometimes|string|unique:students,nim,' . $id,
                'email' => 'sometimes|email|unique:students,email,' . $id,
                'major' => 'sometimes|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $e->errors(),
            ], 422);
        }

        $student->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Student updated successfully',
            'data'    => $student,
        ], 200);
    }

    // ENDPOINT 5: DELETE /api/students/{id} — Delete a student
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found',
                'data'    => null,
            ], 404);
        }

        $student->delete();

        return response()->json([
            'success' => true,
            'message' => 'Student deleted successfully',
            'data'    => null,
        ], 200);
    }
}