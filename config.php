<?php
// config.php — Database connection

// XAMPP defaults
$host = "localhost";
$db_user = "root";
$db_pass = "";              // XAMPP root has no password by default
$db_name = "pharma_db";

// Create connection
$conn = new mysqli($host, $db_user, $db_pass, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset (prevents encoding issues)
$conn->set_charset("utf8mb4");
?>