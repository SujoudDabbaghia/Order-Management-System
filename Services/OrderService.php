<?php
require_once __DIR__ . '/../Migration/connectdb.php';
require_once __DIR__ . '/../Repository/OrderRepo.php';


class OrderService {
    private OrderRepository $repository;

    public function __construct(OrderRepository $repository) {
        $this->repository = $repository;
    }


    public function TotalOrder(array $items): float {
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['product'];
        }
        return $total;
    }
   
    
   public function createOrder(array $data): bool {
        $data['created_at'] = date('Y-m-d H:i:s', strtotime($data['created_at']));
        return $this->repository->create($data);
    }

    public function updateOrder(int $id, array $data): bool {
        $data['created_at'] = date('Y-m-d H:i:s', strtotime($data['created_at']));
        return $this->repository->update($id, $data);
    }

    public function deleteOrder(int $id): bool {
        return $this->repository->delete($id);
    }

    public function getOrderById(int $id): ?array {
        return $this->repository->find($id);
    }

    public function getAllOrders(): array {
        return $this->repository->all();
    }
 
    public function getOrdersAbove100(): array {
    return $this->repository->getOrdersAbove100();
    }

}
?>