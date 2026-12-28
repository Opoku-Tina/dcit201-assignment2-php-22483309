<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 3: Polymorphism

class MobileMoney implements PaymentMethod {
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }

    public function getName(): string {
        return $this->network->value . " Mobile Money";
    }

    public function getFee(float $amount): float {
        return $amount * 0.01;
    }
}