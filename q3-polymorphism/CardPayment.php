<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 3 - Polymorphism (CardPayment)
 */

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
  private string $cardNumber;

  public function __construct(string $cardNumber)
  {
    $digits = preg_replace('/\s+/', '', $cardNumber);
    if ($digits === null || !preg_match('/^\d{13,19}$/', $digits)) {
      throw new InvalidArgumentException(
        "Card number must be 13-19 digits."
      );
    }
    $this->cardNumber = $digits;
  }

  public function getName(): string
  {
    return "Card ****" . substr($this->cardNumber, -4);
  }

  public function getFee(float $amount): float
  {
    return round($amount * 0.025, 2);
  }
}