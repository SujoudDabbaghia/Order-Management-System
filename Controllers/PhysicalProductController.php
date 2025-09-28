<?php
class PhysicalProductController {
    public string $name;
    public float $price;      
    public int $quantity;
    public float $weight;   
    public float $shippingRate = 10.0;

    public function __construct(string $name, float $price, int $quantity = 1, float $weight = 0.0) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = max(1, (int)$quantity);
        $this->weight = $weight;
    }

    public function getShippingCost(): float {
        return $this->weight * $this->shippingRate * $this->quantity;
    }

    public function calculateTotal(): float {
        return ($this->price * $this->quantity) + $this->getShippingCost();
    }

    public function getTotalWithShipping(): float {
        return $this->calculateTotal();
    }

    public function toApi(): void {
        header('Content-Type: application/json');
        echo json_encode([
            'type' => 'physical',
            'name' => $this->name,
            'unit_price' => $this->price,
            'quantity' => $this->quantity,
            'weight' => $this->weight,
            'shipping_cost' => $this->getShippingCost(),
            'total' => $this->calculateTotal()
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
}
