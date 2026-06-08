<?php
/**
 * Database Seeding Script
 * Populates sample data for Mzumbe Secondary School Results Sender
 */

$host = 'localhost';
$user = 'root';
$password = '';
$database = 'mzumbe_results_sender';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connected to database successfully!\n";

    // Seed forms
    $forms = [
        'Form 1', 'Form 2', 'Form 3', 'Form 4', 'Form 5', 'Form 6'
    ];
    foreach ($forms as $form) {
        $pdo->prepare("INSERT IGNORE INTO forms (form_name) VALUES (:name)")->execute(['name' => $form]);
    }

    // Seed streams
    $streams = ['A', 'B', 'C', 'D'];
    foreach ($streams as $stream) {
        $pdo->prepare("INSERT IGNORE INTO streams (stream_name) VALUES (:name)")->execute(['name' => $stream]);
    }

    echo "Sample data seeded successfully!\n";
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
