<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (CsvExporter)
 */

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
  protected function formatHeader(array $columns): string
  {
    return implode(',', $columns);
  }

  protected function formatRow(array $row): string
  {
    return implode(',', array_values($row));
  }

  public function getFileExtension(): string
  {
    return 'csv';
  }
}