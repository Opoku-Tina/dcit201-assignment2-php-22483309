<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 4: Abstraction

function saveReport(Exportable $e, array $rows, string $basename): string {
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }
    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}