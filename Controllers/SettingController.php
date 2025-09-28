<?php
class Settings {
    private static ?Settings $instance = null;
    private float $vat = 0.15;
    private float $shippingCost = 10.0;

    private function __construct() {}

    public static function getInstance(): Settings {
        if (self::$instance === null) {
            self::$instance = new Settings();
        }
        return self::$instance;
    }

    public function getVat(): float {
        return $this->vat;
    }

    public function getShippingCost(): float {
        return $this->shippingCost;
    }
}
?>
