<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\SettingsController;
use Illuminate\Support\Facades\Route;

// Student Portal Routes
Route::get('/', [StudentPortalController::class, 'index'])->name('home');
Route::post('/check-result', [StudentPortalController::class, 'checkResult'])->name('check.result');
Route::get('/result/{id}', [StudentPortalController::class, 'showResult'])->name('result.show');

// Redirect authenticated users from /dashboard to admin dashboard
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth'])->name('dashboard');

// Admin Routes - Require Authentication
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Students Management
    Route::resource('students', StudentController::class);
    
    // Subjects Management
    Route::resource('subjects', SubjectController::class);
    
    // Results Management
    Route::resource('results', ResultController::class);
    
    // Settings Management
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
    
    // Academic Sessions
    Route::post('/settings/sessions', [SettingsController::class, 'storeSession'])->name('settings.sessions.store');
    Route::put('/settings/sessions/{session}', [SettingsController::class, 'updateSession'])->name('settings.sessions.update');
    Route::delete('/settings/sessions/{session}', [SettingsController::class, 'destroySession'])->name('settings.sessions.destroy');
    
    // Terms
    Route::post('/settings/terms', [SettingsController::class, 'storeTerm'])->name('settings.terms.store');
    Route::put('/settings/terms/{term}', [SettingsController::class, 'updateTerm'])->name('settings.terms.update');
    Route::delete('/settings/terms/{term}', [SettingsController::class, 'destroyTerm'])->name('settings.terms.destroy');
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
