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
            // Get single subject or all subjects
            if (isset($_GET['id'])) {
                $stmt = $db->prepare("SELECT * FROM subjects WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $subject = $stmt->fetch();
                
                if ($subject) {
                    echo json_encode(['success' => true, 'data' => $subject]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Subject not found']);
                }
            } else {
                // Get all active subjects
                $stmt = $db->query("SELECT * FROM subjects WHERE is_active = 1 ORDER BY subject_name ASC");
                $subjects = $stmt->fetchAll();
                echo json_encode(['success' => true, 'data' => $subjects]);
            }
            break;
            
        case 'POST':
            // Add new subject
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['subject_name']) || empty($data['subject_code'])) {
                echo json_encode(['success' => false, 'message' => 'Subject name and code are required']);
                exit;
            }
            
            // Check if subject code already exists
            $stmt = $db->prepare("SELECT id FROM subjects WHERE subject_code = ?");
            $stmt->execute([$data['subject_code']]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Subject code already exists']);
                exit;
            }
            
            $stmt = $db->prepare("INSERT INTO subjects (subject_name, subject_code, description, is_active, created_at) 
                                  VALUES (?, ?, ?, ?, NOW())");
            
            $stmt->execute([
                $data['subject_name'],
                $data['subject_code'],
                $data['description'] ?? null,
                $data['is_active'] ?? 1
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Subject added successfully']);
            break;
            
        case 'PUT':
            // Update subject
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['id'])) {
                echo json_encode(['success' => false, 'message' => 'Subject ID is required']);
                exit;
            }
            
            // Check if subject code already exists for a different record
            $stmt = $db->prepare("SELECT id FROM subjects WHERE subject_code = ? AND id != ?");
            $stmt->execute([$data['subject_code'], $data['id']]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Subject code already exists']);
                exit;
            }
            
            $stmt = $db->prepare("UPDATE subjects SET subject_name = ?, subject_code = ?, description = ?, is_active = ? 
                                  WHERE id = ?");
            
            $stmt->execute([
                $data['subject_name'],
                $data['subject_code'],
                $data['description'] ?? null,
                $data['is_active'] ?? 1,
                $data['id']
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Subject updated successfully']);
            break;
            
        case 'DELETE':
            // Delete subject
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Subject ID is required']);
                exit;
            }
            
            $stmt = $db->prepare("DELETE FROM subjects WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Subject deleted successfully']);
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
