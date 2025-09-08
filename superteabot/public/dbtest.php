<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load config
$config = require __DIR__ . '/config.php';

// Extract DB settings
$db = $config['db'];

$conn = new mysqli(
    $db['host'],
    $db['user'],
    $db['pass'],
    $db['dbname']
);

// Test connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
} else {
    echo "✅ Database connected successfully to " . $db['dbname'];
}