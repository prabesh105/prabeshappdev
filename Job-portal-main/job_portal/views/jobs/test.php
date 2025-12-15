<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP is working!<br>";

// Test database connection
require_once 'config/Database.php';
$database = new Database();
$conn = $database->getConnection();

if($conn) {
    echo "Database connection successful!<br>";
} else {
    echo "Database connection failed!<br>";
}
?>