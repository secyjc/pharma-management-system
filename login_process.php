<?php
session_start();
require 'config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if ($username === '' || $password === '') {
    header("Location: index.php?error=" . urlencode("Please fill in all fields."));
    exit;
}

// Use prepared statement (prevents SQL injection!)
$stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: index.php?error=" . urlencode("Invalid username or password."));
    exit;
}

$user = $result->fetch_assoc();

// Verify the hashed password
if (!password_verify($password, $user['password'])) {
    header("Location: index.php?error=" . urlencode("Invalid username or password."));
    exit;
}

// Success! Store session
$_SESSION['user_id']  = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['role']     = $user['role'];

header("Location: dashboard.php");
exit;
?>