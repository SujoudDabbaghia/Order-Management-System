<?php
require_once __DIR__ . '/../../Controllers/OrderController.php';

$conn = Database::getInstance()->getConnection();
$repository = new OrderRepository($conn);
$service = new OrderService($repository);
$controller = new OrderController($service);

$id = $_GET['id'] ?? null;
if (!$id) die("ID is required.");

// بيانات الطلب المحدد
$order = $controller->show((int)$id);

// الاستعلام 1: الطلبات > 100$
$ordersAbove100 = $controller->ordersAbove100();

// الاستعلام 2: عدد الطلبات لكل حالة
$statusCountsQuery = mysqli_query($conn, "SELECT status, COUNT(*) as count FROM orders GROUP BY status");
$statusCounts = mysqli_fetch_all($statusCountsQuery, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2>Order Details for <?= htmlspecialchars($order['customer_name']) ?></h2>
    <ul>
        <li>Status: <?= htmlspecialchars($order['status']) ?></li>
        <li>Total Price: $<?= number_format($order['total_price'], 2) ?></li>
        <li>Created At: <?= $order['created_at'] ?></li>
    </ul>

    <h3>Orders Above $100</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer Name</th>
                <th>Total Price</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($ordersAbove100 as $row): ?>
            <tr <?php if($row['id'] == $order['id']) echo 'class="table-warning"'; ?>>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td>$<?= number_format($row['total_price'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3>Number of Orders per Status</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Status</th>
                <th>Count</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($statusCounts as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['status']) ?></td>
                <td><?= $row['count'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <a href="index.php" class="btn btn-secondary mt-3">Back to Orders</a>
</div>
</body>
</html>
