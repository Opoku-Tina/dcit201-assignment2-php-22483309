<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 4: Abstraction

interface Exportable {
    public function export(array $rows): string;
    public function getFileExtension(): string;
}