# dcit201-assignment2-php-22455345
**Full name:** Gustav Tetteh Mac-Tetteh
**Student ID:** 22455345
https://github.com/McT710ai/dcit201-assignment2-php-22455345
## How to run each question

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```
## Q1 – Encapsulation (StudentRecord)
### Output
```
=== Q1: Encapsulation — StudentRecord ===

Created: ID=12345678, name='Ama Mensah'
(name was trimmed on construction)

addScore(DCIT 201, 88) -> true
addScore(DCIT 202, 76.5) -> true
addScore(MATH 101, 64) -> true
addScore(PHYS 105, 49) -> true
addScore(ENGL 110, 30) -> true

Course count: 5
Average: 61.5

-- Rejected additions --
score > 100  -> false
score < 0    -> false
duplicate    -> false
bad code 'dcit 201' -> false
bad code 'DCIT201' -> false
bad code 'DCIT 20' -> false
bad code 'DCI 201' -> false
bad code 'DCIT 20A' -> false

Course count after rejections: 5 (unchanged)

-- Grades --
DCIT 201 -> A
DCIT 202 -> B+
MATH 101 -> C
PHYS 105 -> E
ENGL 110 -> F
CHEM 999 -> N/A
(CHEM 999 was never added, so grade is N/A)

getScore('CHEM 999') -> NULL

-- Exception tests --
FAIL (empty name): Name cannot be empty.
FAIL (empty name in constructor): Name cannot be empty.
FAIL (bad ID): Student ID must be exactly 8 digits, got: '1234'.

-- Encapsulation proof: private $scores --
FAIL as expected: Cannot access private property StudentRecord::$scores

-- Encapsulation proof: readonly $studentId --
FAIL as expected: Cannot modify readonly property StudentRecord::$studentId

ID is still readable: 12345678

Empty record average: 0 (expected 0)
Empty record count: 0
```
## Q2 - Inheritance (Campus Shop Products)
### Output
```
=== Q2: Inheritance — Campus Shop Products ===

-- Summaries --
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-01-31
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2025-06-01
LED TV 43" (EL-010) - GHS 3500.00 | Warranty: 24 months
Samsung Galaxy A15 (EL-011) - GHS 2200.00 | Warranty: 12 months | Storage: 128 GB

-- isExpired('2025-06-15') --
Rice (expires ...) -> not expired
Milk (expires 2025-06-01) -> EXPIRED

-- Discount on the phone --
Before discount: Samsung Galaxy A15 (EL-011) - GHS 2200.00 | Warranty: 12 months | Storage: 128 GB
Price before: 2200
After 10% discount: Samsung Galaxy A15 (EL-011) - GHS 1980.00 | Warranty: 12 months | Storage: 128 GB
Price after: 1980

-- Inheritance chain checks --
phone instanceof SmartPhone:      true
phone instanceof ElectronicItem: true
phone instanceof Product:        true
get_parent_class(SmartPhone):    ElectronicItem
get_parent_class(ElectronicItem):Product
get_parent_class(Product):       false

-- Failure cases --
FAIL (bad expiry format): Expiry date must be in Y-m-d format.
FAIL (impossible date): Expiry date is not a real date.
FAIL (negative price): Price cannot be negative.
FAIL (discount > 100): Discount percent must be between 0 and 100.

-- final getSku() cannot be overridden --
getSku() works on all: rice=FD-001, tv=EL-010, phone=EL-011
See FoodItemWithBadOverride.php for the compile-time error.
```


### Question 1 - Encapsulation
### `private` vs `readonly` — they answer different questions

`private` controls **visibility**: *who* can reach the property.
`readonly` controls **mutability**: *whether the property can be reassigned after
initialisation*.

- `private` says "only code inside this class may read or write it."
  It says nothing about whether the value can later change — a private property
  can be reassigned freely by the class's own methods.
- `readonly` says "this property may be assigned exactly once (during
  construction) and never again." It says nothing about who may read it — a
  readonly property can still be `public`, so everyone can read it.

They are orthogonal: you can have `public readonly`, `private readonly`,
`public` (mutable), or `private` (mutable). Each combination expresses a
different intent.

### Why `$studentId` is `public readonly`

- **`public`** — the student ID is an identifier the faculty office and any
  caller legitimately needs to *read* (to print a record, look it up, reference
  it in a report). Hiding it behind a getter would add no safety: the value is
  not sensitive, and reading it has no side effects.
- **`readonly`** — the ID is the record's identity. It is assigned once in the
  constructor and must never change; a student record with a mutable ID is a
  data-integrity bug. `readonly` enforces that at the language level, so any
  attempt to reassign it (`$record->studentId = '99999999'`) throws an `Error`
  rather than silently corrupting the record.

So `public readonly` = "everyone may read it, nobody may change it."

** Why `$scores` is `private`

- **`private`** — the scores array is the record's internal state, and the
  class has invariants that must hold over it: every key is a valid course code,
  every value is in 0–100, and no course appears twice. If the array were
  public, external code could do `$record->scores['DCIT 201'] = 999;` or
  `$record->scores['bad code'] = 50;` and bypass every check in `addScore()`.
  The invariants would be broken and `getAverage()` / `getGrade()` would return
  nonsense.
- **Not `readonly`** — the scores must change over time as marks are added. The
  array itself cannot be `readonly` (and even if it were, PHP would still allow
  mutating the array's contents), so `private` is the right tool: it forces all
  changes through `addScore()`, which is where the validation lives.

The rule of thumb: **expose behaviour, not state.** `addScore()` is the public
behaviour; `$scores` is the state that behaviour protects.

### Question 2 — Inheritance

#### Why `SmartPhone` can use `$this->name` but not `$this->sku`

`$name` is declared `protected` in `Product`. `protected` means the property is
visible to the class that declares it **and to every subclass**, no matter how
deep the chain is. `SmartPhone` extends `ElectronicItem` extends `Product`, so
`$this->name` is reachable inside `SmartPhone` (and inside `ElectronicItem` and
`FoodItem`) and can be read or written by those classes.

`$sku` is declared `private` in `Product`. `private` means the property is
visible **only inside the class that declares it** — not to subclasses. So
`SmartPhone` inherits the `getSku()` method (which is public), but the `$sku`
property itself is invisible to `SmartPhone`: writing `$this->sku` inside
`SmartPhone` produces a fatal error ("Cannot access private property
Product::$sku"). The only sanctioned way to read it is through the inherited
`getSku()` method. This is intentional encapsulation: the SKU is an internal
detail of `Product`, and subclasses should not be able to poke at it directly —
they must go through the accessor, which is `final` so its behaviour cannot be
changed.

#### Trying to override `getSku()` in `FoodItem`

I created `FoodItemWithBadOverride.php`, a subclass of `FoodItem` that declares
its own `getSku()`. Running it produces:
PHP Fatal error: Cannot override final method Product::getSku()
in C:\Users\MR Nii\Desktop\q2-inheritance\FoodItemWithBadOverride.php on line 19



## AI usage
I used AI to explain the difference between `private` and
`readonly`, and to understand the `Cannot access private property` /
`Cannot modify readonly property` error messages. All code was written by me.
