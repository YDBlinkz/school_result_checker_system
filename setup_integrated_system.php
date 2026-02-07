<?php
/**
 * Student Result Management System Setup
 * A focused system for managing and checking student academic results
 */

// Include the backend database configuration
require_once 'backend/config/database.php';

echo "<h2>🎓 Student Result Management System - Setup</h2>";
echo "<p>Setting up a focused system for student result management and checking.</p>";

try {
    // Read and execute the schema
    $schema_file = 'backend/setup/schema.sql';
    
    if (!file_exists($schema_file)) {
        throw new Exception("Schema file not found: $schema_file");
    }
    
    $sql = file_get_contents($schema_file);
    
    // Split the SQL into individual statements
    $statements = array_filter(array_map('trim', explode(';', $sql)));
    
    echo "<h3>📊 Setting up database schema...</h3>";
    
    foreach ($statements as $statement) {
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
            try {
                $conn->query($statement);
            } catch (Exception $e) {
                // Ignore errors for statements that might already exist
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate entry') === false) {
                    echo "<div style='color: orange;'>Warning: " . $e->getMessage() . "</div>";
                }
            }
        }
    }
    
    echo "✅ Database schema setup completed<br><br>";
    
    // Add some sample students for testing
    echo "<h3>👥 Adding sample students...</h3>";
    
    $sample_students = [
        ['John Doe', 'ADM001', 'Grade 10'],
        ['Jane Smith', 'ADM002', 'Grade 10'],
        ['Mike Johnson', 'ADM003', 'Grade 10'],
        ['Sarah Wilson', 'STU004', 'Grade 11'],
        ['David Brown', 'REG005', 'Grade 11']
    ];
    
    $student_stmt = $conn->prepare("INSERT IGNORE INTO students (name, admission_number, class) VALUES (?, ?, ?)");
    
    foreach ($sample_students as $student) {
        $student_stmt->bind_param('sss', $student[0], $student[1], $student[2]);
        $student_stmt->execute();
    }
    $student_stmt->close();
    
    echo "✅ Sample students added<br><br>";
    
    // Add sample results
    echo "<h3>📋 Adding sample results...</h3>";
    
    // First, get the IDs of sessions, terms, and students
    $session_result = $conn->query("SELECT id FROM sessions WHERE session_name = '2024/2025' LIMIT 1");
    $session_id = $session_result->fetch_assoc()['id'];
    
    $term_result = $conn->query("SELECT id FROM terms WHERE term_name = '1st Term' LIMIT 1");
    $term_id = $term_result->fetch_assoc()['id'];
    
    $students_result = $conn->query("SELECT id, admission_number FROM students LIMIT 5");
    $students = $students_result->fetch_all(MYSQLI_ASSOC);
    
    // Create sample result files (placeholder)
    $upload_dir = 'backend/uploads/results/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    $result_stmt = $conn->prepare("INSERT IGNORE INTO results (student_id, session_id, term_id, result_code, result_file, file_path, file_type) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    foreach ($students as $index => $student) {
        $result_code = 'RES' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);
        $file_name = $student['admission_number'] . '_Result.pdf';
        $file_path = '/backend/uploads/results/' . $file_name;
        $file_type = 'pdf';
        
        // Create a placeholder PDF file
        $placeholder_content = "%PDF-1.4\n1 0 obj\n<<\n/Type /Catalog\n/Pages 2 0 R\n>>\nendobj\n2 0 obj\n<<\n/Type /Pages\n/Kids [3 0 R]\n/Count 1\n>>\nendobj\n3 0 obj\n<<\n/Type /Page\n/Parent 2 0 R\n/MediaBox [0 0 612 792]\n/Contents 4 0 R\n>>\nendobj\n4 0 obj\n<<\n/Length 44\n>>\nstream\nBT\n/F1 12 Tf\n100 700 Td\n(Sample Result for " . $student['admission_number'] . ") Tj\nET\nendstream\nendobj\nxref\n0 5\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000206 00000 n \ntrailer\n<<\n/Size 5\n/Root 1 0 R\n>>\nstartxref\n299\n%%EOF";
        file_put_contents($upload_dir . $file_name, $placeholder_content);
        
        $result_stmt->bind_param('iiissss', 
            $student['id'], 
            $session_id, 
            $term_id, 
            $result_code, 
            $file_name, 
            $file_path, 
            $file_type
        );
        $result_stmt->execute();
    }
    $result_stmt->close();
    
    echo "✅ Sample results added<br><br>";
    
    // Display test credentials
    echo "<h3>🔑 Test Credentials</h3>";
    echo "<div style='background: #f0f8ff; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h4>Use these credentials to test the student portal:</h4>";
    echo "<table border='1' style='border-collapse: collapse; margin: 10px 0; width: 100%;'>";
    echo "<tr style='background: #e6f3ff;'><th>Full Name</th><th>Admission Number</th><th>Session</th><th>Term</th><th>Result Code</th></tr>";
    
    $test_data = [
        ['John Doe', 'ADM001', '2024/2025', '1st Term', 'RES001'],
        ['Jane Smith', 'ADM002', '2024/2025', '1st Term', 'RES002'],
        ['Mike Johnson', 'ADM003', '2024/2025', '1st Term', 'RES003'],
        ['Sarah Wilson', 'STU004', '2024/2025', '1st Term', 'RES004'],
        ['David Brown', 'REG005', '2024/2025', '1st Term', 'RES005']
    ];
    
    foreach ($test_data as $data) {
        echo "<tr>";
        foreach ($data as $field) {
            echo "<td style='padding: 8px;'><strong>" . htmlspecialchars($field) . "</strong></td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    echo "</div>";
    
    // Check system status
    echo "<h3>🔍 System Status Check</h3>";
    
    $checks = [
        'Students' => $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'],
        'Sessions' => $conn->query("SELECT COUNT(*) as count FROM sessions")->fetch_assoc()['count'],
        'Terms' => $conn->query("SELECT COUNT(*) as count FROM terms")->fetch_assoc()['count'],
        'Results' => $conn->query("SELECT COUNT(*) as count FROM results")->fetch_assoc()['count'],
        'Admin Users' => $conn->query("SELECT COUNT(*) as count FROM admin_users")->fetch_assoc()['count']
    ];
    
    foreach ($checks as $item => $count) {
        echo "✅ {$item}: {$count} records<br>";
    }
    
    echo "<br><div style='background: #e8f5e8; padding: 20px; border-radius: 10px; margin: 20px 0;'>";
    echo "<h3>🎉 Setup Complete!</h3>";
    echo "<p><strong>Your Student Result Management System is ready!</strong></p>";
    echo "<p>This is a focused system designed specifically for managing and checking student academic results.</p>";
    echo "<div style='margin: 20px 0;'>";
    echo "<a href='student_portal.php' style='background: #4f46e5; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px; margin-right: 10px;'>🎓 Student Portal</a>";
    echo "<a href='admin-dashboard/out/index.html' style='background: #059669; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;'>⚙️ Admin Dashboard</a>";
    echo "</div>";
    echo "<h4>📋 System Features:</h4>";
    echo "<ul style='text-align: left; max-width: 600px; margin: 0 auto;'>";
    echo "<li>✅ Student result checking with secure verification</li>";
    echo "<li>✅ Admin dashboard for managing students and results</li>";
    echo "<li>✅ File upload and download for result documents</li>";
    echo "<li>✅ Session and term management</li>";
    echo "<li>✅ Usage tracking and access control</li>";
    echo "<li>✅ Clean, focused database design</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='color: red; background: #ffe6e6; padding: 20px; border-radius: 10px;'>";
    echo "<h3>❌ Setup Failed</h3>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration and make sure MySQL is running.</p>";
    echo "</div>";
}

$conn->close();
?>

<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
    background: #f5f7fa;
}

h2, h3 {
    color: #2d3748;
}

table {
    width: 100%;
    margin: 10px 0;
}

th, td {
    padding: 12px;
    text-align: left;
    border: 1px solid #ddd;
}

th {
    background-color: #f8f9fa;
    font-weight: 600;
}

a {
    display: inline-block;
    margin: 5px;
}
</style>