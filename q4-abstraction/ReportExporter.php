<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 4 - Abstraction (ReportExporter abstract class)
 */

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
  use Timestampable;

  public function __construct(
    protected string $title,
    protected string $date
  ) {
    if (trim($title) === '') {
      throw new InvalidArgumentException("Report title cannot be empty.");
    }
    if (trim($date) === '') {
      throw new InvalidArgumentException("Report date cannot be empty.");
    }
  }

  public function getTitle(): string
  {
    return $this->title;
  }

  public function getDate(): string
  {
    return $this->date;
  }


  abstract protected function formatHeader(array $columns): string;

  abstract protected function formatRow(array $row): string;

  protected function formatFooter(int $count): string
  {
    return "Records: {$count} | " . $this->stamp($this->date);
  }


  final public function export(array $rows): string
  {
    if ($rows === []) {
      throw new InvalidArgumentException("Cannot export an empty report.");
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