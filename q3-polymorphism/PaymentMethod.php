<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 3: Polymorphism

interface PaymentMethod {
    public function getName(): string;
    public function getFee(float $amount): float;
}