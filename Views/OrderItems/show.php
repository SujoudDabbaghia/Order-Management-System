<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Repository/OrderItemRepo.php';
require_once __DIR__ . '/../../Controllers/OrderItemController.php';

$conn = Database::getInstance()->getConnection();
$repository = new OrderItemRepository($conn);
$controller = new OrderItemController($repository);

$id = $_GET['id'] ?? null;
if (!$id) die("ID is required.");

$orderItem = $controller->show((int)$id);
if (!$orderItem) die("OrderItem not found.");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show OrderItem</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            margin-top: 50px;
            border-radius: 15px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
        }
        .card-header {
            background-color: #0d6efd;
            color: white;
            font-weight: bold;
            font-size: 1.3rem;
        }
        .label {
            font-weight: 600;
            color: #495057;
        }
        .value {
            color: #212529;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card col-md-6 mx-auto">
        <div class="card-header text-center">
            OrderItem Details
        </div>
        <div class="card-body">
            <p><span class="label">Order Id:</span> <span class="value"><?php echo htmlspecialchars($orderItem['order_id']); ?></span></p>
            <p><span class="label">Oroduct Name:</span> <span class="value"><?php echo htmlspecialchars($orderItem['product_name']); ?></span></p>
            <p><span class="label">Quantity:</span> <span class="value">$<?php echo number_format($orderItem['quantity']); ?></span></p>
            <p><span class="label">Price:</span> <span class="value"><?php echo htmlspecialchars($orderItem['price'], 2); ?></span></p>
            <a href="index.php" class="btn btn-secondary mt-3">Back to OrderItems</a>
        </div>
    </div>
</div>
</body>
</html>
