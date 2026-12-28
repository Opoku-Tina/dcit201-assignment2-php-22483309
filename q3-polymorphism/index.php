<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 3: Polymorphism Test

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

echo "=== Checkout for GHS 200 ===\n";
$totalFees = 0.0;
foreach ($methods as $m) {
    echo checkout($m, 200.0) . "\n";
    $totalFees += $m->getFee(200.0);
}
echo sprintf("\nTotal of all fees: GHS %.2f\n", $totalFees);

echo "\n=== Invalid phone number ===\n";
try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}