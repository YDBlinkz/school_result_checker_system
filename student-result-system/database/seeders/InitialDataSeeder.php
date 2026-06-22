<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AcademicSession;
use App\Models\Term;
use App\Models\Subject;
use Illuminate\Support\Facades\Hash;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('password'),
        ]);

        // Create academic sessions
        AcademicSession::create([
            'session_year' => '2023/2024',
            'start_date' => '2023-09-01',
            'end_date' => '2024-06-30',
            'is_active' => false,
        ]);

        AcademicSession::create([
            'session_year' => '2024/2025',
            'start_date' => '2024-09-01',
            'end_date' => '2025-06-30',
            'is_active' => true,
        ]);

        AcademicSession::create([
            'session_year' => '2025/2026',
            'start_date' => '2025-09-01',
            'end_date' => '2026-06-30',
            'is_active' => false,
        ]);

        // Create terms
        Term::create([
            'term_number' => 1,
            'term_name' => 'First Term',
            'is_active' => true,
        ]);

        Term::create([
            'term_number' => 2,
            'term_name' => 'Second Term',
            'is_active' => true,
        ]);

        Term::create([
            'term_number' => 3,
            'term_name' => 'Third Term',
            'is_active' => true,
        ]);

        // Create subjects
        $subjects = [
            ['name' => 'Mathematics', 'code' => 'MATH101', 'description' => 'Basic and Advanced Mathematics'],
            ['name' => 'English Language', 'code' => 'ENG101', 'description' => 'English Grammar and Literature'],
            ['name' => 'Physics', 'code' => 'PHY101', 'description' => 'General Physics'],
            ['name' => 'Chemistry', 'code' => 'CHEM101', 'description' => 'General Chemistry'],
            ['name' => 'Biology', 'code' => 'BIO101', 'description' => 'General Biology'],
            ['name' => 'Computer Science', 'code' => 'CS101', 'description' => 'Introduction to Computing'],
            ['name' => 'History', 'code' => 'HIST101', 'description' => 'World History'],
            ['name' => 'Geography', 'code' => 'GEO101', 'description' => 'Physical and Human Geography'],
            ['name' => 'Economics', 'code' => 'ECON101', 'description' => 'Basic Economics'],
            ['name' => 'Civic Education', 'code' => 'CIV101', 'description' => 'Citizenship and Civic Responsibilities'],
        ];

        foreach ($subjects as $subject) {
            Subject::create([
                'subject_name' => $subject['name'],
                'subject_code' => $subject['code'],
                'description' => $subject['description'],
                'is_active' => true,
            ]);
        }
    }
}
