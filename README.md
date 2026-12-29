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

### In your README (Q1)
** `private` vs `readonly` — they answer different questions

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

** Why `$studentId` is `public readonly`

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

## AI usage
I used AI to explain the difference between `private` and
`readonly`, and to understand the `Cannot access private property` /
`Cannot modify readonly property` error messages. All code was written by me.
