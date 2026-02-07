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
            // Fetch single session or all sessions
            if (isset($_GET['id'])) {
                $stmt = $db->prepare("SELECT * FROM academic_sessions WHERE id = ?");
                $stmt->execute([$_GET['id']]);
                $session = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($session) {
                    echo json_encode(['success' => true, 'data' => $session]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Session not found']);
                }
            } else {
                // Fetch all sessions
                $stmt = $db->query("SELECT * FROM academic_sessions ORDER BY created_at DESC");
                $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode(['success' => true, 'data' => $sessions]);
            }
            break;
            
        case 'POST':
            // Add new session
            $data = json_decode(file_get_contents('php://input'), true);
            
            if (empty($data['session_year'])) {
                echo json_encode(['success' => false, 'message' => 'Session year is required']);
                exit;
            }
            
            // Check if session already exists
            $stmt = $db->prepare("SELECT COUNT(*) FROM academic_sessions WHERE session_year = ?");
            $stmt->execute([$data['session_year']]);
            
            if ($stmt->fetchColumn() > 0) {
                echo json_encode(['success' => false, 'message' => 'Session year already exists']);
                exit;
            }
            
            // If this is set as active, deactivate all other sessions
            if (isset($data['is_active']) && $data['is_active']) {
                $db->exec("UPDATE academic_sessions SET is_active = FALSE");
            }
            
            $stmt = $db->prepare("INSERT INTO academic_sessions (session_year, start_date, end_date, is_active, created_at) 
                                  VALUES (?, ?, ?, ?, NOW())");
            
            $stmt->execute([
                $data['session_year'],
                $data['start_date'] ?? null,
                $data['end_date'] ?? null,
                $data['is_active'] ?? false
            ]);
            
            echo json_encode(['success' => true, 'message' => 'Session added successfully']);
            break;
            
        case 'PUT':
            // Update session
            $data = json_decode(file_get_contents('php://input'), true);
            $id = $_GET['id'] ?? $data['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Session ID is required']);
                exit;
            }
            
            // If this is set as active, deactivate all other sessions
            if (isset($data['is_active']) && $data['is_active']) {
                $db->exec("UPDATE academic_sessions SET is_active = FALSE");
            }
            
            // Check if this is a full update or just activation
            if (isset($data['session_year'])) {
                // Full update
                $stmt = $db->prepare("UPDATE academic_sessions SET session_year = ?, start_date = ?, end_date = ?, is_active = ? WHERE id = ?");
                $stmt->execute([
                    $data['session_year'],
                    $data['start_date'] ?? null,
                    $data['end_date'] ?? null,
                    $data['is_active'] ?? false,
                    $id
                ]);
            } else {
                // Just activation
                $stmt = $db->prepare("UPDATE academic_sessions SET is_active = ? WHERE id = ?");
                $stmt->execute([
                    $data['is_active'] ?? false,
                    $id
                ]);
            }
            
            echo json_encode(['success' => true, 'message' => 'Session updated successfully']);
            break;
            
        case 'DELETE':
            // Delete session
            $id = $_GET['id'] ?? null;
            
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'Session ID is required']);
                exit;
            }
            
            $stmt = $db->prepare("DELETE FROM academic_sessions WHERE id = ?");
            $stmt->execute([$id]);
            
            echo json_encode(['success' => true, 'message' => 'Session deleted successfully']);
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
