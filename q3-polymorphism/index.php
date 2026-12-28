<?php
declare(strict_types=1);
/*
 * Name: Ernestina Opoku
 * Student ID: 22483309
 * Question 3: Polymorphism (Checkout Payment Methods)
 */

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits starting with 0, got: '$phone'"
            );
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' .
               substr($this->phone, -4) . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber) {}

    public function getName(): string
    {
        return 'Card ****' . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName) {}

    public function getName(): string
    {
        return 'Bank Transfer - ' . $this->bankName;
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        '%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

// ------------------------- TEST PROGRAM -------------------------
echo "=== Q3: Polymorphism ===\n";

$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$feeTotal = 0.0;

foreach ($methods as $m) {
    echo checkout($m, $amount) . "\n";
    $feeTotal += $m->getFee($amount);
}
echo sprintf("Total of all fees: GHS %.2f\n\n", $feeTotal);

try {
    new MobileMoney(Network::Telecel, '244123456');
} catch (InvalidArgumentException $e) {
    echo 'Bad phone rejected: ' . $e->getMessage() . "\n";
}
try {
    new MobileMoney(Network::AirtelTigo, '024412345');
} catch (InvalidArgumentException $e) {
    echo 'Short phone rejected: ' . $e->getMessage() . "\n";
}