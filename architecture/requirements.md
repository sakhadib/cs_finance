1. **Big-picture architecture**
2. **Module-wise functional requirements**
3. **Accounting principles (double-entry, controls)**
4. **Key entities & relationships (conceptual, not DB yet)**
5. **Important constraints & edge cases**
6. **What makes this “professional-grade”**

---

## 1. System Overview (High-Level)

The system is a **web-based accounting and budgeting platform** for the *IUT Computer Society*, designed to:

* Plan **budgets before events**
* Track **estimated vs actual costs**
* Record **all money inflows and outflows**
* Maintain **double-entry accounting**
* Ensure **auditability, accuracy, and traceability**

The system is divided into **two tightly connected but logically separate subsystems**:

1. **Budget & Planning System (Pre-Event)**
2. **Accounting & Transactions System (Post / Real-Time)**

---

## 2. Subsystem 1: Budget & Planning System

This subsystem answers:

> “What do we *expect* to spend, and *why*?”

### 2.1 Events & Festivals

* The system shall allow creation of **Events**
* An Event:

  * May be linked to a **Festival** (optional)
  * Has:

    * Name
    * Type (event / festival / standalone)
    * Tentative date range
    * Status (planned, approved, completed)

### 2.2 Item Master (Reusable Items)

* The system shall maintain an **Item Registry**
* Each Item has:

  * Name
  * Category (food, logistics, printing, tech, etc.)
  * Estimated unit price
  * Preferred shop/vendor (optional, changeable)
  * Unit of measure (piece, packet, kg, etc.)

> Items are **generic**, reusable across multiple events.

### 2.3 Event-wise Item Planning

* Items can be **linked to events**
* For each event-item mapping:

  * Quantity required
  * Estimated total cost (quantity × estimated unit price)

Example:

```
Event: IUPC 2025
Item: Banner Printing
Quantity: 5
Estimated Unit Price: 800
Estimated Total: 4000
```

### 2.4 Non-Item Costs (Service & Commitments)

The system must support **non-item-based costs**, including:

* Platform subscriptions (e.g., contest hosting)
* Venue / room / hotel booking
* Prize money allocations
* Guest honorarium
* Any service-based expense

Each such cost:

* Is linked to an event
* Has:

  * Cost category
  * Estimated amount
  * Description

### 2.5 Budget Summary

For each event, the system shall generate:

* Total estimated cost
* Breakdown:

  * Item-based costs
  * Service-based costs
* Status:

  * Draft
  * Submitted
  * Approved

> **No actual money moves in this subsystem.**
> This is *planning*, not accounting.

---

## 3. Subsystem 2: Accounting & Transaction System

This subsystem answers:

> “What *actually* happened to the money?”

This is where things must be **strict, auditable, and double-entry correct**.

---

## 4. Money Inflow Management

### 4.1 Sources of Funds

The system shall support the following **income sources**:

1. University grants
2. Sponsor contributions
3. Event registration fees

Each inflow record must include:

* Source type
* Amount
* Date
* Linked event (optional)
* Reference / description

---

## 5. Expense Management (Outflow)

### 5.1 Cash Advance / Fund Hand-over

When money is given to someone to buy goods:

* The system shall record a **Cash Advance**
* Fields:

  * Person receiving money
  * Amount handed over
  * Purpose
  * Linked event
  * Date

Example:

```
Advance Given: 2500 BDT
Recipient: Logistics Coordinator
Purpose: Buying stationeries
```

### 5.2 Purchase & Settlement

After purchase:

* Actual expense is recorded
* Remaining amount (if any) is returned

Example:

```
Advance Given: 2500
Actual Expense: 2400
Returned: 100
```

This must be stored as:

* Advance issued
* Expense recognized
* Cash returned

> This is **not one transaction** — it is **multiple accounting events**.

---

## 6. Receipt Management (Critical Requirement)

### 6.1 Receipt Registry (Decoupled)

Receipts are **independent entities**.

* A receipt:

  * Has receipt number
  * Vendor name
  * Date
  * Total amount
  * Uploaded file/image

### 6.2 Linking Receipts to Expenses

* One receipt may contain **multiple items**
* One receipt may be linked to:

  * Multiple expense entries
  * Multiple planned items
* Expense entries **reference receipts**, not upload them repeatedly

This ensures:

* No duplicate uploads
* Clean audit trail
* Professional bookkeeping practice

---

## 7. Cost Categorization

All expenses must be categorized:

* Food & Refreshments
* Printing & Media
* Logistics
* Technical Services
* Accommodation
* Prize & Honorarium
* Miscellaneous

This allows:

* Financial reporting
* Annual analysis
* Budget vs actual comparison

---

## 8. Accounting Model (VERY IMPORTANT)

### 8.1 Double-Entry Ledger System

Every transaction must affect **at least two accounts**.

Examples:

**Cash Advance**

```
Dr Advance to Members
Cr Cash
```

**Expense Settlement**

```
Dr Event Expense
Cr Advance to Members
```

**Cash Return**

```
Dr Cash
Cr Advance to Members
```

### 8.2 Core Accounts

* Cash
* Bank
* Advances
* Event Expenses (by category)
* Income Accounts (University, Sponsors, Registration)
* Payables (if needed)

---

## 9. Controls & Professional Safeguards

To make this *real accounting*, not a spreadsheet clone:

* Immutable ledger entries (no delete, only reversal)
* Role-based access:

  * Treasurer
  * Auditor
  * Viewer
* Event-wise financial statements
* Budget vs actual variance report
* Full transaction audit log

---

## 10. Non-Functional Requirements

* Accuracy over convenience
* Every number must be traceable
* No “silent edits”
* Printable reports (PDF)
* Year-based financial separation

---


