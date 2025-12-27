# Architecture.md

**IUT Computer Society – Accounting & Budgeting System**

---

## 1. Architectural Goals

This system is designed with the following **non-negotiable goals**:

1. **Accounting Correctness First**
   Convenience must never override financial correctness.

2. **Auditability & Traceability**
   Every taka must be traceable from:

   * Source → Ledger → Event → Receipt

3. **Separation of Concerns**

   * Budgeting ≠ Accounting
   * Planning ≠ Reality

4. **Immutability of Financial Records**
   No destructive updates on finalized transactions.

5. **Longevity**
   The system must remain understandable and usable 10 years later.

---

## 2. High-Level System Architecture

The system follows a **Layered Modular Architecture**:

```
┌───────────────────────────────┐
│        Presentation Layer     │
│  (Blade + Livewire Components)│
└───────────────▲───────────────┘
                │
┌───────────────┴───────────────┐
│      Application Layer        │
│ (Services, Use-Cases, DTOs)   │
└───────────────▲───────────────┘
                │
┌───────────────┴───────────────┐
│        Domain Layer            │
│ (Accounting Logic, Rules)      │
└───────────────▲───────────────┘
                │
┌───────────────┴───────────────┐
│      Persistence Layer         │
│ (Eloquent Models, DB)          │
└───────────────────────────────┘
```

---

## 3. Core Domain Separation (VERY IMPORTANT)

The system is divided into **three primary domains**:

### 3.1 Budgeting Domain (Planning)

**Purpose:**
Answer: *“What do we plan to spend?”*

* Events
* Items
* Estimated costs
* Planned quantities
* Non-item service costs

**Rules:**

* No money movement
* No ledger impact
* Editable until approved

---

### 3.2 Accounting Domain (Reality)

**Purpose:**
Answer: *“What actually happened?”*

* Cash inflow
* Cash outflow
* Advances
* Expenses
* Refunds
* Ledger entries

**Rules:**

* Double-entry mandatory
* Immutable after posting
* Fully auditable

---

### 3.3 Reference Domain (Shared)

**Purpose:**
Provide stable references used by both domains.

* Users
* Events
* Cost categories
* Accounts
* Vendors
* Receipts

---

## 4. Event-Centric Financial Model

**Event is the central financial context**, but not everything must belong to an event.

```
Event
 ├── Budget Plan
 │    ├── Planned Items
 │    └── Planned Services
 │
 └── Actual Accounting
      ├── Inflows (optional)
      └── Expenses (mandatory)
```

Events act as **financial tags**, not accounting accounts.

---

## 5. Accounting Architecture (Ledger-Centric)

### 5.1 Chart of Accounts (CoA)

All money movement happens through **Accounts**, never directly through events.

Core account groups:

* Assets

  * Cash
  * Bank
  * Advance to Members

* Income

  * University Grant
  * Sponsorship
  * Registration Fees

* Expenses

  * Event Expense (by category)

* Liabilities (future-proofing)

  * Payables

---

### 5.2 Double-Entry Enforcement

Every financial action produces **Ledger Entries**:

```
LedgerEntry:
- transaction_id
- account_id
- debit_amount
- credit_amount
- timestamp
```

**Invariant Rule:**

```
Σ Debit == Σ Credit
```

No exception. Ever.

---

## 6. Transaction Model

A **Transaction** is a logical grouping of ledger entries.

Examples:

### 6.1 Cash Advance Transaction

```
Dr Advance to Members
Cr Cash
```

### 6.2 Expense Recognition

```
Dr Event Expense
Cr Advance to Members
```

### 6.3 Cash Return

```
Dr Cash
Cr Advance to Members
```

Each transaction:

* Has purpose
* Has reference entity (event, receipt, person)
* Is atomic

---

## 7. Receipt Architecture (Decoupled by Design)

### 7.1 Receipt as First-Class Entity

Receipts are **not attachments**.
They are **financial evidence objects**.

Receipt contains:

* Receipt number
* Vendor
* Date
* Total amount
* File (image/pdf)

---

### 7.2 Receipt-to-Expense Mapping

* One receipt → many expenses
* One expense → one receipt (preferred)
* Receipts uploaded **once**
* Expenses reference receipts

This enables:

* Clean audits
* Multi-item receipts
* No duplication

---

## 8. Budget vs Actual Comparison Strategy

Budget items are **never converted** into expenses automatically.

Instead:

```
PlannedItem  ←→  ActualExpense
```

Linked via:

* Event
* Category
* Optional item reference

This allows:

* Variance analysis
* Over/under-spend reporting
* Honest financial reporting

---

## 9. State & Lifecycle Management

### 9.1 Budget Lifecycle

```
Draft → Submitted → Approved → Locked
```

### 9.2 Accounting Lifecycle

```
Draft → Posted → Locked
```

Once **Posted**:

* No edit
* Only reversal transactions allowed

---

## 10. Authorization & Roles

Minimum roles:

* Treasurer

  * Can post transactions

* Auditor

  * Read-only ledger access

* Viewer

  * Budget & reports only

Role checks enforced at **service layer**, not UI only.

---

## 11. Data Integrity Rules

Hard rules enforced in code:

* Ledger entries cannot be deleted
* Transactions must balance
* Receipts cannot be deleted if referenced
* Cash balance cannot go negative (configurable)

---

## 12. Reporting Architecture

Reports are **derived**, never stored.

Key reports:

* Event-wise expense summary
* Budget vs actual
* Cash flow statement
* Annual financial statement
* Category-wise expense breakdown

---

## 13. Technical Stack Decisions

* Laravel (Service-oriented)
* Blade + Livewire
* PostgreSQL / MySQL
* Database transactions for all postings
* No direct model writes for accounting actions

---

## 14. Architectural Non-Goals

The system will **not**:

* Auto-correct mistakes
* Allow silent edits
* Mix budget with ledger
* Trade accuracy for speed

---

## 15. Guiding Principle (Final Word)

> **If an accountant cannot audit it, the system is wrong.**

This principle overrides:

* UX convenience
* Developer comfort
* Feature pressure

