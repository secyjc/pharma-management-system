<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$result = $conn->query("
    SELECT s.id, m.name, s.quantity_sold, s.total_price, s.sale_date
    FROM sales s
    JOIN medicines m ON s.medicine_id = m.id
    ORDER BY s.sale_date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sales History</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; }
        .container { max-width: 1000px; margin: auto; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #667eea; color: #fff; }
        .btn-add { background: #27ae60; color: #fff; padding: 10px 16px; display: inline-block; margin-bottom: 20px; text-decoration: none; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h2>🧾 Sales History</h2>

        <?php if (isset($_GET['msg'])): ?>
            <div class="success">✅ Sale recorded successfully!</div>
        <?php endif; ?>

        <a href="sell_medicine.php" class="btn-add">+ New Sale</a>

        <table>
            <thead>
                <tr>
                    <th>#</th><th>Medicine</th><th>Quantity</th>
                    <th>Total Price</th><th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php $i = 1; while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['quantity_sold'] ?></td>
                            <td>$<?= number_format($row['total_price'], 2) ?></td>
                            <td><?= $row['sale_date'] ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; padding:30px; color:#888;">No sales recorded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>