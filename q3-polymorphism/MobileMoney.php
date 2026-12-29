<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 3 - Polymorphism (MobileMoney)
 */

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
  public function __construct(
    private Network $network,
    private string $phone
  ) {
    // 10 digits, first digit 0.
    if (!preg_match('/^0\d{9}$/', $phone)) {
      throw new InvalidArgumentException(
        "Phone number must be 10 digits starting with 0, got: '{$phone}'."
      );
    }
  }

  public function getName(): string
  {
    $last4 = substr($this->phone, -4);
    return "Mobile Money ({$this->network->value} ****{$last4})";
  }

  public function getFee(float $amount): float
  {
    return round($amount * 0.01, 2);   // 1%
  }
}