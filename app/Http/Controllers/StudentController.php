<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Show all students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Show form to create student
    public function create()
    {
        return view('students.create');
    }

    // Save new student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index');
    }

    // Show single student
    public function show(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.read', compact('student'));
    }

    // Show edit form
    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }
    public function delete($id)
{
    $student = Student::findOrFail($id);
    return view('students.delete', compact('student'));
}

    // Update student
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'course' => 'required'
        ]);

        $student->update($request->all());

        return redirect()->route('students.index');
    }

    // Delete student
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index');
    }
}