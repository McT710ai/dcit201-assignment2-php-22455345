<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 2 - Inheritance (FoodItem)
 */

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
  private string $expiryDate; // Y-m-d

  public function __construct(
    string $name,
    float $price,
    string $sku,
    string $expiryDate
  ) {
    parent::__construct($name, $price, $sku);

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiryDate)) {
      throw new InvalidArgumentException("Expiry date must be in Y-m-d format.");
    }
    $d = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
    if ($d === false || $d->format('Y-m-d') !== $expiryDate) {
      throw new InvalidArgumentException("Expiry date is not a real date.");
    }
    $this->expiryDate = $expiryDate;
  }

  public function isExpired(string $today): bool
  {

    return $today > $this->expiryDate;
  }

  public function getSummary(): string
  {
    return parent::getSummary() . " | Expires: {$this->expiryDate}";
  }
}