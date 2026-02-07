<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

use Config\Database;

$db = Database::getInstance()->getConnection();
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'] ?? '';

try {
    if ($method === 'POST' && $path === '/check') {
        // Check student result
        $full_name = $_POST['full_name'] ?? '';
        $admission_number = $_POST['admission_number'] ?? '';
        $session = $_POST['session'] ?? '';
        $term = $_POST['term'] ?? '';
        $result_code = $_POST['result_code'] ?? '';
        
        if (empty($full_name) || empty($admission_number) || empty($session) || empty($term) || empty($result_code)) {
            echo json_encode(['success' => false, 'message' => 'All fields are required']);
            exit;
        }
        
        // First, find the student
        $stmt = $db->prepare("SELECT id FROM students WHERE full_name = ? AND admission_number = ?");
        $stmt->execute([$full_name, $admission_number]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$student) {
            echo json_encode(['success' => false, 'message' => 'Student not found. Please check your name and admission number.']);
            exit;
        }
        
        // Get term number from term name
        $stmt = $db->prepare("SELECT term_number FROM terms WHERE term_name = ?");
        $stmt->execute([$term]);
        $termData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$termData) {
            echo json_encode(['success' => false, 'message' => 'Invalid term selected.']);
            exit;
        }
        
        // Find the result
        $stmt = $db->prepare("SELECT * FROM results WHERE student_id = ? AND term = ? AND academic_year = ? AND result_id = ? AND status = 'published'");
        $stmt->execute([$student['id'], $termData['term_number'], $session, $result_code]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$result) {
            echo json_encode(['success' => false, 'message' => 'Result not found or not yet published. Please check your result code and try again.']);
            exit;
        }
        
        // Get student details
        $stmt = $db->prepare("SELECT * FROM students WHERE id = ?");
        $stmt->execute([$student['id']]);
        $studentDetails = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Get subject scores
        $stmt = $db->prepare("SELECT * FROM subject_scores WHERE result_id = ? ORDER BY subject_name");
        $stmt->execute([$result['id']]);
        $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Calculate totals
        $totalMarks = 0;
        $totalObtained = 0;
        $totalPercentage = 0;
        $subjectCount = count($subjects);
        
        foreach ($subjects as $subject) {
            $totalMarks += $subject['max_marks'];
            $totalObtained += $subject['obtained_marks'];
            $totalPercentage += $subject['percentage'] ?? 0;
        }
        
        $percentage = $totalMarks > 0 ? round(($totalObtained / $totalMarks) * 100, 2) : 0;
        
        // Calculate GPA from individual subject percentages
        $totalGradePoints = 0;
        foreach ($subjects as $subject) {
            $subjectPercentage = $subject['percentage'] ?? 0;
            $gradePoints = 0;
            
            if ($subjectPercentage >= 90) $gradePoints = 4.0;
            elseif ($subjectPercentage >= 80) $gradePoints = 3.7;
            elseif ($subjectPercentage >= 70) $gradePoints = 3.3;
            elseif ($subjectPercentage >= 60) $gradePoints = 3.0;
            elseif ($subjectPercentage >= 50) $gradePoints = 2.7;
            elseif ($subjectPercentage >= 40) $gradePoints = 2.3;
            elseif ($subjectPercentage >= 30) $gradePoints = 2.0;
            else $gradePoints = 0.0;
            
            $totalGradePoints += $gradePoints;
        }
        
        $gpa = $subjectCount > 0 ? round($totalGradePoints / $subjectCount, 2) : 0;
        
        // Determine grade
        $overallGrade = 'F';
        if ($percentage >= 90) $overallGrade = 'A+';
        elseif ($percentage >= 80) $overallGrade = 'A';
        elseif ($percentage >= 70) $overallGrade = 'B+';
        elseif ($percentage >= 60) $overallGrade = 'B';
        elseif ($percentage >= 50) $overallGrade = 'C+';
        elseif ($percentage >= 40) $overallGrade = 'C';
        elseif ($percentage >= 30) $overallGrade = 'D';
        
        echo json_encode([
            'success' => true,
            'data' => [
                'student' => $studentDetails,
                'result' => $result,
                'subjects' => $subjects,
                'summary' => [
                    'total_marks' => $totalMarks,
                    'total_obtained' => $totalObtained,
                    'percentage' => $percentage,
                    'gpa' => $gpa,
                    'grade' => $overallGrade,
                    'subject_count' => $subjectCount
                ],
                'session' => $session,
                'term' => $term
            ]
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid request']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>