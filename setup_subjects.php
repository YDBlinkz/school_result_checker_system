<?php
/**
 * Setup Subjects Table
 * Run this file once to create the subjects table and add default subjects
 */

require_once 'config/database.php';

use Config\Database;

try {
    $db = Database::getInstance()->getConnection();
    
    echo "<h2>Setting up Subjects Table...</h2>";
    
    // Create subjects table
    $sql = "CREATE TABLE IF NOT EXISTS `subjects` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `subject_name` varchar(100) NOT NULL,
      `subject_code` varchar(20) NOT NULL,
      `description` text DEFAULT NULL,
      `is_active` tinyint(1) DEFAULT 1,
      `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
      `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      PRIMARY KEY (`id`),
      UNIQUE KEY `subject_code` (`subject_code`),
      KEY `idx_active` (`is_active`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    $db->exec($sql);
    echo "<p>✓ Subjects table created successfully!</p>";
    
    // Check if subjects already exist
    $stmt = $db->query("SELECT COUNT(*) FROM subjects");
    $count = $stmt->fetchColumn();
    
    if ($count == 0) {
        // Insert default subjects
        $subjects = [
            ['Mathematics', 'MATH101', 'Core Mathematics'],
            ['English Literature', 'ENG101', 'English Language and Literature'],
            ['Physics', 'PHY101', 'General Physics'],
            ['Chemistry', 'CHE101', 'General Chemistry'],
            ['Biology', 'BIO101', 'General Biology'],
            ['Computer Science', 'CS101', 'Introduction to Computer Science'],
            ['History', 'HIST101', 'World History'],
            ['Geography', 'GEO101', 'Physical and Human Geography'],
            ['Economics', 'ECON101', 'Introduction to Economics'],
            ['Civic Education', 'CIV101', 'Civic and Citizenship Education']
        ];
        
        $stmt = $db->prepare("INSERT INTO subjects (subject_name, subject_code, description, is_active) VALUES (?, ?, ?, 1)");
        
        foreach ($subjects as $subject) {
            $stmt->execute($subject);
        }
        
        echo "<p>✓ Default subjects added successfully!</p>";
        echo "<p>Added " . count($subjects) . " subjects.</p>";
    } else {
        echo "<p>ℹ Subjects already exist in database. Skipping default data insertion.</p>";
    }
    
    echo "<h3>Setup Complete!</h3>";
    echo "<p><a href='admin/subjects.php'>Go to Subjects Management</a></p>";
    echo "<p><a href='admin/dashboard.php'>Go to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}
?>
