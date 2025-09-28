<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderController.php';
require_once __DIR__ . '/../../Repository/OrderRepo.php';
require_once __DIR__ . '/../../Services/OrderService.php';

$conn = Database::getInstance()->getConnection();

$repo = new OrderRepository($conn);       
$service = new OrderService($repo);
$controller = new OrderController($service);

$id= $_GET['id'];
if(!$id) {
    die("ID is required.");
}
$controller->destroy((int)$id);

header ('location:index.php') ;
?>