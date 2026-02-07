<?php
session_start();

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

use Config\Database;

$db = Database::getInstance()->getConnection();

// Get statistics
$stats = [
    'total_students' => 0,
    'results_uploaded' => 0,
    'active_sessions' => 0
];

try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM students");
    $stats['total_students'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(*) as count FROM results");
    $stats['results_uploaded'] = $stmt->fetch()['count'];
    
    $stmt = $db->query("SELECT COUNT(DISTINCT session_year) as count FROM results");
    $stats['active_sessions'] = $stmt->fetch()['count'];
} catch (Exception $e) {
    // Handle error silently
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Country Model School Admin</title>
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
                <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card stat-blue">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value"><?php echo $stats['total_students']; ?></div>
                    </div>
                </div>
                
                <div class="stat-card stat-green">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Results Uploaded</div>
                        <div class="stat-value"><?php echo $stats['results_uploaded']; ?></div>
                    </div>
                </div>
                

                
                <div class="stat-card stat-orange">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-label">Active Sessions</div>
                        <div class="stat-value"><?php echo $stats['active_sessions']; ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="section-header">
                <h2>Quick Actions</h2>
            </div>
            
            <div class="quick-actions">
                <a href="students.php" class="action-card action-blue">
                    <i class="fas fa-user-plus"></i>
                    <span>Manage Students</span>
                </a>
                
                <a href="results.php" class="action-card action-green">
                    <i class="fas fa-upload"></i>
                    <span>Upload Results</span>
                </a>
                

            </div>
            
            <!-- Recent Activity -->
            <div class="section-header">
                <h2>Recent Activity</h2>
            </div>
            
            <div class="activity-card">
                <div class="activity-item">
                    <i class="fas fa-calendar-check"></i>
                    <span><?php echo $stats['active_sessions']; ?> active sessions</span>
                    <span class="activity-status status-running">Running</span>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/admin.js"></script>
</body>
</html>
