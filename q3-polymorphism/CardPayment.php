<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 3: Polymorphism

class CardPayment implements PaymentMethod {
    public function __construct(
        private string $cardNumber
    ) {}

    public function getName(): string {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}