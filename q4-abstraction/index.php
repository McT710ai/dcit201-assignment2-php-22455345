<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (test program)
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

/*
 * Saves an export to output/<basename>.<extension> and returns the path.
 * Creates the output folder if it does not exist.
 */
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

echo "=== Q4: Abstraction — Report Exporters ===\n\n";

// ---------- 1. At least three rows of student scores ----------
$rows = [
  ['StudentID' => '22455345', 'Name' => 'Gustav Tetteh Mac-Tetteh', 'Quiz' => 18, 'Lab' => 45, 'Exam' => 62],
  ['StudentID' => '22455346', 'Name' => 'Ama Mensah', 'Quiz' => 20, 'Lab' => 48, 'Exam' => 70],
  ['StudentID' => '22455347', 'Name' => 'Kofi Boateng', 'Quiz' => 15, 'Lab' => 40, 'Exam' => 55],
  ['StudentID' => '22455348', 'Name' => 'Efua Owusu', 'Quiz' => 12, 'Lab' => 38, 'Exam' => 48],
];

$date = '2025-06-15';

// ---------- 2. Export with both exporters ----------
$csv = new CsvExporter('DCIT 201 Lab Scores', $date);
$md = new MarkdownExporter('DCIT 201 Lab Scores', $date);

echo "-- CSV export --\n";
echo $csv->export($rows) . "\n";

echo "-- Markdown export --\n";
echo $md->export($rows) . "\n";

// ---------- 3. Save both files ----------
$csvPath = saveReport($csv, $rows, 'lab-scores');
$mdPath = saveReport($md, $rows, 'lab-scores');

echo "-- Saved files --\n";
echo "CSV:      {$csvPath}\n";
echo "Markdown: {$mdPath}\n\n";

// ---------- 4. Failure cases ----------
echo "-- Failure cases --\n";

// Abstract class cannot be instantiated.
try {
  new ReportExporter('Title', $date);
} catch (Error $e) {
  echo "FAIL (abstract class): " . $e->getMessage() . "\n";
}

// Empty report.
try {
  $csv->export([]);
} catch (InvalidArgumentException $e) {
  echo "FAIL (empty report): " . $e->getMessage() . "\n";
}

// Empty title.
try {
  new CsvExporter('   ', $date);
} catch (InvalidArgumentException $e) {
  echo "FAIL (empty title): " . $e->getMessage() . "\n";
}

// Empty date.
try {
  new MarkdownExporter('Title', '');
} catch (InvalidArgumentException $e) {
  echo "FAIL (empty date): " . $e->getMessage() . "\n";
}