<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 2 - Inheritance (Product base class)
 */

class Product
{

  public function __construct(
    protected string $name,
    protected float $price,
    private string $sku
  ) {
    if (trim($name) === '') {
      throw new InvalidArgumentException("Product name cannot be empty.");
    }
    if ($price < 0.0) {
      throw new InvalidArgumentException("Price cannot be negative.");
    }
    if (trim($sku) === '') {
      throw new InvalidArgumentException("SKU cannot be empty.");
    }
  }


  final public function getSku(): string
  {
    return $this->sku;
  }

  public function getPrice(): float
  {
    return $this->price;
  }

  public function getSummary(): string
  {
    return sprintf(
      "%s (%s) - GHS %.2f",
      $this->name,
      $this->sku,
      $this->price
    );
  }


  public function applyDiscount(float $percent): void
  {
    if ($percent < 0.0 || $percent > 100.0) {
      throw new InvalidArgumentException("Discount percent must be between 0 and 100.");
    }
    $this->price = round($this->price * (1 - $percent / 100), 2);
  }
}