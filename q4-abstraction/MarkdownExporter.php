<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (MarkdownExporter)
 */

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
  protected function formatHeader(array $columns): string
  {
    $heading = "# {$this->title}\n\n";
    $line = '| ' . implode(' | ', $columns) . ' |';
    $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
    return $heading . $line . "\n" . $divider;
  }

  protected function formatRow(array $row): string
  {
    return '| ' . implode(' | ', array_values($row)) . ' |';
  }

  public function getFileExtension(): string
  {
    return 'md';
  }
}