<?php
/**
 * Database Configuration Sample
 * 
 * Copy this file to database.php and update with your actual database credentials
 * 
 * IMPORTANT: Never commit database.php to version control for security reasons
 */

namespace Config;

class Database {
    // Database credentials - UPDATE THESE VALUES
    private $host = 'localhost';
    private $db_name = 'student_results_system';  // Your database name
    private $username = 'your_username';          // Your MySQL username
    private $password = 'your_password';          // Your MySQL password
    private $charset = 'utf8mb4';
    
    private $conn;
    private static $instance = null;
    
    // Private constructor to prevent direct instantiation
    private function __construct() {
        $this->connect();
    }
    
    // Get singleton instance
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    // Database connection
    private function connect() {
        $this->conn = null;
        
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
        } catch(PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
            die();
        }
    }
    
    // Get database connection
    public function getConnection() {
        return $this->conn;
    }
    
    // Test connection
    public function testConnection() {
        try {
            $stmt = $this->conn->query("SELECT 1");
            return true;
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>