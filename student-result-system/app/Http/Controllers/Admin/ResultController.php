<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\AcademicSession;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResultController extends Controller
{
    public function index()
    {
        $results = Result::with('student')->latest()->paginate(15);
        return view('admin.results.index', compact('results'));
    }

    public function create()
    {
        $students = Student::where('status', 'active')->get();
        $subjects = Subject::where('is_active', true)->get();
        $sessions = AcademicSession::all();
        $terms = Term::where('is_active', true)->get();
        
        return view('admin.results.create', compact('students', 'subjects', 'sessions', 'terms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'term' => 'required|integer',
            'academic_year' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'subjects' => 'required|array',
            'subjects.*.subject_name' => 'required|string',
            'subjects.*.subject_code' => 'nullable|string',
            'subjects.*.obtained_marks' => 'required|integer|min:0',
            'subjects.*.max_marks' => 'required|integer|min:1',
        ]);

        $result = Result::create([
            'student_id' => $validated['student_id'],
            'term' => $validated['term'],
            'academic_year' => $validated['academic_year'],
            'result_id' => 'RES-' . strtoupper(Str::random(8)),
            'status' => $validated['status'],
            'created_by' => auth()->id(),
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        foreach ($validated['subjects'] as $subject) {
            $percentage = ($subject['obtained_marks'] / $subject['max_marks']) * 100;
            $grade = $this->calculateGrade($percentage);
            $points = $this->calculatePoints($percentage);

            $result->subjectScores()->create([
                'subject_name' => $subject['subject_name'],
                'subject_code' => $subject['subject_code'] ?? null,
                'obtained_marks' => $subject['obtained_marks'],
                'max_marks' => $subject['max_marks'],
                'percentage' => $percentage,
                'grade' => $grade,
                'points' => $points,
            ]);
        }

        return redirect()->route('admin.results.index')
            ->with('success', 'Result created successfully! Result ID: ' . $result->result_id);
    }

    public function edit(Result $result)
    {
        $result->load('subjectScores');
        $students = Student::where('status', 'active')->get();
        $subjects = Subject::where('is_active', true)->get();
        $sessions = AcademicSession::all();
        $terms = Term::where('is_active', true)->get();
        
        return view('admin.results.edit', compact('result', 'students', 'subjects', 'sessions', 'terms'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'term' => 'required|integer',
            'academic_year' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'subjects' => 'required|array',
            'subjects.*.subject_name' => 'required|string',
            'subjects.*.subject_code' => 'nullable|string',
            'subjects.*.obtained_marks' => 'required|integer|min:0',
            'subjects.*.max_marks' => 'required|integer|min:1',
        ]);

        $result->update([
            'student_id' => $validated['student_id'],
            'term' => $validated['term'],
            'academic_year' => $validated['academic_year'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' && !$result->published_at ? now() : $result->published_at,
        ]);

        $result->subjectScores()->delete();

        foreach ($validated['subjects'] as $subject) {
            $percentage = ($subject['obtained_marks'] / $subject['max_marks']) * 100;
            $grade = $this->calculateGrade($percentage);
            $points = $this->calculatePoints($percentage);

            $result->subjectScores()->create([
                'subject_name' => $subject['subject_name'],
                'subject_code' => $subject['subject_code'] ?? null,
                'obtained_marks' => $subject['obtained_marks'],
                'max_marks' => $subject['max_marks'],
                'percentage' => $percentage,
                'grade' => $grade,
                'points' => $points,
            ]);
        }

        return redirect()->route('admin.results.index')
            ->with('success', 'Result updated successfully!');
    }

    public function destroy(Result $result)
    {
        $result->delete();
        return redirect()->route('admin.results.index')
            ->with('success', 'Result deleted successfully!');
    }

    private function calculateGrade($percentage)
    {
        if ($percentage >= 90) return 'A+';
        if ($percentage >= 80) return 'A';
        if ($percentage >= 70) return 'B+';
        if ($percentage >= 60) return 'B';
        if ($percentage >= 50) return 'C+';
        if ($percentage >= 40) return 'C';
        if ($percentage >= 30) return 'D';
        return 'F';
    }

    private function calculatePoints($percentage)
    {
        if ($percentage >= 90) return 4.0;
        if ($percentage >= 80) return 3.7;
        if ($percentage >= 70) return 3.3;
        if ($percentage >= 60) return 3.0;
        if ($percentage >= 50) return 2.7;
        if ($percentage >= 40) return 2.3;
        if ($percentage >= 30) return 2.0;
        return 0.0;
    }
}
