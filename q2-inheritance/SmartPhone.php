<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 2 - Inheritance (SmartPhone)
 */

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
  private int $storageGb;

  public function __construct(
    string $name,
    float $price,
    string $sku,
    int $warrantyMonths,
    int $storageGb
  ) {
    parent::__construct($name, $price, $sku, $warrantyMonths);

    if ($storageGb <= 0) {
      throw new InvalidArgumentException("Storage must be positive.");
    }
    $this->storageGb = $storageGb;
  }

  public function getStorageGb(): int
  {
    return $this->storageGb;
  }

  public function getSummary(): string
  {
    return parent::getSummary() . " | Storage: {$this->storageGb} GB";
  }
}