<?php
declare(strict_types=1);
/*
 * Name: Ernestina Opoku
 * Student ID: 22483309
 * Question 2: Inheritance (Campus Shop Products)
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be 0-100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . 'GB';
    }
}

// ------------------------- TEST PROGRAM -------------------------
echo "=== Q2: Inheritance ===\n";
$today = '2026-11-15';

$expired  = new FoodItem('Yoghurt 500ml', 15.00, 'FD-010', '2026-11-01');
$fresh    = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$tv       = new ElectronicItem('Samsung 43" TV', 3200.00, 'EL-002', 24);
$phone    = new SmartPhone('Tecno Camon 20', 2100.00, 'EL-003', 12, 256);

foreach ([$expired, $fresh, $tv, $phone] as $item) {
    echo $item->getSummary() . "\n";
}

echo 'Expired item expired? ' . var_export($expired->isExpired($today), true) . "\n";
echo 'Fresh item expired?   ' . var_export($fresh->isExpired($today), true) . "\n\n";

echo "Phone before discount: GHS {$phone->getPrice()}\n";
$phone->applyDiscount(10);
echo "Phone after 10% discount: GHS {$phone->getPrice()}\n";
echo $phone->getSummary() . "\n\n";

echo 'SmartPhone instanceof Product? ' . var_export($phone instanceof Product, true) . "\n";
echo 'SmartPhone instanceof ElectronicItem? ' . var_export($phone instanceof ElectronicItem, true) . "\n";
echo 'get_parent_class(SmartPhone): ' . get_parent_class(SmartPhone::class) . "\n";
echo 'get_parent_class(phone object): ' . get_parent_class($phone) . "\n";

try {
    echo $phone->sku;
} catch (Error $e) {
    echo 'Private sku blocked: ' . $e->getMessage() . "\n";
}