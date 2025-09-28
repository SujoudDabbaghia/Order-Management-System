<?php
require_once __DIR__ . '/../Repository/OrderRepo.php';
require_once __DIR__ . '/../Services/OrderService.php';

class OrderController {
    private OrderService $orderService;

    public function __construct(OrderService $service) {
        $this->orderService = $service;
    }

    public function index(): void {
        $orders = $this->orderService->getAllOrders();
        header('Content-Type: application/json');
        echo json_encode($orders);
        exit;
    }

    public function store(array $data): void {
        $this->orderService->createOrder($data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order created successfully']);
        // header("Location: index.php");
        exit;
    }

    public function update(int $id, array $data): void {
        $this->orderService->updateOrder($id, $data);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order updated successfully']);
        // header("Location: index.php");

        exit;
    }

    public function destroy(int $id): void {
        $this->orderService->deleteOrder($id);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Order deleted successfully']);
        // header("Location: index.php");
        exit;
    }

    public function show(int $id): void {
        $order = $this->orderService->getOrderById($id);
        header('Content-Type: application/json');
        echo json_encode($order);
        exit;
    }

    public function ordersAbove100(): void {
        $orders = $this->orderService->getOrdersAbove100();
        header('Content-Type: application/json');
        echo json_encode($orders);
        exit;
    }
}
?>
