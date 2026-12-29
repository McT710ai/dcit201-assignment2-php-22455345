<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 3 - Polymorphism (test program)
 */

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';


function checkout(PaymentMethod $method, float $amount): string
{
  $fee = $method->getFee($amount);
  $total = $amount + $fee;

  return sprintf(
    "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
    $amount,
    $method->getName(),
    $fee,
    $total
  );
}

echo "=== Q3: Polymorphism — Checkout Payment Methods ===\n\n";

// ---------- 1. One of each payment method in an array ----------
$methods = [
  new MobileMoney(Network::MTN, '0244123456'),
  new CardPayment('4111 1111 1111 1234'),
  new CashPayment(),
  new BankTransfer('GCB Bank'),
];

// ---------- 2. Call checkout() on each for GHS 200 ----------
$amount = 200.00;
$totalFees = 0.0;

echo "-- checkout() for GHS {$amount} --\n";
foreach ($methods as $method) {
  echo checkout($method, $amount) . "\n";
  $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n\n";

// ---------- 3. Failure cases ----------
echo "-- Failure cases --\n";

// Mobile money phone number too short
try {
  new MobileMoney(Network::Telecel, '02441234');
} catch (InvalidArgumentException $e) {
  echo "FAIL (short phone): " . $e->getMessage() . "\n";
}

// Mobile money phone number does not start with 0
try {
  new MobileMoney(Network::AirtelTigo, '2441234567');
} catch (InvalidArgumentException $e) {
  echo "FAIL (no leading 0): " . $e->getMessage() . "\n";
}

// Mobile money phone number contains letters
try {
  new MobileMoney(Network::MTN, '0244ABC456');
} catch (InvalidArgumentException $e) {
  echo "FAIL (letters in phone): " . $e->getMessage() . "\n";
}

// Card number too short
try {
  new CardPayment('123456');
} catch (InvalidArgumentException $e) {
  echo "FAIL (short card): " . $e->getMessage() . "\n";
}

// Empty bank name
try {
  new BankTransfer('   ');
} catch (InvalidArgumentException $e) {
  echo "FAIL (empty bank): " . $e->getMessage() . "\n";
}

// ---------- 4. Proof that checkout() does not branch on class ----------
echo "\n-- Proof of polymorphism --\n";
echo "The checkout() function body above contains no if, switch or instanceof.\n";
echo "It calls \$method->getName() and \$method->getFee() on the interface only.\n";
echo "Each object supplies its own implementation, so the same call gives a different result.\n";