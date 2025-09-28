<?php
require_once __DIR__ . '/../Controllers/SettingController.php'; // المسار الصحيح

$settings = Settings::getInstance();

echo "VAT: " . ($settings->getVat() * 100) . "%<br>";
echo "Shipping Cost: $" . $settings->getShippingCost();
?>
