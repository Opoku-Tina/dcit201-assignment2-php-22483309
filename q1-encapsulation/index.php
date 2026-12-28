<?php
declare(strict_types=1);
/*
 * Name: Ernestina Opoku
 * Student ID: 22483309
 * Question 1: Encapsulation (Student Academic Record)
 */

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (preg_match('/^\d{8}$/', $studentId) !== 1) {
            throw new InvalidArgumentException(
                "Student ID must be exactly 8 digits, got: '$studentId'"
            );
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (preg_match('/^[A-Z]{4} \d{3}$/', $courseCode) !== 1) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default      => 'F',
        };
    }
}

// ------------------------- TEST PROGRAM -------------------------
echo "=== Q1: Encapsulation ===\n";

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Name after trim: '{$record->getName()}'\n";
echo "Student ID: {$record->studentId}\n\n";

var_dump($record->addScore('DCIT 201', 85));
var_dump($record->addScore('DCIT 202', 72));
var_dump($record->addScore('DCIT 203', 49));

var_dump($record->addScore('DCIT 204', 105));
var_dump($record->addScore('DCIT 201', 60));
var_dump($record->addScore('dcit 201', 60));
var_dump($record->addScore('DCIT201', 60));

echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "Grade DCIT 201: {$record->getGrade('DCIT 201')}\n";
echo "Grade DCIT 203: {$record->getGrade('DCIT 203')}\n";
echo "Grade DCIT 999 (not added): {$record->getGrade('DCIT 999')}\n\n";

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name rejected: ' . $e->getMessage() . "\n";
}

try {
    new StudentRecord('1234', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID rejected: ' . $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo 'Private scores blocked: ' . $e->getMessage() . "\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo 'Readonly studentId blocked: ' . $e->getMessage() . "\n";
}

$empty = new StudentRecord('00000001', 'Empty Student');
echo "Empty record average: {$empty->getAverage()}\n";