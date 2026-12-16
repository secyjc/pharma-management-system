<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: view_medicines.php?msg=deleted");
exit;
?>