EXPENSE HANDLING — AUTHORITATIVE ACCOUNTING SPEC
(SUPER-DUPER ACCOUNTING SYSTEM)

THIS DOCUMENT IS A SINGLE SOURCE OF TRUTH.
READ TOGETHER WITH ChartOfAccountsSeeder.

------------------------------------------------------------
CHART OF ACCOUNTS (REFERENCE — MUST MATCH SEEDER)
------------------------------------------------------------

ASSETS
1000 – Cash
1010 – Bank Account
1100 – Advance to Members

LIABILITIES
2000 – Accounts Payable

EXPENSES
5000 – Event Expenses (General)
5010 – Food & Refreshments Expense
5020 – Printing & Media Expense
5030 – Logistics & Transport Expense
5040 – Technical Services Expense
5050 – Accommodation Expense
5060 – Prize & Honorarium Expense
5090 – Miscellaneous Event Expense

------------------------------------------------------------
CORE PRINCIPLE (NON-NEGOTIABLE)
------------------------------------------------------------

AN EXPENSE IS RECOGNIZED ONLY WHEN:
- Value is consumed AND
- It reduces society assets or increases liabilities

Expenses are NOT:
- Cash advances
- Budget estimates
- Purchase intentions

------------------------------------------------------------
VALID EXPENSE FLOWS (ONLY TWO)
------------------------------------------------------------

FLOW A — DIRECT CASH EXPENSE
FLOW B — EXPENSE VIA CASH ADVANCE

NO OTHER FLOW IS ALLOWED.

------------------------------------------------------------
FLOW A: DIRECT CASH EXPENSE
------------------------------------------------------------

Scenario:
- Treasurer pays vendor directly
- Amount: BDT 3,000
- Category: Printing & Media
- Event: Game Jam

Journal Entry:

Dr 5020 – Printing & Media Expense        3,000
Cr 1000 – Cash                           3,000

Explanation:
- Expense increases → Debit
- Cash decreases → Credit

Requirements:
- Receipt MUST exist
- Receipt linked to expense
- Event_id REQUIRED

------------------------------------------------------------
FLOW B: EXPENSE VIA CASH ADVANCE (SETTLEMENT)
------------------------------------------------------------

Scenario:
- Cash advance previously given
- Advance balance exists in 1100
- Actual expense: BDT 2,400
- Category: Food & Refreshments

Journal Entry:

Dr 5010 – Food & Refreshments Expense     2,400
Cr 1100 – Advance to Members              2,400

Explanation:
- Expense recognized now
- Advance asset reduced

Notes:
- Receipt REQUIRED
- Cash is NOT touched here
- Advance must have sufficient balance

------------------------------------------------------------
CASH RETURN (PART OF ADVANCE SETTLEMENT)
------------------------------------------------------------

Scenario:
- Advance given: BDT 3,000
- Spent: BDT 2,400
- Returned: BDT 600

Journal Entry:

Dr 1000 – Cash                              600
Cr 1100 – Advance to Members                600

------------------------------------------------------------
EXPENSE CREATION RULES
------------------------------------------------------------

Expense creation ALWAYS:
- References a receipt
- Belongs to exactly ONE event
- Uses exactly ONE expense account (50XX)
- Is posted via ExpenseService

Expense table is a REFERENCE table.
Ledger is the SOURCE OF TRUTH.

------------------------------------------------------------
SERVICE-LAYER FLOW (MANDATORY)
------------------------------------------------------------

User submits expense form
   |
   v
ExpenseService::postExpense()
   |
   v
Validate:
- amount > 0
- expense_account ∈ 50XX (see CoA)
- receipt exists and unused or partially used
- event_id exists
- if via advance → sufficient advance balance

   |
   v
Create Transaction (status = posted)
   |
   v
Create TWO ledger entries ONLY:
- Dr 50XX – Expense account
- Cr 1000 (Cash) OR 1100 (Advance)

   |
   v
ASSERT total_debit == total_credit
   |
   v
COMMIT

------------------------------------------------------------
WHAT MUST NEVER HAPPEN
------------------------------------------------------------

❌ Posting expense without receipt
❌ Posting expense directly to Cash Advance
❌ Mixing multiple expense categories in one ledger entry
❌ Manual ledger entry from UI
❌ Editing posted expense amount
❌ Deleting expenses

------------------------------------------------------------
EDIT / CORRECTION RULE
------------------------------------------------------------

Posted expenses are IMMUTABLE.

If wrong:
- Reverse original transaction
- Post corrected expense

Reversal Example (BDT 3,000 Printing):

Dr 1000 – Cash                            3,000
Cr 5020 – Printing & Media Expense        3,000

Then post corrected expense.

------------------------------------------------------------
BUDGET VS ACTUAL (IMPORTANT)
------------------------------------------------------------

Expenses MAY link to:
- Planned budget items (optional)
BUT:
- Budget figures are NEVER auto-adjusted
- Accounting reflects reality only

------------------------------------------------------------
FINAL ACCOUNTING TRUTH
------------------------------------------------------------

Expense ≠ Cash movement
Expense ≠ Budget
Expense = Recognized consumption of value

If every expense obeys this document,
the books will ALWAYS reconcile.
