<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Result;
use App\Models\Term;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class StudentPortalController extends Controller
{
    public function index()
    {
        $sessions = AcademicSession::orderBy('session_year', 'desc')->get();
        $terms = Term::where('is_active', true)->get();
        
        return view('student.portal', compact('sessions', 'terms'));
    }

    public function checkResult(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string',
            'admission_number' => 'required|string',
            'session' => 'required|string',
            'term' => 'required|string',
            'result_code' => 'required|string',
        ]);

        // Find student
        $student = Student::where('full_name', $validated['full_name'])
            ->where('admission_number', $validated['admission_number'])
            ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found. Please check your name and admission number.'
            ], 404);
        }

        // Get term number
        $term = Term::where('term_name', $validated['term'])->first();
        
        if (!$term) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid term selected.'
            ], 404);
        }

        // Find result
        $result = Result::where('student_id', $student->id)
            ->where('term', $term->term_number)
            ->where('academic_year', $validated['session'])
            ->where('result_id', $validated['result_code'])
            ->where('status', 'published')
            ->with('subjectScores')
            ->first();

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Result not found or not yet published. Please check your result code.'
            ], 404);
        }

        // Calculate totals
        $subjects = $result->subjectScores;
        $totalMarks = $subjects->sum('max_marks');
        $totalObtained = $subjects->sum('obtained_marks');
        $percentage = $totalMarks > 0 ? round(($totalObtained / $totalMarks) * 100, 2) : 0;
        $gpa = $subjects->avg('points');
        
        $overallGrade = $this->calculateGrade($percentage);

        return response()->json([
            'success' => true,
            'data' => [
                'student' => $student,
                'result' => $result,
                'subjects' => $subjects,
                'summary' => [
                    'total_marks' => $totalMarks,
                    'total_obtained' => $totalObtained,
                    'percentage' => $percentage,
                    'gpa' => round($gpa, 2),
                    'grade' => $overallGrade,
                    'subject_count' => $subjects->count(),
                ],
                'session' => $validated['session'],
                'term' => $validated['term'],
            ]
        ]);
    }

    public function showResult($id)
    {
        $result = Result::where('result_id', $id)
            ->where('status', 'published')
            ->with(['student', 'subjectScores'])
            ->firstOrFail();

        $subjects = $result->subjectScores;
        $totalMarks = $subjects->sum('max_marks');
        $totalObtained = $subjects->sum('obtained_marks');
        $percentage = $totalMarks > 0 ? round(($totalObtained / $totalMarks) * 100, 2) : 0;
        $gpa = $subjects->avg('points');
        $overallGrade = $this->calculateGrade($percentage);

        $summary = [
            'total_marks' => $totalMarks,
            'total_obtained' => $totalObtained,
            'percentage' => $percentage,
            'gpa' => round($gpa, 2),
            'grade' => $overallGrade,
            'subject_count' => $subjects->count(),
        ];

        return view('student.result-display', compact('result', 'summary'));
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
}
