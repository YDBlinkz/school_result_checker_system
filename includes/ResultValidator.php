<?php

namespace Includes;

class ResultValidator
{
    private $validationRules = [
        'admission_number' => [
            'required' => true,
            'pattern' => '/^[A-Z]{3}\d{3}$/',
            'min_length' => 6,
            'max_length' => 6,
            'label' => 'Admission Number'
        ],
        'full_name' => [
            'required' => true,
            'pattern' => '/^[a-zA-Z\s\'-]{2,100}$/',
            'min_length' => 2,
            'max_length' => 100,
            'label' => 'Full Name'
        ],
        'section' => [
            'required' => true,
            'pattern' => '/^[A-E]$/',
            'label' => 'Section'
        ],
        'term' => [
            'required' => true,
            'pattern' => '/^[1-3]$/',
            'label' => 'Academic Term'
        ],
        'result_id' => [
            'required' => true,
            'pattern' => '/^RES\d{3}$/',
            'min_length' => 6,
            'max_length' => 6,
            'label' => 'Result ID'
        ]
    ];

    public function validateStudentData(array $data): array
    {
        $errors = [];
        $sanitizedData = [];

        foreach ($this->validationRules as $field => $rules) {
            $value = $data[$field] ?? '';
            $sanitizedValue = $this->sanitizeField($value, $field);
            
            // Check if required field is empty
            if ($rules['required'] && empty($sanitizedValue)) {
                $errors[$field] = "{$rules['label']} is required";
                continue;
            }

            // Skip further validation if field is empty and not required
            if (empty($sanitizedValue) && !$rules['required']) {
                $sanitizedData[$field] = $sanitizedValue;
                continue;
            }

            // Length validation
            if (isset($rules['min_length']) && strlen($sanitizedValue) < $rules['min_length']) {
                $errors[$field] = "{$rules['label']} must be at least {$rules['min_length']} characters";
                continue;
            }

            if (isset($rules['max_length']) && strlen($sanitizedValue) > $rules['max_length']) {
                $errors[$field] = "{$rules['label']} must not exceed {$rules['max_length']} characters";
                continue;
            }

            // Pattern validation
            if (isset($rules['pattern']) && !preg_match($rules['pattern'], $sanitizedValue)) {
                $errors[$field] = $this->getPatternErrorMessage($field, $rules['label']);
                continue;
            }

            // Custom validation
            $customError = $this->customValidation($field, $sanitizedValue);
            if ($customError) {
                $errors[$field] = $customError;
                continue;
            }

            $sanitizedData[$field] = $sanitizedValue;
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
            'data' => $sanitizedData
        ];
    }

    private function sanitizeField(string $value, string $field): string
    {
        $value = trim($value);
        
        switch ($field) {
            case 'admission_number':
            case 'result_id':
                return strtoupper($value);
            
            case 'full_name':
                return ucwords(strtolower($value));
            
            case 'section':
                return strtoupper($value);
            
            default:
                return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }
    }

    private function getPatternErrorMessage(string $field, string $label): string
    {
        $messages = [
            'admission_number' => "{$label} must be in format ABC123 (3 letters followed by 3 numbers)",
            'full_name' => "{$label} can only contain letters, spaces, hyphens, and apostrophes",
            'section' => "{$label} must be A, B, C, D, or E",
            'term' => "{$label} must be 1, 2, or 3",
            'result_id' => "{$label} must be in format RES123 (RES followed by 3 numbers)"
        ];

        return $messages[$field] ?? "{$label} format is invalid";
    }

    private function customValidation(string $field, string $value): ?string
    {
        switch ($field) {
            case 'full_name':
                // Check for consecutive spaces
                if (preg_match('/\s{2,}/', $value)) {
                    return 'Full Name cannot contain consecutive spaces';
                }
                
                // Check for numbers
                if (preg_match('/\d/', $value)) {
                    return 'Full Name cannot contain numbers';
                }
                break;

            case 'admission_number':
                // Additional business logic validation
                if (!$this->isValidAdmissionFormat($value)) {
                    return 'Invalid admission number format';
                }
                break;

            case 'result_id':
                // Additional business logic validation
                if (!$this->isValidResultIdFormat($value)) {
                    return 'Invalid result ID format';
                }
                break;
        }

        return null;
    }

    private function isValidAdmissionFormat(string $admissionNumber): bool
    {
        // Additional business rules for admission number
        $validPrefixes = ['ADM', 'STU', 'REG'];
        $prefix = substr($admissionNumber, 0, 3);
        
        return in_array($prefix, $validPrefixes);
    }

    private function isValidResultIdFormat(string $resultId): bool
    {
        // Additional business rules for result ID
        $prefix = substr($resultId, 0, 3);
        $number = (int)substr($resultId, 3);
        
        return $prefix === 'RES' && $number >= 1 && $number <= 999;
    }

    public function validateGrade(float $percentage): array
    {
        $gradeScale = [
            ['min' => 90, 'max' => 100, 'grade' => 'A+', 'description' => 'Outstanding', 'points' => 4.0],
            ['min' => 80, 'max' => 89, 'grade' => 'A', 'description' => 'Excellent', 'points' => 3.7],
            ['min' => 70, 'max' => 79, 'grade' => 'B+', 'description' => 'Very Good', 'points' => 3.3],
            ['min' => 60, 'max' => 69, 'grade' => 'B', 'description' => 'Good', 'points' => 3.0],
            ['min' => 50, 'max' => 59, 'grade' => 'C+', 'description' => 'Satisfactory', 'points' => 2.7],
            ['min' => 40, 'max' => 49, 'grade' => 'C', 'description' => 'Fair', 'points' => 2.0],
            ['min' => 30, 'max' => 39, 'grade' => 'D', 'description' => 'Pass', 'points' => 1.0],
            ['min' => 0, 'max' => 29, 'grade' => 'F', 'description' => 'Fail', 'points' => 0.0]
        ];

        foreach ($gradeScale as $scale) {
            if ($percentage >= $scale['min'] && $percentage <= $scale['max']) {
                return $scale;
            }
        }

        // Fallback
        return $gradeScale[count($gradeScale) - 1];
    }

    public function calculateStatistics(array $subjects): array
    {
        if (empty($subjects)) {
            return [
                'total_marks' => 0,
                'max_possible' => 0,
                'percentage' => 0,
                'gpa' => 0.0,
                'grade_info' => $this->validateGrade(0),
                'subject_count' => 0,
                'passed_subjects' => 0,
                'failed_subjects' => 0
            ];
        }

        $totalMarks = 0;
        $maxPossible = 0;
        $totalPoints = 0;
        $passedSubjects = 0;
        $failedSubjects = 0;

        foreach ($subjects as $subject) {
            $marks = (float)($subject['score'] ?? $subject['obtained_marks'] ?? 0);
            $maxMarks = (float)($subject['max_marks'] ?? 100);
            
            $totalMarks += $marks;
            $maxPossible += $maxMarks;
            
            $subjectPercentage = $maxMarks > 0 ? ($marks / $maxMarks) * 100 : 0;
            $gradeInfo = $this->validateGrade($subjectPercentage);
            $totalPoints += $gradeInfo['points'];
            
            if ($subjectPercentage >= 40) {
                $passedSubjects++;
            } else {
                $failedSubjects++;
            }
        }

        $percentage = $maxPossible > 0 ? round(($totalMarks / $maxPossible) * 100, 2) : 0;
        $gpa = count($subjects) > 0 ? round($totalPoints / count($subjects), 2) : 0;
        $gradeInfo = $this->validateGrade($percentage);

        return [
            'total_marks' => $totalMarks,
            'max_possible' => $maxPossible,
            'percentage' => $percentage,
            'gpa' => $gpa,
            'grade_info' => $gradeInfo,
            'subject_count' => count($subjects),
            'passed_subjects' => $passedSubjects,
            'failed_subjects' => $failedSubjects
        ];
    }

    public function getValidationRules(): array
    {
        return $this->validationRules;
    }

    public function addCustomRule(string $field, array $rule): void
    {
        $this->validationRules[$field] = array_merge(
            $this->validationRules[$field] ?? [],
            $rule
        );
    }
}