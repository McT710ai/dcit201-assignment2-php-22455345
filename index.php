<?php
declare(strict_types=1);

/*
 * Name: Gustav Tetteh Mac-Tetteh
 * Student ID: 22455345
 * Question 1 - Encapsulation (test program)
 */

require __DIR__ . '/StudentRecord.php';

echo "=== Q1: Encapsulation — StudentRecord ===\n\n";

// ---------- 1. Create a record ----------
$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Created: ID={$record->studentId}, name='{$record->getName()}'\n";
echo "(name was trimmed on construction)\n\n";

// ---------- 2. Valid scores ----------
$valid = [
    ['DCIT 201', 88.0],
    ['DCIT 202', 76.5],
    ['MATH 101', 64.0],
    ['PHYS 105', 49.0],
    ['ENGL 110', 30.0],
];
foreach ($valid as [$code, $mark]) {
    $ok = $record->addScore($code, $mark);
    echo "addScore({$code}, {$mark}) -> " . ($ok ? 'true' : 'false') . "\n";
}

echo "\nCourse count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n\n";

// ---------- 3. Rejections (all should return false) ----------
echo "-- Rejected additions --\n";

// Score above 100
$r = $record->addScore('DCIT 203', 100.5);
echo "score > 100  -> " . var_export($r, true) . "\n";

// Score below 0
$r = $record->addScore('DCIT 203', -1.0);
echo "score < 0    -> " . var_export($r, true) . "\n";

// Duplicate course
$r = $record->addScore('DCIT 201', 90.0);
echo "duplicate    -> " . var_export($r, true) . "\n";

// Badly formatted course codes
$badCodes = ['dcit 201', 'DCIT201', 'DCIT 20', 'DCI 201', 'DCIT 20A'];
foreach ($badCodes as $bad) {
    $r = $record->addScore($bad, 70.0);
    echo "bad code '{$bad}' -> " . var_export($r, true) . "\n";
}

echo "\nCourse count after rejections: {$record->getCourseCount()} (unchanged)\n\n";

// ---------- 4. Grades ----------
echo "-- Grades --\n";
foreach (['DCIT 201', 'DCIT 202', 'MATH 101', 'PHYS 105', 'ENGL 110', 'CHEM 999'] as $code) {
    printf("%s -> %s\n", $code, $record->getGrade($code));
}
echo "(CHEM 999 was never added, so grade is N/A)\n\n";

// ---------- 5. getScore on missing course ----------
echo "getScore('CHEM 999') -> " . var_export($record->getScore('CHEM 999'), true) . "\n\n";

// ---------- 6. Empty name is rejected ----------
echo "-- Exception tests --\n";
try {
    $record->setName('   ');
    echo "FAIL (empty name): name was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "PASS (empty name): " . $e->getMessage() . "\n";
}

// Empty name at construction is also rejected
try {
    new StudentRecord('87654321', '');
    echo "FAIL (empty name in constructor): name was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "PASS (empty name in constructor): " . $e->getMessage() . "\n";
}

// Invalid ID at construction
try {
    new StudentRecord('1234', 'Kofi');
    echo "FAIL (bad ID): invalid ID was accepted\n";
} catch (InvalidArgumentException $e) {
    echo "PASS (bad ID): " . $e->getMessage() . "\n";
}

// ---------- 7. $scores cannot be accessed from outside ----------
echo "\n-- Encapsulation proof: private \$scores --\n";
try {
    $leak = $record->scores;   // Not allowed: $scores is private
    echo "UNEXPECTED: got " . print_r($leak, true);
} catch (Error $e) {
    echo "PASS: " . $e->getMessage() . "\n";
}

// ---------- 8. $studentId cannot be changed ----------
echo "\n-- Encapsulation proof: readonly \$studentId --\n";
try {
    $record->studentId = '99999999';   // Not allowed: readonly
    echo "UNEXPECTED: ID changed to {$record->studentId}\n";
} catch (Error $e) {
    echo "PASS: " . $e->getMessage() . "\n";
}

// The ID can still be read because it is public.
echo "ID is still readable: {$record->studentId}\n";

// ---------- 9. Average with no scores ----------
$empty = new StudentRecord('11112222', 'Empty Student');
echo "\nEmpty record average: {$empty->getAverage()} (expected 0)\n";
echo "Empty record count: {$empty->getCourseCount()}\n";