<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 4: Abstraction

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on " . $date;
    }
}