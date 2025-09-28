<?php
require_once __DIR__ . '/../../Migration/connectdb.php';
require_once __DIR__ . '/../../Controllers/ProductController.php';
require_once __DIR__ . '/../../Repository/ProductRepo.php';

$conn = Database::getInstance()->getConnection();

$repository = new ProductRepository($conn);       
$controller = new ProductController($repository);

$id= $_GET['id'];
if(!$id) {
    die("ID is required.");
}
$controller->destroy((int)$id);

header ('location:index.php') ;
?>