<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 2: Inheritance Test

require_once 'Product.php';
require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$foodExpired = new FoodItem("Milk 1L", 15.00, "FD-001", "2026-12-20");
$foodFresh   = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-06-30");
$electronic  = new ElectronicItem("Blender", 450.00, "EL-001", 12);
$phone       = new SmartPhone("Tecno Camon 20", 2500.00, "EL-002", 24, 256);

echo "=== Product Summaries ===\n";
echo $foodExpired->getSummary() . "\n";
echo $foodFresh->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\n=== Expiry Check (today = 2026-12-26) ===\n";
var_dump($foodExpired->isExpired("2026-12-26"));
var_dump($foodFresh->isExpired("2026-12-26"));

echo "\n=== Apply 10% Discount to Phone ===\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n";

echo "\n=== instanceof and get_parent_class ===\n";
var_dump($phone instanceof Product);
echo get_parent_class($phone) . "\n";
echo get_parent_class(ElectronicItem::class) . "\n";
