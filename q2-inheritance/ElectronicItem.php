<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 2 - Inheritance (ElectronicItem)
 */

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
  protected int $warrantyMonths;

  public function __construct(
    string $name,
    float $price,
    string $sku,
    int $warrantyMonths
  ) {
    parent::__construct($name, $price, $sku);

    if ($warrantyMonths < 0) {
      throw new InvalidArgumentException("Warranty months cannot be negative.");
    }
    $this->warrantyMonths = $warrantyMonths;
  }

  public function getWarrantyMonths(): int
  {
    return $this->warrantyMonths;
  }

  public function getSummary(): string
  {
    return parent::getSummary() . " | Warranty: {$this->warrantyMonths} months";
  }
}