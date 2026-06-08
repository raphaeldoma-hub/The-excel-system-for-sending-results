<?php
/**
 * DATABASE CONNECTION CONFIGURATION
 * 
 * Update these credentials to match your MySQL setup
 * Used by all database utility scripts
 */

// Database credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'mzumbe_results_sender');
define('DB_CHARSET', 'utf8mb4');

/**
 * Create PDO Connection
 */
function getDBConnection() {
    try {
        $dsn = sprintf(
            "mysql:host=%s;dbname=%s;charset=%s",
            DB_HOST,
            DB_NAME,
            DB_CHARSET
        );
        
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Test connection
if (php_sapi_name() === 'cli') {
    try {
        $db = getDBConnection();
        echo "✓ Database connection successful!\n";
    } catch (Exception $e) {
        echo "✗ Error: " . $e->getMessage() . "\n";
    }
}
