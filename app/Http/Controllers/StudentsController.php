<?php

namespace App\Http\Controllers;

use App\Models\Students;
use Illuminate\Http\Request;

class StudentsController extends Controller
{
    // READ: Display all students
    public function index()
    {
        $students = Students::all();

        return view('students.index', compact('students'));
    }

    // CREATE: Display the registration form
    public function create()
    {
        return view('students.create');
    }

    // CREATE: Save a new student
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'age'   => 'required|integer|min:18|max:35',
            'major' => 'required|string|max:255'
        ]);

        Students::create($data);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully.');
    }

    // READ: Display a single student
    public function show(Students $student)
    {
        return view('students.show', compact('student'));
    }

    // UPDATE: Display the editing form
    public function edit(Students $student)
    {
        return view('students.edit', compact('student'));
    }

    // UPDATE: Save the updated student
    public function update(Request $request, Students $student)
    {
        $data = $request->validate([
            'name'  => 'required|string|regex:/^[a-zA-Z\s]+$/|min:5|max:20',
            'email' => 'required|email',
            'age'   => 'required|integer|min:18|max:35',
            'major' => 'required|string|max:255'
        ]);

        $student->update($data);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    // DELETE: Remove a student
    public function destroy(Students $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}
