<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(15);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        return view('admin.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'admission_number' => 'required|unique:students',
            'full_name' => 'required|max:100',
            'section' => 'required|max:10',
            'class' => 'required|max:20',
            'date_of_birth' => 'nullable|date',
            'parent_contact' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|max:20',
            'address' => 'nullable',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student created successfully!');
    }

    public function edit(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'admission_number' => 'required|unique:students,admission_number,' . $student->id,
            'full_name' => 'required|max:100',
            'section' => 'required|max:10',
            'class' => 'required|max:20',
            'date_of_birth' => 'nullable|date',
            'parent_contact' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|max:20',
            'address' => 'nullable',
            'status' => 'required|in:active,inactive,graduated',
        ]);

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
