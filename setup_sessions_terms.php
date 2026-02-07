<?php
require_once 'config/database.php';

use Config\Database;

$db = Database::getInstance()->getConnection();

try {
    // Create academic_sessions table
    $db->exec("CREATE TABLE IF NOT EXISTS academic_sessions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        session_year VARCHAR(20) UNIQUE NOT NULL,
        start_date DATE,
        end_date DATE,
        is_active BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "✓ academic_sessions table created<br>";
    
    // Create terms table
    $db->exec("CREATE TABLE IF NOT EXISTS terms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        term_number INT NOT NULL,
        term_name VARCHAR(50) NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    echo "✓ terms table created<br>";
    
    // Check if terms exist
    $stmt = $db->query("SELECT COUNT(*) as count FROM terms");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        // Insert default terms
        $db->exec("INSERT INTO terms (term_number, term_name) VALUES
            (1, 'First Term'),
            (2, 'Second Term'),
            (3, 'Third Term')");
        echo "✓ Default terms inserted<br>";
    } else {
        echo "✓ Terms already exist<br>";
    }
    
    // Check if sessions exist
    $stmt = $db->query("SELECT COUNT(*) as count FROM academic_sessions");
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        // Insert default academic sessions
        $db->exec("INSERT INTO academic_sessions (session_year, is_active) VALUES
            ('2023-2024', FALSE),
            ('2024-2025', TRUE),
            ('2025-2026', FALSE)");
        echo "✓ Default academic sessions inserted<br>";
    } else {
        echo "✓ Academic sessions already exist<br>";
    }
    
    echo "<br><strong>✅ Setup completed successfully!</strong><br>";
    echo "<a href='admin/results.php'>Go to Results Management</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
