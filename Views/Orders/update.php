<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/OrderController.php';

$conn = Database::getInstance()->getConnection();

$repo = new OrderRepository($conn);       
$service = new OrderService($repo);
$controller = new OrderController($service);

if(isset($_POST['update'])) {
    $id = $_GET['id_edit'] ?? null;
    if (!$id) {
        die("ID is required.");
    }

    $controller->update((int)$id, $_POST);
}
?>
