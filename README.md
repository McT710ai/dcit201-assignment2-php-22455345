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
## Q3 - Polymorphism (Checkout Payment Methods)
### Output
```
=== Q3: Polymorphism — Checkout Payment Methods ===

-- checkout() for GHS 200 --
Amount: GHS 200.00 | Method: Mobile Money (MTN ****3456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ****1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

-- Failure cases --
FAIL (short phone): Phone number must be 10 digits starting with 0, got: '02441234'.
FAIL (no leading 0): Phone number must be 10 digits starting with 0, got: '2441234567'.
FAIL (letters in phone): Phone number must be 10 digits starting with 0, got: '0244ABC456'.
FAIL (short card): Card number must be 13-19 digits.
FAIL (empty bank): Bank name cannot be empty.

-- Proof of polymorphism --
The checkout() function body above contains no if, switch or instanceof.
It calls $method->getName() and $method->getFee() on the interface only.
Each object supplies its own implementation, so the same call gives a different result.
```
## Q4 - Abstraction (Report Exporters)
### Output
```
=== Q4: Abstraction — Report Exporters ===

-- CSV export --
StudentID,Name,Quiz,Lab,Exam
22455345,Gustav Tetteh Mac-Tetteh,18,45,62
22455346,Ama Mensah,20,48,70
22455347,Kofi Boateng,15,40,55
22455348,Efua Owusu,12,38,48
Records: 4 | Generated on 2025-06-15

-- Markdown export --
# DCIT 201 Lab Scores

| StudentID | Name | Quiz | Lab | Exam |
| --- | --- | --- | --- | --- |
| 22455345 | Gustav Tetteh Mac-Tetteh | 18 | 45 | 62 |
| 22455346 | Ama Mensah | 20 | 48 | 70 |
| 22455347 | Kofi Boateng | 15 | 40 | 55 |
| 22455348 | Efua Owusu | 12 | 38 | 48 |
Records: 4 | Generated on 2025-06-15

-- Saved files --
CSV:      .../q4-abstraction/output/lab-scores.csv
Markdown: .../q4-abstraction/output/lab-scores.md

-- Failure cases --
FAIL (abstract class): Cannot instantiate abstract class ReportExporter
FAIL (empty report): Cannot export an empty report.
FAIL (empty title): Report title cannot be empty.
FAIL (empty date): Report date cannot be empty.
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

### Question 3 — Polymorphism

#### How `checkout()` gives a different result for each object although its code never changes

`checkout(PaymentMethod $method, float $amount)` only knows the type
`PaymentMethod`, which is an interface. An interface is a contract: it promises
that whatever object is passed in has a `getName()` method and a `getFee()`
method. The function calls `$method->getName()` and `$method->getFee($amount)`
and never asks "which class is this?" — there is no `if`, no `switch`, and no
`instanceof` anywhere in the function.

The different result comes from **dynamic dispatch**. When PHP executes
`$method->getFee($amount)`, it looks at the *actual object* behind the variable
at run time and calls that object's own implementation of `getFee()`:

- for a `MobileMoney` object it runs the 1% calculation;
- for a `CardPayment` object it runs the 2.5% calculation;
- for a `CashPayment` object it returns `0.0`;
- for a `BankTransfer` object it returns the flat `3.50`.

The `checkout()` code is identical in every case; the behaviour is chosen by the
object, not by the caller. That is polymorphism: one call site, many behaviours.
The same applies to `getName()` — each class builds its own display name
(network + last 4 digits, card last 4 digits, "Cash", bank name) and
`checkout()` just prints whatever it receives.

#### What to add, and what not to change, to support a gift voucher

To add a `GiftVoucher` payment type I would need to:

- **Add** one new class, e.g. `GiftVoucher implements PaymentMethod`, with its
  own `getName()` (for example `"Gift Voucher (GV-1234)"`) and its own
  `getFee()` (for example a flat GHS 1.00, or 0%). Any validation the voucher
  needs (code format, remaining balance) goes in that class's constructor.

I would **not** need to change:

- the `PaymentMethod` interface — it already has exactly the two methods the
  new class must provide;
- the `checkout()` function — it already accepts any `PaymentMethod`, so it
  works with `GiftVoucher` without a single line being edited;
- any of the existing classes (`MobileMoney`, `CardPayment`, `CashPayment`,
  `BankTransfer`) — they are unaffected;
- the loop in `index.php` that builds the array of methods — I only add
  `new GiftVoucher(...)` to the array.

That is the point of programming to an interface: **adding** a new type is a
matter of writing one new class, and **nothing existing has to change**. This is
the open/closed principle — open for extension, closed for modification.


### Question 4 — Abstraction

#### Why `export()` is `final` while `formatHeader()` and `formatRow()` are `abstract`

`export()` implements the **fixed algorithm** every exporter must follow:
take the first row's keys as the column header, format one line per row, then
add a footer with the record count and timestamp. That sequence is the same for
CSV, Markdown, and any future exporter, so it must not be rewritten. Making it
`final` guarantees no subclass can change the order of the steps or skip the
footer. If a subclass could override `export()`, one exporter could quietly
produce a different structure and callers could no longer trust that
"exporting a report" means the same thing everywhere.

`formatHeader()` and `formatRow()` are `abstract` because the *formatting* is
the one thing that genuinely differs between exporters: CSV joins values with
commas, Markdown builds a table with pipes and a divider row. There is no
sensible default that works for both, so the base class does not provide one.
Declaring them `abstract` forces every concrete exporter to supply its own
formatting — the compiler will refuse to create a `CsvExporter` or
`MarkdownExporter` that forgets to implement them.

This split is the Template Method pattern: the base class owns the invariant
skeleton (`export()`), and the subclasses fill in the variable pieces
(`formatHeader()`, `formatRow()`). `final` protects the skeleton; `abstract`
demands the pieces.

#### The roles of the interface, the abstract class and the trait

- **Interface `Exportable`** — the *contract* between the caller and any
  exporter. It says only "an exportable thing can `export(array $rows): string`
  and can report `getFileExtension(): string`." `saveReport(Exportable $e, ...)`
  depends on this contract alone, so it works with `CsvExporter`,
  `MarkdownExporter`, or any future exporter without knowing their class. The
  interface is what makes the function polymorphic.

- **Abstract class `ReportExporter`** — the *shared skeleton*. It implements
  `Exportable` once, stores the `title` and `date` that every report needs,
  implements the fixed `export()` algorithm, and provides the concrete
  `formatFooter()` that all exporters share. It also declares the two
  `abstract` formatting methods that subclasses must fill in. An abstract class
  is the right tool here because the exporters share both *state*
  (`$title`, `$date`) and *behaviour* (`export()`, `formatFooter()`), which an
  interface cannot carry.

- **Trait `Timestampable`** — a *reusable behaviour fragment*. `stamp(string
  $date): string` is a small, self-contained helper that has nothing to do with
  the exporter hierarchy in particular. Putting it in a trait lets
  `ReportExporter` (and any other class that wants it) use the method without
  forcing an inheritance relationship. The trait is mixed into
  `ReportExporter` with `use Timestampable;`, and `formatFooter()` calls
  `$this->stamp($this->date)`. Traits give horizontal reuse (a method shared
  across unrelated classes) whereas inheritance gives vertical reuse (a subclass
  specialising a parent). `Timestampable` is a good fit for a trait because it
  is a single method, carries no state, and could be needed by classes outside
  the `ReportExporter` family.

In short: the **interface** defines what a caller may rely on; the **abstract
class** defines what every exporter has in common and what each must supply;
the **trait** supplies a small helper that is orthogonal to both.



## AI usage
I used AI to explain the README questions. All code was written by me.
