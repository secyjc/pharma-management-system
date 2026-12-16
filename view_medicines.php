<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$result = $conn->query("SELECT * FROM medicines ORDER BY name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Medicines Inventory</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; }
        .container { max-width: 1000px; margin: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #667eea; color: #fff; }
        tr:hover { background: #f9f9ff; }
        .btn { padding: 6px 12px; border-radius: 5px; text-decoration: none; color: #fff; font-size: 13px; margin-right: 5px; }
        .btn-edit { background: #f39c12; }
        .btn-delete { background: #e74c3c; }
        .btn-add { background: #27ae60; padding: 10px 16px; display: inline-block; margin-bottom: 20px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
        .low-stock { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h2>💊 Medicines Inventory</h2>

        <?php if (isset($_GET['msg'])): ?>
            <div class="success">✅ Operation successful!</div>
        <?php endif; ?>

        <a href="add_medicine.php" class="btn btn-add">+ Add Medicine</a>

        <table>
            <thead>
                <tr>
                    <th>Name</th><th>Category</th><th>Stock</th>
                    <th>Price</th><th>Expiry Date</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['category']) ?></td>
                            <td class="<?= $row['stock_qty'] < 10 ? 'low-stock' : '' ?>">
                                <?= $row['stock_qty'] ?>
                            </td>
                            <td>$<?= number_format($row['price'], 2) ?></td>
                            <td><?= $row['expiry_date'] ?></td>
                            <td>
                                <a href="edit_medicine.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                <a href="delete_medicine.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Delete this medicine?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="6" style="text-align:center; padding:30px; color:#888;">No medicines found. Click "+ Add Medicine" to start.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>             