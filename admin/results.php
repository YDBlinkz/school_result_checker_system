<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

use Config\Database;

$db = Database::getInstance()->getConnection();

// Get students, sessions, and terms for dropdowns
$students = [];
$sessions = [];
$terms = [];

try {
    $stmt = $db->query("SELECT id, full_name, admission_number FROM students ORDER BY full_name");
    $students = $stmt->fetchAll();
    
    // Get academic sessions from database
    $stmt = $db->query("SELECT id, session_year FROM academic_sessions ORDER BY session_year DESC");
    $sessions = $stmt->fetchAll();
    
    // Get terms from database
    $stmt = $db->query("SELECT id, term_number, term_name FROM terms WHERE is_active = 1 ORDER BY term_number");
    $terms = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error - fallback to hardcoded values
    $sessions = [
        ['session_year' => '2023-2024'],
        ['session_year' => '2024-2025'],
        ['session_year' => '2025-2026']
    ];
    $terms = [
        ['id' => 1, 'term_number' => 1, 'term_name' => 'First Term'],
        ['id' => 2, 'term_number' => 2, 'term_name' => 'Second Term'],
        ['id' => 3, 'term_number' => 3, 'term_name' => 'Third Term']
    ];
}

// Get saved results
$results = [];
try {
    $stmt = $db->query("SELECT r.*, s.full_name, s.admission_number 
                        FROM results r 
                        LEFT JOIN students s ON r.student_id = s.id 
                        ORDER BY r.created_at DESC");
    $results = $stmt->fetchAll();
} catch (Exception $e) {
    // Handle error
}

// Get subjects from database
$commonSubjects = [];
try {
    $stmt = $db->query("SELECT subject_name as name, subject_code as code FROM subjects WHERE is_active = 1 ORDER BY subject_name ASC");
    $commonSubjects = $stmt->fetchAll();
} catch (Exception $e) {
    // Fallback to hardcoded subjects if database query fails
    $commonSubjects = [
        ['name' => 'Mathematics', 'code' => 'MATH101'],
        ['name' => 'English Literature', 'code' => 'ENG101'],
        ['name' => 'Physics', 'code' => 'PHY101'],
        ['name' => 'Chemistry', 'code' => 'CHE101'],
        ['name' => 'Biology', 'code' => 'BIO101'],
        ['name' => 'Computer Science', 'code' => 'CS101']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results Management - Country Model School Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="assets/css/form-fixes.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <?php include 'includes/header.php'; ?>
        
        <div class="content-wrapper">
            <div class="page-header">
                <h1><i class="fas fa-file-alt"></i> Results Management</h1>
            </div>
            
            <!-- Add Result Section -->
            <div class="content-card">
                <div class="card-header-flex">
                    <h2>Add Student Result</h2>
                    <div class="status-badge status-online">
                        <i class="fas fa-circle"></i> Online
                    </div>
                </div>
                
                <form id="addResultForm" onsubmit="addResult(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="student_id">Select Student *</label>
                            <select id="student_id" name="student_id" required>
                                <option value="">Select Student *</option>
                                <?php foreach ($students as $student): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo htmlspecialchars($student['full_name'] . ' - ' . $student['admission_number']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="academic_year">Academic Year *</label>
                            <select id="academic_year" name="academic_year" required>
                                <option value="">Select Academic Year *</option>
                                <?php foreach ($sessions as $session): ?>
                                <option value="<?php echo htmlspecialchars($session['session_year']); ?>">
                                    <?php echo htmlspecialchars($session['session_year']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="term">Select Term *</label>
                            <select id="term" name="term" required>
                                <option value="">Select Term *</option>
                                <?php foreach ($terms as $term): ?>
                                <option value="<?php echo $term['term_number']; ?>">
                                    <?php echo htmlspecialchars($term['term_name']); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="result_id">Result ID *</label>
                            <input type="text" id="result_id" name="result_id" placeholder="e.g., RES001" required>
                        </div>
                    </div>
                    
                    <div class="subjects-section" id="subjectsSection">
                        <h3>Subject Scores</h3>
                        <div id="subjectsList">
                            <!-- Subject rows will be added here -->
                        </div>
                        <button type="button" class="btn btn-secondary" onclick="addSubjectRow()">
                            <i class="fas fa-plus"></i> Add Subject
                        </button>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Result
                        </button>
                        <button type="button" class="btn btn-secondary" onclick="cancelEdit()" id="cancelEditBtn" style="display: none;">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Saved Results Section -->
            <div class="content-card">
                <div class="card-header-flex">
                    <div>
                        <h2>Saved Results</h2>
                        <p class="text-muted">Showing <?php echo count($results); ?> of <?php echo count($results); ?> results</p>
                    </div>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Search by student name, admission no..." onkeyup="searchResults()">
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Admission No</th>
                                <th>Academic Year</th>
                                <th>Term</th>
                                <th>Result ID</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="resultsTableBody">
                            <?php if (empty($results)): ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    No results added yet.
                                </td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($results as $result): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($result['full_name'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($result['admission_number'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($result['academic_year'] ?? 'N/A'); ?></td>
                                <td>Term <?php echo htmlspecialchars($result['term'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($result['result_id'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $result['status'] ?? 'draft'; ?>">
                                        <?php echo ucfirst($result['status'] ?? 'draft'); ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn-icon btn-view" onclick="viewResult(<?php echo $result['id']; ?>)" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon btn-edit" onclick="editResult(<?php echo $result['id']; ?>)" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" onclick="deleteResult(<?php echo $result['id']; ?>)" title="Delete">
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
    
    <script src="assets/js/admin.js?v=<?php echo time(); ?>"></script>
    <script>
        // Common subjects for quick selection
        const commonSubjects = <?php echo json_encode($commonSubjects); ?>;
    </script>
    <script src="assets/js/results.js?v=<?php echo time(); ?>"></script>
</body>
</html>
