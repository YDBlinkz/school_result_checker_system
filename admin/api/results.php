<?php
session_start();

// Check authentication
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../../config/database.php';

use Config\Database;

header('Content-Type: application/json');

$db = Database::getInstance()->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            // View result details
            if (isset($_GET['action']) && $_GET['action'] === 'view' && isset($_GET['id'])) {
                $stmt = $db->prepare("SELECT r.*, s.full_name, s.admission_number 
                                      FROM results r 
                                      LEFT JOIN students s ON r.student_id = s.id 
                                      WHERE r.id = ?");
                $stmt->execute([$_GET['id']]);
                $result = $stmt->fetch();
                
                if ($result) {
                    // Get subject scores
                    $stmt = $db->prepare("SELECT * FROM subject_scores WHERE result_id = ?");
                    $stmt->execute([$_GET['id']]);
                    $result['subjects'] = $stmt->fetchAll();
                    
                    echo json_encode(['success' => true, 'data' => $result]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Result not found']);
                }
            }
            break;
            
        case 'POST':
            // Add new result with scores
            if (empty($_POST['student_id']) || empty($_POST['academic_year']) || empty($_POST['term']) || empty($_POST['result_id'])) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Check if result_id already exists
            $stmt = $db->prepare("SELECT id FROM results WHERE result_id = ?");
            $stmt->execute([$_POST['result_id']]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Result ID already exists. Please use a unique ID.']);
                exit;
            }
            
            // Start transaction
            $db->beginTransaction();
            
            try {
                // Insert result
                $stmt = $db->prepare("INSERT INTO results (student_id, term, result_id, academic_year, status, created_at) 
                                      VALUES (?, ?, ?, ?, 'published', NOW())");
                
                $stmt->execute([
                    $_POST['student_id'],
                    $_POST['term'],
                    $_POST['result_id'],
                    $_POST['academic_year']
                ]);
                
                $resultId = $db->lastInsertId();
                
                // Insert subject scores
                if (isset($_POST['subjects']) && is_array($_POST['subjects'])) {
                    $stmt = $db->prepare("INSERT INTO subject_scores 
                                          (result_id, subject_name, subject_code, max_marks, obtained_marks, grade, percentage, remarks, created_at) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                    
                    foreach ($_POST['subjects'] as $subject) {
                        if (!empty($subject['name']) && !empty($subject['code'])) {
                            $maxMarks = $subject['max_marks'] ?? 100;
                            $obtainedMarks = $subject['obtained_marks'] ?? 0;
                            $percentage = $maxMarks > 0 ? round(($obtainedMarks / $maxMarks) * 100, 2) : 0;
                            
                            // Calculate grade based on percentage
                            $grade = 'F';
                            if ($percentage >= 90) $grade = 'A+';
                            elseif ($percentage >= 80) $grade = 'A';
                            elseif ($percentage >= 70) $grade = 'B+';
                            elseif ($percentage >= 60) $grade = 'B';
                            elseif ($percentage >= 50) $grade = 'C+';
                            elseif ($percentage >= 40) $grade = 'C';
                            elseif ($percentage >= 30) $grade = 'D';
                            
                            $stmt->execute([
                                $resultId,
                                $subject['name'],
                                $subject['code'],
                                $maxMarks,
                                $obtainedMarks,
                                $grade,
                                $percentage,
                                $subject['remarks'] ?? 'Good performance'
                            ]);
                        }
                    }
                }
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Result added successfully', 'result_id' => $resultId]);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
            break;
            
        case 'PUT':
            // Update result
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id']) || empty($data['student_id']) || empty($data['academic_year']) || empty($data['term']) || empty($data['result_id'])) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            // Check if result_id already exists for a different record
            $stmt = $db->prepare("SELECT id FROM results WHERE result_id = ? AND id != ?");
            $stmt->execute([$data['result_id'], $data['id']]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Result ID already exists. Please use a unique ID.']);
                exit;
            }
            
            // Start transaction
            $db->beginTransaction();
            
            try {
                // Update result
                $stmt = $db->prepare("UPDATE results SET student_id = ?, term = ?, result_id = ?, academic_year = ? WHERE id = ?");
                
                $stmt->execute([
                    $data['student_id'],
                    $data['term'],
                    $data['result_id'],
                    $data['academic_year'],
                    $data['id']
                ]);
                
                // Delete existing subject scores
                $stmt = $db->prepare("DELETE FROM subject_scores WHERE result_id = ?");
                $stmt->execute([$data['id']]);
                
                // Insert updated subject scores
                if (isset($data['subjects']) && is_array($data['subjects'])) {
                    $stmt = $db->prepare("INSERT INTO subject_scores 
                                          (result_id, subject_name, subject_code, max_marks, obtained_marks, grade, percentage, remarks, created_at) 
                                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                    
                    foreach ($data['subjects'] as $subject) {
                        if (!empty($subject['name']) && !empty($subject['code'])) {
                            $maxMarks = $subject['max_marks'] ?? 100;
                            $obtainedMarks = $subject['obtained_marks'] ?? 0;
                            $percentage = $maxMarks > 0 ? round(($obtainedMarks / $maxMarks) * 100, 2) : 0;
                            
                            // Calculate grade based on percentage
                            $grade = 'F';
                            if ($percentage >= 90) $grade = 'A+';
                            elseif ($percentage >= 80) $grade = 'A';
                            elseif ($percentage >= 70) $grade = 'B+';
                            elseif ($percentage >= 60) $grade = 'B';
                            elseif ($percentage >= 50) $grade = 'C+';
                            elseif ($percentage >= 40) $grade = 'C';
                            elseif ($percentage >= 30) $grade = 'D';
                            
                            $stmt->execute([
                                $data['id'],
                                $subject['name'],
                                $subject['code'],
                                $maxMarks,
                                $obtainedMarks,
                                $grade,
                                $percentage,
                                $subject['remarks'] ?? 'Good performance'
                            ]);
                        }
                    }
                }
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Result updated successfully']);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
            break;
            
        case 'DELETE':
            // Delete result
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Result ID is required']);
                exit;
            }
            
            // Start transaction
            $db->beginTransaction();
            
            try {
                // Delete subject scores first (foreign key constraint)
                $stmt = $db->prepare("DELETE FROM subject_scores WHERE result_id = ?");
                $stmt->execute([$id]);
                
                // Delete result
                $stmt = $db->prepare("DELETE FROM results WHERE id = ?");
                $stmt->execute([$id]);
                
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Result deleted successfully']);
            } catch (Exception $e) {
                $db->rollBack();
                throw $e;
            }
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            break;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
?>
