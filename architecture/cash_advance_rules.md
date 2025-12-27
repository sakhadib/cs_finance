# Cash Advance — Proper Accounting Behavior

A **cash advance** is **NOT an expense**.
It is a **temporary transfer of assets**.

Until the money is spent, it is **still the society’s money**.

---

## 1️⃣ What a Cash Advance *Actually Is*

> “Money given to a member to spend later on behalf of the society.”

Accounting meaning:

* Cash decreases
* Another asset (Advance to Members) increases
* Net assets stay the same

---

## 2️⃣ Initial Cash Advance (Money Given)

### Scenario

* Treasurer gives **৳2,500** to a logistics member
* Purpose: buy stationeries for Event A

### Journal Entry (Double Entry)

```
Dr 1100 – Advance to Members        2,500
Cr 1000 – Cash                     2,500
```

### Why?

* Cash goes out → credit
* Advance asset increases → debit

---

### Pseudo-code (Service Layer)

```php
DB::transaction(function () {

    $transaction = Transaction::create([
        'description' => 'Cash advance given for Event A',
        'event_id' => $eventId,
        'status' => 'posted',
        'posted_by' => auth()->id(),
    ]);

    LedgerEntry::insert([
        [
            'transaction_id' => $transaction->id,
            'account_id' => ACCOUNT_ADVANCE_TO_MEMBERS,
            'debit' => 2500,
            'credit' => 0,
        ],
        [
            'transaction_id' => $transaction->id,
            'account_id' => ACCOUNT_CASH,
            'debit' => 0,
            'credit' => 2500,
        ],
    ]);
});
```

✅ At this point:

* **No expense recorded**
* **No receipt required**
* Money is still yours

---

## 3️⃣ Settlement: Actual Purchase + Return

Later:

* Actual cost = **৳2,400**
* Returned to treasurer = **৳100**

This is **NOT one journal entry**.
This is **TWO separate accounting events**.

---

### 3A️⃣ Recognize the Expense (Money Was Spent)

```
Dr 5010 – Food & Refreshments Expense    2,400
Cr 1100 – Advance to Members             2,400
```

Explanation:

* Expense increases → debit
* Advance asset decreases → credit

---

### 3B️⃣ Cash Returned

```
Dr 1000 – Cash                            100
Cr 1100 – Advance to Members              100
```

Explanation:

* Cash comes back → debit
* Advance clears → credit

---

### Net Effect on Advance Account

```
Advance given        +2,500
Expense recognized  -2,400
Cash returned       -100
--------------------------------
Balance                 0
```

✅ Advance is fully settled

---

## 4️⃣ Receipt Handling (Important)

* Receipt is uploaded **once**
* Receipt links to the **expense entry**
* Receipt does **NOT** link to the cash advance

Reason:

> Receipts prove **expenses**, not **advances**

---

## 5️⃣ What If User Edits a Cash Advance?

### 🔴 Rule (NON-NEGOTIABLE)

> **Posted financial transactions must NEVER be edited.**

Editing breaks:

* Audit trail
* Ledger consistency
* Trust

---

## 6️⃣ Correct Way to Handle “Edit”

### ❌ WRONG (Never Do This)

```php
$cashAdvance->amount_given = 3000;
$cashAdvance->save();
```

This **corrupts accounting history**.

---

## 7️⃣ Correct Method: Reversal + New Transaction

### Case: Treasurer gave **wrong amount**

Originally:

```
Advance given: 2,500
Correct amount should be: 3,000
```

---

### Step 1️⃣ Reverse the Original Advance

```
Dr 1000 – Cash                     2,500
Cr 1100 – Advance to Members       2,500
```

(Exact mirror of original)

---

### Step 2️⃣ Post the Correct Advance

```
Dr 1100 – Advance to Members       3,000
Cr 1000 – Cash                    3,000
```

---

### Ledger Result

* History preserved
* Mistake visible
* No data mutation
* Auditor happy

---

## 8️⃣ How Journal Should Behave in Your System

### States

| State    | Editable? | Ledger Writes |
| -------- | --------- | ------------- |
| Draft    | ✅ Yes     | ❌ No          |
| Posted   | ❌ No      | ✅ Yes         |
| Reversed | ❌ No      | ✅ Yes         |

---

### UI Rule (Very Important)

* “Edit” button → ❌ for posted advances
* “Reverse & Correct” button → ✅

---

## 9️⃣ Summary (Golden Rules)

```
Advance ≠ Expense
Receipt ≠ Advance
Edit ≠ Mutation
Correction = Reversal
```

If you remember only one thing:

> **Accounting systems do not correct history.
> They append truth.**

