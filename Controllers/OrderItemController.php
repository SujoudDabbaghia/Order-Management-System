<?php
require_once __DIR__ . '/../Repository/OrderItemRepo.php';

class OrderItemController {
    private OrderItemRepository $repository;

    public function __construct(OrderItemRepository $repository) {
        $this->repository = $repository;
    }

    public function index(): void {
        $items = $this->repository->getAllOrderItems();
        header('Content-Type: application/json');
        echo json_encode($items);
        exit;
    }

    public function store(array $data): void {
        $this->repository->create($data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order item created successfully']);
        exit;
    }

    public function update(int $id, array $data): void {
        $this->repository->update($id, $data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order item updated successfully']);
        exit;
    }

    public function destroy(int $id): void {
        $this->repository->delete($id);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order item deleted successfully']);
        exit;
    }

    public function show(int $id): void {
        $item = $this->repository->find($id);
        header('Content-Type: application/json');
        echo json_encode($item);
        exit;
    }
}
?>
