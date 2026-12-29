<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 3 - Polymorphism (BankTransfer)
 */

require_once __DIR__ . '/PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
  private string $bankName;

  public function __construct(string $bankName)
  {
    if (trim($bankName) === '') {
      throw new InvalidArgumentException("Bank name cannot be empty.");
    }
    $this->bankName = trim($bankName);
  }

  public function getName(): string
  {
    return "Bank Transfer ({$this->bankName})";
  }

  public function getFee(float $amount): float
  {
    return 3.50;
  }
}