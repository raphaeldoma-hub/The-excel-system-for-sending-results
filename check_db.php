<?php
/**
 * Database Connection Check
 * Verifies database connectivity and schema
 */

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'mzumbe_results_sender';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "✓ Database connection successful!\n";
    echo "✓ Database: $database\n";

    // Check tables
    $tables = ['forms', 'streams', 'school_classes', 'students', 'parents', 'subjects', 'results', 'notifications'];
    foreach ($tables as $table) {
        $result = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($result->rowCount() > 0) {
            echo "✓ Table '$table' exists\n";
        } else {
            echo "✗ Table '$table' NOT found\n";
        }
    }

} catch (PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
    echo "\nMake sure to:\n";
    echo "1. Import DB.SQL into MySQL\n";
    echo "2. Update connection credentials in this file\n";
}
