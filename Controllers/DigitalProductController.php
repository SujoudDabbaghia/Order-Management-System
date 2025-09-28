<?php
class DigitalProductController {
    public string $name;
    public float $price;   
    public int $quantity;
    public string $licenseType;

    public function __construct(string $name, float $price, int $quantity = 1, string $licenseType = "شخصي") {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = max(1, (int)$quantity);
        $this->licenseType = $licenseType;
    }

    public function calculateTotal(): float {
        return $this->price * $this->quantity;
    }

    public function getDownloadInfo(): string {
        return "{$this->name} - ترخيص: {$this->licenseType}";
    }

    public function toApi(): void {
        header('Content-Type: application/json');
        echo json_encode([
            'type' => 'digital',
            'name' => $this->name,
            'unit_price' => $this->price,
            'quantity' => $this->quantity,
            'total' => $this->calculateTotal(),
            'licenseType' => $this->licenseType,
            'downloadInfo' => $this->getDownloadInfo()
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
