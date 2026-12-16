<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?error=" . urlencode("Please log in first."));
    exit;
}

// --- Dashboard Stats ---
$total_medicines = $conn->query("SELECT COUNT(*) AS c FROM medicines")->fetch_assoc()['c'];
$total_sales = $conn->query("SELECT COUNT(*) AS c FROM sales")->fetch_assoc()['c'];
$revenue = $conn->query("SELECT COALESCE(SUM(total_price), 0) AS s FROM sales")->fetch_assoc()['s'];
$low_stock = $conn->query("SELECT * FROM medicines WHERE stock_qty < 10 ORDER BY stock_qty ASC");
$expiring = $conn->query("SELECT * FROM medicines WHERE expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) ORDER BY expiry_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Pharma Management</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; font-family: 'Segoe UI', Arial, sans-serif; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 15px 25px; border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;
        }
        .topbar h2 { margin: 0; color: #333; }
        .btn-logout {
            background: #e74c3c; color: #fff; padding: 10px 18px;
            border-radius: 6px; text-decoration: none; font-weight: 600;
        }
        .welcome-card {
            background: #fff; padding: 30px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;
        }
        .welcome-card h3 { margin-top: 0; color: #667eea; }
        .badge {
            background: #667eea; color: #fff; padding: 3px 10px;
            border-radius: 20px; font-size: 12px; margin-left: 8px;
        }
        .nav-buttons { display: flex; gap: 15px; flex-wrap: wrap; margin-top: 20px; }
        .nav-btn {
            padding: 15px 25px; border-radius: 8px; text-decoration: none;
            color: #fff; font-weight: 600; display: inline-block;
        }
        .btn-view { background: #667eea; }
        .btn-add { background: #27ae60; }
        .btn-sell { background: #e67e22; }
        .btn-sales { background: #8e44ad; }
        .stats-row { display: flex; gap: 20px; flex-wrap: wrap; margin-bottom: 25px; }
        .stat-box {
            flex: 1; min-width: 200px; background: #fff; padding: 25px;
            border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .stat-box h4 { margin: 0 0 10px; color: #888; font-size: 13px; text-transform: uppercase; }
        .stat-box .value { font-size: 28px; font-weight: bold; color: #333; }
        .alert-box {
            background: #fff; padding: 25px; border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 25px;
            border-left: 5px solid #e74c3c;
        }
        .alert-box.expiry { border-left-color: #f39c12; }
        .alert-box h4 { margin-top: 0; }
        .alert-box ul { margin: 10px 0 0; padding-left: 20px; }
        .alert-box li { margin-bottom: 6px; }
    </style>
</head>
<body>
    <div class="topbar">
        <h2>💊 Pharma Management System</h2>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>

    <div class="welcome-card">
        <h3>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>! 
            <span class="badge"><?= htmlspecialchars($_SESSION['role']) ?></span>
        </h3>
        <p style="margin-bottom: 25px;">Manage your pharmacy inventory below.</p>

        <div class="nav-buttons">
            <a href="view_medicines.php" class="nav-btn btn-view">📦 View Inventory</a>
            <a href="add_medicine.php" class="nav-btn btn-add">➕ Add Medicine</a>
            <a href="sell_medicine.php" class="nav-btn btn-sell">🛒 Sell Medicine</a>
            <a href="view_sales.php" class="nav-btn btn-sales">🧾 Sales History</a>
        </div>
    </div>

    <div class="stats-row">
        <div class="stat-box">
            <h4>Total Medicines</h4>
            <div class="value"><?= $total_medicines ?></div>
        </div>
        <div class="stat-box">
            <h4>Total Sales</h4>
            <div class="value"><?= $total_sales ?></div>
        </div>
        <div class="stat-box">
            <h4>Total Revenue</h4>
            <div class="value">$<?= number_format($revenue, 2) ?></div>
        </div>
    </div>

    <?php if ($low_stock->num_rows > 0): ?>
    <div class="alert-box">
        <h4>⚠️ Low Stock Alert (below 10 units)</h4>
        <ul>
            <?php while ($row = $low_stock->fetch_assoc()): ?>
                <li><strong><?= htmlspecialchars($row['name']) ?></strong> — only <span style="color:#e74c3c; font-weight:bold;"><?= $row['stock_qty'] ?></span> left</li>
            <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>

    <?php if ($expiring->num_rows > 0): ?>
    <div class="alert-box expiry">
        <h4>⏰ Expiring Soon (within 30 days)</h4>
        <ul>
            <?php while ($row = $expiring->fetch_assoc()): ?>
                <li><strong><?= htmlspecialchars($row['name']) ?></strong> — expires on <?= $row['expiry_date'] ?></li>
            <?php endwhile; ?>
        </ul>
    </div>
    <?php endif; ?>
</body>
</html>