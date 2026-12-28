<?php
declare(strict_types=1);
/*
 * Name: Ernestina Opoku
 * Student ID: 22483309
 * Question 4: Abstraction (Report Exporters)
 */

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return $count . ' record(s) | ' . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0) . "\n";
        }

        $columns = array_keys($rows[0]);
        $lines = [];
        $lines[] = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            fn($v) => str_contains((string)$v, ',') ? '"' . $v . '"' : (string)$v,
            $row
        ));
    }
}

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header  = '| ' . implode(' | ', $columns) . " |\n";
        $divider = '| ' . implode(' | ', array_map(fn() => '---', $columns)) . ' |';
        return '## ' . $this->title . "\n\n" . $header . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', $row) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

// ------------------------- TEST PROGRAM -------------------------
echo "=== Q4: Abstraction ===\n";

$rows = [
    ['student_id' => '12345678', 'name' => 'Ama Mensah', 'lab_score' => 85],
    ['student_id' => '12345679', 'name' => 'Kofi Boateng', 'lab_score' => 72],
    ['student_id' => '12345680', 'name' => 'Adjoa Asante', 'lab_score' => 49],
];

$csv = new CsvExporter('DCIT 201 Lab Scores', '2026-11-20');
$md  = new MarkdownExporter('DCIT 201 Lab Scores', '2026-11-20');

echo "--- CSV ---\n" . $csv->export($rows) . "\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n";

$csvPath = saveReport($csv, $rows, 'lab_scores');
$mdPath  = saveReport($md,  $rows, 'lab_scores');
echo "Saved: $csvPath\n";
echo "Saved: $mdPath\n\n";

try {
    new ReportExporter('X', '2026-11-20');
} catch (Error $e) {
    echo 'Abstract class blocked: ' . $e->getMessage() . "\n";
}