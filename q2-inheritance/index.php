<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 2 - Inheritance (test program)
 */

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Q2: Inheritance — Campus Shop Products ===\n\n";

$today = '2025-06-15';

// ---------- 1. Create objects ----------
$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-01-31');
$milk = new FoodItem('Fresh Milk 1L', 18.50, 'FD-002', '2025-06-01');
$tv = new ElectronicItem('LED TV 43"', 3500.00, 'EL-010', 24);
$phone = new SmartPhone('Samsung Galaxy A15', 2200.00, 'EL-011', 12, 128);

// ---------- 2. Print each summary ----------
echo "-- Summaries --\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

// ---------- 3. isExpired() on both food items ----------
echo "-- isExpired('{$today}') --\n";
echo "Rice (expires {$rice->getSummary()}) -> "
  . ($rice->isExpired($today) ? 'EXPIRED' : 'not expired') . "\n";
echo "Milk (expires 2025-06-01) -> "
  . ($milk->isExpired($today) ? 'EXPIRED' : 'not expired') . "\n\n";

// ---------- 4. Discount on the phone ----------
echo "-- Discount on the phone --\n";
echo "Before discount: " . $phone->getSummary() . "\n";
echo "Price before: " . $phone->getPrice() . "\n";
$phone->applyDiscount(10.0);
echo "After 10% discount: " . $phone->getSummary() . "\n";
echo "Price after: " . $phone->getPrice() . "\n\n";

// ---------- 5. instanceof and get_parent_class() ----------
echo "-- Inheritance chain checks --\n";
echo "phone instanceof SmartPhone:      " . var_export($phone instanceof SmartPhone, true) . "\n";
echo "phone instanceof ElectronicItem: " . var_export($phone instanceof ElectronicItem, true) . "\n";
echo "phone instanceof Product:        " . var_export($phone instanceof Product, true) . "\n";
echo "get_parent_class(SmartPhone):    " . get_parent_class(SmartPhone::class) . "\n";
echo "get_parent_class(ElectronicItem):" . get_parent_class(ElectronicItem::class) . "\n";
echo "get_parent_class(Product):       " . var_export(get_parent_class(Product::class), true) . "\n\n";

// ---------- 6. Failure cases ----------
echo "-- Failure cases --\n";

// Bad expiry format
try {
  new FoodItem('Bad Date', 10.0, 'FD-003', '31/01/2026');
} catch (InvalidArgumentException $e) {
  echo "FAIL (bad expiry format): " . $e->getMessage() . "\n";
}

// Impossible date
try {
  new FoodItem('Impossible', 10.0, 'FD-004', '2026-02-30');
} catch (InvalidArgumentException $e) {
  echo "FAIL (impossible date): " . $e->getMessage() . "\n";
}

// Negative price
try {
  new ElectronicItem('Negative', -5.0, 'EL-012', 12);
} catch (InvalidArgumentException $e) {
  echo "FAIL (negative price): " . $e->getMessage() . "\n";
}

// Invalid discount
try {
  $phone->applyDiscount(150.0);
} catch (InvalidArgumentException $e) {
  echo "FAIL (discount > 100): " . $e->getMessage() . "\n";
}

// ---------- 7. getSku() is final -> cannot be overridden ----------
echo "\n-- final getSku() cannot be overridden --\n";
echo "getSku() works on all: rice={$rice->getSku()}, tv={$tv->getSku()}, phone={$phone->getSku()}\n";
echo "See FoodItemWithBadOverride.php for the compile-time error.\n";