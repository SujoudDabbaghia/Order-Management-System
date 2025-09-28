<?php
require_once __DIR__ . '/../Repository/ProductRepo.php';

class ProductController {
    private ProductRepository $repository;

    public function __construct(ProductRepository $repository) {
        $this->repository = $repository;
    }

    public function index(): void {
        $products = $this->repository->getAllProducts();
        header('Content-Type: application/json');
        echo json_encode($products);
        exit;
    }

    public function store(array $data): void {
        $this->repository->create($data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Product created successfully']);
        exit;
    }

    public function update(int $id, array $data): void {
        $this->repository->update($id, $data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Product updated successfully']);
        exit;
    }

    public function destroy(int $id): void {
        $this->repository->delete($id);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Product deleted successfully']);
        exit;
    }

    public function show(int $id): void {
        $product = $this->repository->find($id);
        header('Content-Type: application/json');
        echo json_encode($product);
        exit;
    }

    public function calculateTotal(int $id): void {
        $product = $this->repository->find($id);
        $orderItem = $this->repository->getOrderItemByProductId($id);
        $total = $product['price'] * ($orderItem['quantity'] ?? 0);
        header('Content-Type: application/json');
        echo json_encode(['total' => $total]);
        exit;
    }
}
?>
