<?php

$host = '127.0.0.1';
$username = 'root';
$password = '';
$database = 'student_results_laravel';

try {
    // Connect without selecting a database
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    
    echo "Database '$database' created successfully!\n";
} catch (PDOException $e) {
    die("Error creating database: " . $e->getMessage() . "\n");
}
