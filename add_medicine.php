<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $stock = (int)$_POST['stock_qty'];
    $price = (float)$_POST['price'];
    $expiry = $_POST['expiry_date'];

    if ($name && $category && $expiry) {
        $stmt = $conn->prepare("INSERT INTO medicines (name, category, stock_qty, price, expiry_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssids", $name, $category, $stock, $price, $expiry);
        if ($stmt->execute()) {
            header("Location: view_medicines.php?msg=added");
            exit;
        } else {
            $msg = "❌ Error: " . $conn->error;
        }
    } else {
        $msg = "⚠️ Please fill all required fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Medicine</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; }
        .form-card { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        h2 { color: #333; margin-top: 0; }
        .error { background: #ffe5e5; color: #b00; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="form-card">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h2>➕ Add New Medicine</h2>
        <?php if ($msg): ?><div class="error"><?= $msg ?></div><?php endif; ?>

        <form method="POST">
            <label>Medicine Name</label>
            <input type="text" name="name" required>

            <label>Category</label>
            <input type="text" name="category" placeholder="e.g. Antibiotic, Painkiller" required>

            <label>Stock Quantity</label>
            <input type="number" name="stock_qty" min="0" value="0" required>

            <label>Price ($)</label>
            <input type="number" step="0.01" name="price" min="0" required>

            <label>Expiry Date</label>
            <input type="date" name="expiry_date" required>

            <button type="submit">Save Medicine</button>
        </form>
    </div>
</body>
</html>