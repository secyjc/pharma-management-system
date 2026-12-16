<?php
session_start();
require 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $med_id = (int)$_POST['medicine_id'];
    $qty = (int)$_POST['quantity'];

    if ($med_id > 0 && $qty > 0) {
        // Fetch the medicine
        $stmt = $conn->prepare("SELECT name, stock_qty, price FROM medicines WHERE id = ?");
        $stmt->bind_param("i", $med_id);
        $stmt->execute();
        $med = $stmt->get_result()->fetch_assoc();

        if (!$med) {
            $msg = "❌ Medicine not found.";
        } elseif ($med['stock_qty'] < $qty) {
            $msg = "⚠️ Not enough stock! Only " . $med['stock_qty'] . " available.";
        } else {
            // Start transaction
            $conn->begin_transaction();
            try {
                $total = $med['price'] * $qty;

                // 1. Insert sale
                $stmt1 = $conn->prepare("INSERT INTO sales (medicine_id, quantity_sold, total_price) VALUES (?, ?, ?)");
                $stmt1->bind_param("iid", $med_id, $qty, $total);
                $stmt1->execute();

                // 2. Reduce stock
                $stmt2 = $conn->prepare("UPDATE medicines SET stock_qty = stock_qty - ? WHERE id = ?");
                $stmt2->bind_param("ii", $qty, $med_id);
                $stmt2->execute();

                $conn->commit();
                header("Location: view_sales.php?msg=sold");
                exit;
            } catch (Exception $e) {
                $conn->rollback();
                $msg = "❌ Sale failed: " . $e->getMessage();
            }
        }
    } else {
        $msg = "⚠️ Please select a medicine and enter a valid quantity.";
    }
}

// Fetch medicines for dropdown
$meds = $conn->query("SELECT id, name, stock_qty, price FROM medicines ORDER BY name ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sell Medicine</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body { display: block; padding: 40px; background: #f4f6fb; }
        .form-card { max-width: 500px; margin: auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); }
        .back-link { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; font-weight: 600; }
        .error { background: #ffe5e5; color: #b00; padding: 10px; border-radius: 6px; margin-bottom: 15px; }
        select { width: 100%; padding: 10px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="form-card">
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
        <h2>🛒 Sell Medicine</h2>

        <?php if ($msg): ?><div class="error"><?= $msg ?></div><?php endif; ?>

        <form method="POST">
            <label>Select Medicine</label>
            <select name="medicine_id" required>
                <option value="">-- Choose --</option>
                <?php while ($m = $meds->fetch_assoc()): ?>
                    <option value="<?= $m['id'] ?>">
                        <?= htmlspecialchars($m['name']) ?> 
                        (Stock: <?= $m['stock_qty'] ?> | $<?= number_format($m['price'], 2) ?>)
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Quantity</label>
            <input type="number" name="quantity" min="1" value="1" required>

            <button type="submit">Record Sale</button>
        </form>
    </div>
</body>
</html>