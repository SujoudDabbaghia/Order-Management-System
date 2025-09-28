<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/DigitalProductController.php';
require_once __DIR__ . '/../../Controllers/PhysicalProductController.php';

$conn = Database::getInstance()->getConnection();

$query = mysqli_query($conn, "SELECT * FROM products");
if (!$query) {
    die("Database query error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Show Products</title>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-10 mx-auto"><br>
            <h2 class="text-center mb-4">Product List</h2>
            <table class="table table-hover table-bordered">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Total Price</th>
                        <th>Extra Info</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($product = mysqli_fetch_assoc($query)): ?>
                    <?php
                        $safeName = mysqli_real_escape_string($conn, $product['name']);
                        $orderItems = mysqli_query(
                            $conn,
                            "SELECT SUM(quantity) as total_qty 
                             FROM order_items 
                             WHERE product_name='$safeName'"
                        );
                        $orderItem = mysqli_fetch_assoc($orderItems);
                        $total_qty = (int)($orderItem['total_qty'] ?? 0);

                        $unitPrice = isset($product['price']) ? (float)$product['price'] : 0.0;
                        $quantity = $total_qty > 0 ? $total_qty : 1;

                        if ($product['type'] === 'physical') {
                            $weight = isset($product['weight']) ? (float)$product['weight'] : 0.0;
                            $productObj = new PhysicalProductController($product['name'], $unitPrice, $quantity, $weight);
                            $total = $productObj->calculateTotal();
                            $extraInfo = "Shipping: $" . number_format($productObj->getShippingCost(), 2);
                        } else {
                            $licenseType = $product['licenseType'] ?? "شخصي";
                            $productObj = new DigitalProductController($product['name'], $unitPrice, $quantity, $licenseType);
                            $total = $productObj->calculateTotal();
                            $extraInfo = $productObj->getDownloadInfo();
                        }
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td>$<?= number_format($total, 2) ?></td>
                        <td><?= htmlspecialchars($extraInfo) ?></td>
                        <td><?= htmlspecialchars($product['type']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
