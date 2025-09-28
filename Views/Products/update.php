<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Repository/ProductRepo.php';
require_once __DIR__ . '/../../Controllers/ProductController.php';

$conn = Database::getInstance()->getConnection();

$repository = new ProductRepository($conn);       
$controller = new ProductController($repository);

if(isset($_POST['update'])) {
    $id = $_GET['id_edit'] ?? null;
    if (!$id) {
        die("ID is required.");
    }

    $controller->update((int)$id, $_POST);
}
?>
