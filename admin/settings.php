<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Country Model School Admin</title>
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
                <h1><i class="fas fa-cog"></i> Settings</h1>
            </div>
            
            <!-- Tabs -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('sessions')">
                    <i class="fas fa-calendar-alt"></i> Sessions
                </button>
                <button class="tab-btn" onclick="switchTab('terms')">
                    <i class="fas fa-list"></i> Terms
                </button>
            </div>
            
            <!-- Sessions Tab -->
            <div id="sessionsTab" class="tab-content active">
                <div class="content-card">
                    <div class="card-header-flex">
                        <h2>Sessions</h2>
                        <button class="btn btn-success" onclick="openAddSessionModal()">
                            <i class="fas fa-plus"></i> Add Session
                        </button>
                    </div>
                    
                    <div id="sessionsContainer">
                        <div class="loading-state">
                            <i class="fas fa-spinner fa-spin"></i>
                            <p>Loading sessions...</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Terms Tab -->
            <div id="termsTab" class="tab-content">
                <div class="content-card">
                    <div class="card-header-flex">
                        <h2>Terms</h2>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Term</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>First Term</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                </tr>
                                <tr>
                                    <td>Second Term</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                </tr>
                                <tr>
                                    <td>Third Term</td>
                                    <td><span class="badge badge-success">Active</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add Session Modal -->
    <div id="addSessionModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-calendar-plus"></i> Add New Session</h3>
                <button class="modal-close" onclick="closeAddSessionModal()">&times;</button>
            </div>
            <form id="addSessionForm" onsubmit="submitSession(event)">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="session_year">Session Year *</label>
                        <input type="text" id="session_year" name="session_year" placeholder="e.g., 2024-2025" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date">
                    </div>
                    
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date">
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="is_active" name="is_active" value="1">
                            Set as Active Session
                        </label>
                        <small class="form-text">Only one session can be active at a time</small>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeAddSessionModal()">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Save Session
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <script src="assets/js/admin.js?v=<?php echo time(); ?>"></script>
    <script src="assets/js/settings.js?v=<?php echo time(); ?>"></script>
</body>
</html>
