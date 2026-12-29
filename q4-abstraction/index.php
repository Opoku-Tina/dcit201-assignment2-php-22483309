<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 4: Abstraction Test

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['student_id' => '22483309', 'name' => 'Ernestina Opoku', 'score' => 85],
    ['student_id' => '22483310', 'name' => 'Kofi Boateng', 'score' => 72],
    ['student_id' => '22483311', 'name' => 'Ama Mensah', 'score' => 58]
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-26");
$md  = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-26");

echo "=== CSV Export ===\n";
echo $csv->export($rows) . "\n";

echo "\n=== Markdown Export ===\n";
echo $md->export($rows) . "\n";

echo "\n=== Save files ===\n";
echo "Saved: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab_scores") . "\n";

echo "\n=== Cannot instantiate abstract class ===\n";
try {
    new ReportExporter("Title", "2026-12-26");
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}