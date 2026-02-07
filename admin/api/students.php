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
            // Get single student
            $id = $_GET['id'] ?? null;
            
            if ($id) {
                $stmt = $db->prepare("SELECT * FROM students WHERE id = ?");
                $stmt->execute([$id]);
                $student = $stmt->fetch();
                
                if ($student) {
                    echo json_encode(['success' => true, 'data' => $student]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Student not found']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Student ID is required']);
            }
            break;
            
        case 'POST':
            // Add new student
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['full_name']) || empty($data['admission_number']) || empty($data['class'])) {
                echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
                exit;
            }
            
            $stmt = $db->prepare("INSERT INTO students (full_name, admission_number, class, email, phone, created_at) 
                                  VALUES (?, ?, ?, ?, ?, NOW())");
            
            $stmt->execute([
                $data['full_name'],
                $data['admission_number'],
                $data['class'],
                $data['email'] ?? null,
                $data['phone'] ?? null
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Student added successfully']);
            break;
            
        case 'DELETE':
            // Delete student
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Student ID is required']);
                exit;
            }
            
            $stmt = $db->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Student deleted successfully']);
            break;
            
        case 'PUT':
            // Update student
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id'])) {
                echo json_encode(['success' => false, 'message' => 'Student ID is required']);
                exit;
            }
            
            $stmt = $db->prepare("UPDATE students SET full_name = ?, admission_number = ?, class = ?, email = ?, phone = ? 
                                  WHERE id = ?");
            
            $stmt->execute([
                $data['full_name'],
                $data['admission_number'],
                $data['class'],
                $data['email'] ?? null,
                $data['phone'] ?? null,
                $data['id']
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Student updated successfully']);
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
