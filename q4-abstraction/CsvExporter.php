<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 4: Abstraction

class CsvExporter extends ReportExporter {
    protected function formatHeader(array $columns): string {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string {
        return implode(",", array_values($row));
    }

    public function getFileExtension(): string {
        return "csv";
    }
}