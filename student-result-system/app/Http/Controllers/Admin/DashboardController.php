<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Result;
use App\Models\Subject;
use App\Models\AcademicSession;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'total_results' => Result::count(),
            'published_results' => Result::where('status', 'published')->count(),
            'total_subjects' => Subject::count(),
            'active_subjects' => Subject::where('is_active', true)->count(),
            'active_sessions' => AcademicSession::where('is_active', true)->count(),
        ];

        $recent_results = Result::with('student')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_results'));
    }
}
