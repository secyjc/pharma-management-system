<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: view_medicines.php"); exit; }

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock_qty'];
    $price = (float)$_POST['price'];
    $expiry = $_POST['expiry_date'];

    $stmt = $conn->prepare("UPDATE medicines SET name=?, category=?, stock_qty=?, price=?, expiry_date=? WHERE id=?");
    $stmt->bind_param("ssidsi", $name, $category, $stock, $price, $expiry, $id);
    if ($stmt->execute()) {
        header("Location: view_medicines.php?msg=updated");
        exit;
    }
}

// Fetch current medicine data
$stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$med = $stmt->get_result()->fetch_assoc();

if (!$med) { header("Location: view_medicines.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; }
        .form-card { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="form-card">
        <a href="view_medicines.php" class="back-link">← Back to Inventory</a>
        <h2>✏️ Edit Medicine</h2>
        <form method="POST">
            <label>Medicine Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($med['name']) ?>" required>

            <label>Category</label>
            <input type="text" name="category" value="<?= htmlspecialchars($med['category']) ?>" required>

            <label>Stock Quantity</label>
            <input type="number" name="stock_qty" min="0" value="<?= $med['stock_qty'] ?>" required>

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" min="0" value="<?= $med['price'] ?>" required>

            <label>Expiry Date</label>
            <input type="date" name="expiry_date" value="<?= $med['expiry_date'] ?>" required>

            <button type="submit">Update Medicine</button>
        </form>
    </div>
</body>
</html>