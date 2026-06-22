<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Term;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $sessions = AcademicSession::orderBy('session_year', 'desc')->get();
        $terms = Term::orderBy('term_number')->get();
        
        return view('admin.settings.index', compact('sessions', 'terms'));
    }

    // Academic Sessions Methods
    public function storeSession(Request $request)
    {
        $validated = $request->validate([
            'session_year' => 'required|unique:academic_sessions|max:20',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // If setting as active, deactivate others
        if ($validated['is_active'] ?? false) {
            AcademicSession::where('is_active', true)->update(['is_active' => false]);
        }

        AcademicSession::create($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Academic session created successfully!');
    }

    public function updateSession(Request $request, AcademicSession $session)
    {
        $validated = $request->validate([
            'session_year' => 'required|unique:academic_sessions,session_year,' . $session->id . '|max:20',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'boolean',
        ]);

        // If setting as active, deactivate others
        if ($validated['is_active'] ?? false) {
            AcademicSession::where('id', '!=', $session->id)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        $session->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Academic session updated successfully!');
    }

    public function destroySession(AcademicSession $session)
    {
        $session->delete();
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Academic session deleted successfully!');
    }

    // Terms Methods
    public function storeTerm(Request $request)
    {
        $validated = $request->validate([
            'term_number' => 'required|integer|min:1',
            'term_name' => 'required|max:50',
            'is_active' => 'boolean',
        ]);

        Term::create($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Term created successfully!');
    }

    public function updateTerm(Request $request, Term $term)
    {
        $validated = $request->validate([
            'term_number' => 'required|integer|min:1',
            'term_name' => 'required|max:50',
            'is_active' => 'boolean',
        ]);

        $term->update($validated);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Term updated successfully!');
    }

    public function destroyTerm(Term $term)
    {
        $term->delete();
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'Term deleted successfully!');
    }
}
