# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

**Name:** Ernestina Opoku  
**Student ID:** 22483309  
**Repository:** https://github.com/Opoku-Tina/dcit201-assignment2-php-22483309

## How to run each question

Each question is self-contained. Open a terminal in each folder and run:

```cmd
cd q1-encapsulation && php index.php
cd q2-inheritance && php index.php
cd q3-polymorphism && php index.php
cd q4-abstraction && php index.php
```

---

## Question 1: Encapsulation (Student Academic Record)

### Output
```text
=== Valid scores ===
bool(true)
bool(true)
bool(true)

=== Rejected scores ===
Score above 100: bool(false)
Duplicate: bool(false)
Bad course code: bool(false)
Bad format (no space): bool(false)

=== Average and count ===
Count: 3
Average: 71.67

=== Grades ===
DCIT 201: A
DCIT 203: B
DCIT 205: D+
DCIT 299: N/A

=== Empty name rejected ===
Caught: Name cannot be empty

=== Private scores cannot be accessed ===
NULL

=== Readonly studentId cannot be changed ===
Caught: Cannot modify readonly property StudentRecord::$studentId

=== Invalid ID in constructor ===
Caught: Student ID must be exactly 8 digits
```

### Explanation
`private` means the property can only be accessed inside the class it is defined in. `readonly` means the property can be set once (in the constructor) and never modified afterwards. `$studentId` is `public readonly` because outside code needs to read the ID but must never change it. `$scores` is `private` because outside code must not read or change the array directly — all changes must go through `addScore()` so the rules are enforced.

---

## Question 2: Inheritance (Campus Shop Products)

### Class hierarchy
```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

### Output
```text
=== Product Summaries ===
Milk 1L (FD-001) - GHS 15.00 | Expires: 2026-12-20
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-30
Blender (EL-001) - GHS 450.00 | Warranty: 12 months
Tecno Camon 20 (EL-002) - GHS 2500.00 | Warranty: 24 months | Storage: 256 GB

=== Expiry Check (today = 2026-12-26) ===
bool(true)
bool(false)

=== Apply 10% Discount to Phone ===
Tecno Camon 20 (EL-002) - GHS 2250.00 | Warranty: 24 months | Storage: 256 GB

=== instanceof and get_parent_class ===
bool(true)
ElectronicItem
Product
```

### Explanation
`SmartPhone` can use `$this->name` because `name` is declared `protected` in `Product`, and `protected` properties are accessible in all subclasses. `SmartPhone` cannot use `$this->sku` because `sku` is declared `private` in `Product`, and `private` properties are only accessible inside the class where they are declared (`Product`).

Trying to override `getSku()` in `FoodItem`:

```php
public function getSku(): string { return "x"; }
```

PHP error:

```text
PHP Fatal error:  Cannot override final method Product::getSku()
```

Explanation: `getSku()` is declared `final` in `Product`, and `final` methods cannot be overridden by subclasses.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output
```text
=== Checkout for GHS 200 ===
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid phone number ===
Caught: Phone number must be 10 digits starting with 0
```

### Explanation
`checkout()` gives a different result for each object because it calls `$method->getName()` and `$method->getFee($amount)` on the `PaymentMethod` interface. At runtime, PHP dispatches those calls to the actual class (`MobileMoney`, `CardPayment`, etc.). To support a new payment type such as a gift voucher, you would add a new `GiftVoucher` class implementing `PaymentMethod` — you would **not** need to change `checkout()` or any other existing class.

---

## Question 4: Abstraction (Report Exporters)

### Output
```text
=== CSV Export ===
student_id,name,score
22483309,Ernestina Opoku,85
22483310,Kofi Boateng,72
22483311,Ama Mensah,58
Total records: 3 | Generated on 2026-12-26

=== Markdown Export ===
## DCIT 201 Lab Scores

| student_id | name | score |
| --- | --- | --- |
| 22483309 | Ernestina Opoku | 85 |
| 22483310 | Kofi Boateng | 72 |
| 22483311 | Ama Mensah | 58 |
Total records: 3 | Generated on 2026-12-26

=== Save files ===
Saved: output/lab_scores.csv
Saved: output/lab_scores.md

=== Cannot instantiate abstract class ===
Caught: Cannot instantiate abstract class ReportExporter
```

### Explanation
`export()` is `final` because the overall algorithm (header → rows → footer) is the same for every exporter and must not be changed by subclasses. `formatHeader()` and `formatRow()` are `abstract` because each format (CSV, Markdown) must provide its own formatting. The interface `Exportable` defines what any exporter must be able to do; the abstract class `ReportExporter` provides the shared algorithm and state; the trait `Timestampable` provides a reusable `stamp()` helper without forcing an inheritance relationship.

---

## AI Tools

I used ChatGPT to explain PHP concepts, understand error messages, and to guide me through setting up PHP. I wrote and tested all code myself and can explain every line.
