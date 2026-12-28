# DCIT 201 Assignment 2 — OOP in PHP

- **Full name:** Ernestina Opoku
- **Student ID:** 22483309
- **Repository:** https://github.com/Opoku-Tina/dcit201-assignment2-php-22483309

## How to run

Each question is self-contained. From the repository root:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

PHP 8.1+ is required (for enums, readonly properties, constructor
promotion and `match`).

## Output of each question

### Q1 output

```
=== Q1: Encapsulation ===
Name after trim: 'Ama Mensah'
Student ID: 12345678

bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)
bool(false)
Course count: 3
Average: 68.67
Grade DCIT 201: A
Grade DCIT 203: E
Grade DCIT 999 (not added): N/A

Empty name rejected: Name cannot be empty.
Bad ID rejected: Student ID must be exactly 8 digits, got: '1234'
Private scores blocked: Cannot access private property StudentRecord::$scores
Readonly studentId blocked: Cannot modify readonly property StudentRecord::$studentId
Empty record average: 0

```

### Q2 output

```
=== Q2: Inheritance ===
Yoghurt 500ml (FD-010) - GHS 15.00 | Expires: 2026-11-01
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Samsung 43" TV (EL-002) - GHS 3200.00 | Warranty: 24 months
Tecno Camon 20 (EL-003) - GHS 2100.00 | Warranty: 12 months | Storage: 256GB
Expired item expired? true
Fresh item expired?   false

Phone before discount: GHS 2100
Phone after 10% discount: GHS 1890
Tecno Camon 20 (EL-003) - GHS 1890.00 | Warranty: 12 months | Storage: 256GB

SmartPhone instanceof Product? true
SmartPhone instanceof ElectronicItem? true
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(phone object): ElectronicItem

Warning: Undefined property: SmartPhone::$sku in C:\Users\hp\dcit201-assignment2-php-22483309\q2-inheritance\index.php on line 128
```

### Q3 output

```
=== Q3: Polymorphism ===
MTN Mobile Money (3456) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Card ****1234 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Bank Transfer - GCB Bank | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50
Total of all fees: GHS 10.50

Bad phone rejected: Phone number must be 10 digits starting with 0, got: '244123456'
Short phone rejected: Phone number must be 10 digits starting with 0, got: '024412345'

```

### Q4 output

```
=== Q4: Abstraction ===
--- CSV ---
student_id,name,lab_score
12345678,Ama Mensah,85
12345679,Kofi Boateng,72
12345680,Adjoa Asante,49
3 record(s) | Generated on 2026-11-20

--- Markdown ---
## DCIT 201 Lab Scores

| student_id | name | lab_score |
| --- | --- | --- |
| 12345678 | Ama Mensah | 85 |
| 12345679 | Kofi Boateng | 72 |
| 12345680 | Adjoa Asante | 49 |

3 record(s) | Generated on 2026-11-20

Saved: C:\Users\hp\dcit201-assignment2-php-22483309\q4-abstraction/output/lab_scores.csv
Saved: C:\Users\hp\dcit201-assignment2-php-22483309\q4-abstraction/output/lab_scores.md

Abstract class blocked: Cannot instantiate abstract class ReportExporter```

## Q1 — In your README

**Private vs readonly.**
`private` controls visibility: a private member can only be read or
written from inside the declaring class. `readonly` controls
mutability: a readonly property can be assigned exactly once (during
construction) and can never be reassigned afterwards, but its
visibility is separate.

`$studentId` is `public readonly` because the faculty office needs to
read a student's ID from outside (`$record->studentId`) but the ID must
never change once the record exists. `$scores` is `private` because
scores must only be read or changed through the validated `addScore()`
and `getScore()` methods — exposing the array directly would let
outside code insert invalid scores or overwrite the whole array and
bypass all the checks.

## Q2 — In your README

**Why SmartPhone can use `$this->name` but not `$this->sku`.**
`$name` is declared `protected` in `Product`, so every subclass
(including `SmartPhone`, through `ElectronicItem`) can access it
directly. `$sku` is declared `private` in `Product`, so it is only
visible inside `Product` itself — not in `FoodItem`, `ElectronicItem`,
`SmartPhone`, or anywhere else. Subclasses must go through the
`final public function getSku()` accessor instead.

**Trying to override `getSku()` in `FoodItem`:**

I added this to `FoodItem`:

```php
public function getSku(): string { return 'X'; }
```

and PHP reported:

```
Fatal error: Cannot override final method Product::getSku()
```

**Explanation.** `getSku()` is marked `final` in `Product`, which means
no subclass is allowed to redefine it. PHP stops at compile time with a
fatal error. This guarantees that every product — food, electronic or
smartphone — reports its SKU the same way, and that subclasses cannot
weaken or bypass the encapsulation of the private `$sku`.

## Q3 — In your README

**How `checkout()` gives a different result for each object without
changing its code.**
`checkout()` is typed against the `PaymentMethod` interface, not against
any concrete class. When it calls `$method->getName()` and
`$method->getFee($amount)`, PHP looks up the actual object's class at
runtime and runs that class's implementation. This is dynamic dispatch
(polymorphism): the same line of code produces a 1% fee for
`MobileMoney`, a 2.5% fee for `CardPayment`, 0 for `CashPayment` and a
flat GHS 3.50 for `BankTransfer`. `checkout()` never needs to know which
class it received.

**Adding a new payment type, e.g. `GiftVoucher`:**
- **Would need to add:** a new `GiftVoucher implements PaymentMethod`
  class with its own `getName()` and `getFee()`, plus a line in the
  test array to exercise it.
- **Would NOT need to change:** `checkout()`, the `PaymentMethod`
  interface, or any of the existing payment classes. That is the open/
  closed principle — open for extension, closed for modification.

## Q4 — In your README

**Why `export()` is final while `formatHeader()` and `formatRow()` are
abstract.**
`export()` is the template method: it defines the fixed algorithm
(header → rows → footer, derive columns from the first row, count rows).
If subclasses could override it they could break that algorithm or skip
the footer, so it is `final`. `formatHeader()` and `formatRow()` are the
varying steps — CSV and Markdown need different formatting — so they
are declared `abstract` and each concrete exporter must supply them. The
base class fixes the skeleton and lets subclasses fill in only the parts
that genuinely differ.

**Roles of interface, abstract class and trait.**
- **Interface (`Exportable`)** — the contract. `saveReport()` only
  depends on `Exportable`, so it can accept any exporter without knowing
  its class. It guarantees `export()` and `getFileExtension()` exist.
- **Abstract class (`ReportExporter`)** — the shared skeleton. It
  implements `Exportable`, holds the common `title`/`date` state, the
  `final export()` algorithm and the shared `formatFooter()`, while
  leaving the formatting steps abstract. It provides code reuse and
  enforces a structure.
- **Trait (`Timestampable`)** — a reusable behaviour (`stamp()`). It
  is not a type and carries no contract; it is simply a method that can
  be mixed into any class that needs a timestamp, avoiding inheritance
  for a small cross-cutting concern.

## AI tool statement
I used an AI assistant to help me understand PHP readonly properties, match expressions, interfaces and error handling, and to review my code. All code was written, tested, and is understood by me, and I can explain every line.