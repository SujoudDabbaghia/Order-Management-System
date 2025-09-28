<?php
require_once 'connectdb.php'; 
require_once 'orders.php';
require_once 'orderItems.php';
require_once 'products.php';

$conn = Database::getInstance()->getConnection();

$orders = new OrderMigration($conn);
$orders->up();

$orderItems = new OrderItemMigration($conn);
$orderItems->up();

$products = new ProductMigration($conn);
$products->up();

echo " تم تنصيب الجداول بنجاح.";
?>