<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderItemController.php';
require_once __DIR__ . '/../../Repository/OrderItemRepo.php';

$conn = Database::getInstance()->getConnection();

$repository = new OrderItemRepository($conn);       
$controller = new OrderItemController($repository);

$id= $_GET['id'];
if(!$id) {
    die("ID is required.");
}
$controller->destroy((int)$id);

header ('location:index.php') ;
?>