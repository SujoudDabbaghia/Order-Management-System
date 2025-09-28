<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Repository/OrderItemRepo.php';
require_once __DIR__ . '/../../Controllers/OrderItemController.php';

$conn = Database::getInstance()->getConnection();

$repository = new OrderItemRepository($conn);       
$controller = new OrderItemController($repository);

if(isset($_POST['update'])) {
    $id = $_GET['id_edit'] ?? null;
    if (!$id) {
        die("ID is required.");
    }

    $controller->update((int)$id, $_POST);
}
?>
