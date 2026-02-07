<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

use Config\Database;

$db = Database::getInstance()->getConnection();

// Get all subjects
$subjects = [];
try {
    $stmt = $db->query("SELECT * FROM subjects ORDER BY subject_name ASC");
    $subjects = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error fetching subjects: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects Management - Country Model School Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-book"></i> Subjects Management</h1>
            </div>
            
            <div class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h2>Subjects</h2>
                        <p class="text-muted">Total: <?php echo count($subjects); ?> subjects</p>
                    </div>
                    <button class="btn btn-success" onclick="openAddSubjectModal()">
                        <i class="fas fa-plus"></i> Add Subject
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Subject Name</th>
                                <th>Subject Code</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($subjects)): ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    No subjects found. Click "Add Subject" to create one.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject['subject_name']); ?></td>
                                <td><strong><?php echo htmlspecialchars($subject['subject_code']); ?></strong></td>
                                <td><?php echo htmlspecialchars($subject['description'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $subject['is_active'] ? 'online' : 'draft'; ?>">
                                        <?php echo $subject['is_active'] ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-icon btn-edit" onclick="editSubject(<?php echo $subject['id']; ?>)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" onclick="deleteSubject(<?php echo $subject['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Subject Modal -->
    <div id="addSubjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-book-medical"></i> Add New Subject</h3>
                <button class="modal-close" onclick="closeAddSubjectModal()">&times;</button>
            </div>
            <form id="addSubjectForm" onsubmit="submitSubject(event)">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="subject_name">Subject Name *</label>
                        <input type="text" id="subject_name" name="subject_name" placeholder="e.g., Mathematics" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject_code">Subject Code *</label>
                        <input type="text" id="subject_code" name="subject_code" placeholder="e.g., MATH101" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" placeholder="Brief description of the subject"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="is_active" name="is_active" checked>
                            Active
                        </label>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAddSubjectModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Edit Subject Modal -->
    <div id="editSubjectModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-book-open"></i> Edit Subject</h3>
                <button class="modal-close" onclick="closeEditSubjectModal()">&times;</button>
            </div>
            <form id="editSubjectForm" onsubmit="updateSubject(event)">
                <input type="hidden" id="edit_subject_id" name="id">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="edit_subject_name">Subject Name *</label>
                        <input type="text" id="edit_subject_name" name="subject_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_subject_code">Subject Code *</label>
                        <input type="text" id="edit_subject_code" name="subject_code" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit_description">Description</label>
                        <textarea id="edit_description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="edit_is_active" name="is_active">
                            Active
                        </label>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeEditSubjectModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Subject
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/admin.js?v=<?php echo time(); ?>"></script>
    <script src="assets/js/subjects.js?v=<?php echo time(); ?>"></script>
</body>
</html>
