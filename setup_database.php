<?php
/**
 * Database Setup Script
 * Run this file once to create the database and tables
 */

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'student_results_system';

try {
    // First, connect without specifying database to create it
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '$dbname' created successfully<br>";
    
    // Now connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Read and execute the SQL file
    $sql = file_get_contents('database_schema.sql');
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore errors for statements that might already exist
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate entry') === false) {
                    echo "Warning: " . $e->getMessage() . "<br>";
                }
            }
        }
    }
    
    echo "✓ Database tables created successfully<br>";
    
    // Verify the setup by checking if sample data exists
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM students");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['count'] > 0) {
        echo "✓ Sample data found: {$result['count']} students<br>";
        
        // Show sample credentials
        echo "<br><strong>Sample Test Credentials:</strong><br>";
        $stmt = $pdo->query("
            SELECT s.admission_number, s.full_name, s.section, r.term, r.result_id 
            FROM students s 
            JOIN results r ON s.id = r.student_id 
            WHERE r.status = 'published' 
            LIMIT 3
        ");
        
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>Admission No</th><th>Full Name</th><th>Section</th><th>Term</th><th>Result ID</th></tr>";
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['admission_number']) . "</td>";
            echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['section']) . "</td>";
            echo "<td>" . htmlspecialchars($row['term']) . "</td>";
            echo "<td>" . htmlspecialchars($row['result_id']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "⚠ No sample data found. You may need to run the INSERT statements manually.<br>";
    }
    
    echo "<br>✅ <strong>Database setup completed successfully!</strong><br>";
    echo "<br><a href='index.php'>Go to Result Portal</a>";
    
} catch (PDOException $e) {
    echo "❌ Database setup failed: " . $e->getMessage() . "<br>";
    echo "<br>Please check your database configuration and make sure MySQL is running.";
}
?>