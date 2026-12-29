<?php
declare(strict_types=1);

// Name: Ernestina Opoku
// Student ID: 22483309
// Question 1: Encapsulation Test

require_once 'StudentRecord.php';

$record = new StudentRecord("22483309", "Ernestina Opoku");

echo "=== Valid scores ===\n";
var_dump($record->addScore("DCIT 201", 85));
var_dump($record->addScore("DCIT 203", 72));
var_dump($record->addScore("DCIT 205", 58));

echo "\n=== Rejected scores ===\n";
echo "Score above 100: ";
var_dump($record->addScore("DCIT 207", 105));
echo "Duplicate: ";
var_dump($record->addScore("DCIT 201", 90));
echo "Bad course code: ";
var_dump($record->addScore("dcit 201", 70));
echo "Bad format (no space): ";
var_dump($record->addScore("DCIT201", 70));

echo "\n=== Average and count ===\n";
echo "Count: " . $record->getCourseCount() . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";

echo "\n=== Grades ===\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 205: " . $record->getGrade("DCIT 205") . "\n";
echo "DCIT 299: " . $record->getGrade("DCIT 299") . "\n";

echo "\n=== Empty name rejected ===\n";
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n=== Private scores cannot be accessed ===\n";
try {
    $x = $record->scores;
    echo "Not accessible: value is " . var_export($x, true) . "\n";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n=== Readonly studentId cannot be changed ===\n";
try {
    $record->studentId = "11111111";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\n=== Invalid ID in constructor ===\n";
try {
    new StudentRecord("12345", "Bad ID");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}