@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col">
            <h2>Correct Expense</h2>
        </div>
        <div class="col text-end">
            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Expense
            </a>
        </div>
    </div>

    <!-- WARNING BANNER -->
    <div class="alert alert-danger border-danger" role="alert">
        <h5 class="alert-heading">
            <i class="bi bi-exclamation-triangle-fill"></i> This is NOT an Edit - This is a Correction
        </h5>
        <p class="mb-2">
            In professional accounting systems, posted transactions are <strong>IMMUTABLE</strong>.
            You cannot edit them directly. Instead, this correction process will:
        </p>
        <ol class="mb-2">
            <li><strong>FIRST:</strong> Reverse the original transaction (TX#{{ $expense->transaction->id }}) with opposite entries</li>
            <li><strong>SECOND:</strong> Post a new corrected transaction with your updated values</li>
        </ol>
        <p class="mb-0">
            <strong>Result:</strong> Both transactions remain in the ledger for audit purposes.
            The net effect will be the corrected expense.
        </p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5 class="mb-0">Original Expense (Will be Reversed)</h5>
                </div>
                <div class="card-body bg-light">
                    <div class="row">
                        <div class="col-md-6">
                            <strong>Event:</strong> {{ $expense->event->name }}<br>
                            <strong>Category:</strong> {{ $expense->category->name ?? 'General' }}<br>
                            <strong>Amount:</strong> BDT {{ number_format($expense->amount, 2) }}<br>
                        </div>
                        <div class="col-md-6">
                            <strong>Date:</strong> {{ \Carbon\Carbon::parse($expense->expense_date)->format('d M Y') }}<br>
                            <strong>Payment:</strong> {{ ucfirst($expense->payment_method) }}<br>
                            <strong>Transaction:</strong> TX#{{ $expense->transaction->id }}<br>
                        </div>
                    </div>
                    @if($expense->description)
                        <div class="mt-2">
                            <strong>Description:</strong> {{ $expense->description }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="text-center my-3">
                <i class="bi bi-arrow-down-circle fs-1 text-warning"></i>
            </div>

            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Corrected Expense (New Transaction)</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('expenses.correction', $expense) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="event_id" class="form-label">Event <span class="text-danger">*</span></label>
                            <select name="event_id" id="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                                <option value="">Select Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id', $expense->event_id) == $event->id ? 'selected' : '' }}>
                                        {{ $event->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">Category</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">General Expense</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $expense->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" 
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Brief description of the expense">{{ old('description', $expense->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Amount (BDT) <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="amount" step="0.01" min="0.01"
                                           class="form-control @error('amount') is-invalid @enderror"
                                           value="{{ old('amount', $expense->amount) }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expense_date" class="form-label">Expense Date <span class="text-danger">*</span></label>
                                    <input type="date" name="expense_date" id="expense_date"
                                           class="form-control @error('expense_date') is-invalid @enderror"
                                           value="{{ old('expense_date', $expense->expense_date) }}" required>
                                    @error('expense_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                                <option value="">Select Payment Method</option>
                                <option value="cash" {{ old('payment_method', $expense->payment_method) == 'cash' ? 'selected' : '' }}>Cash Payment</option>
                                <option value="advance" {{ old('payment_method', $expense->payment_method) == 'advance' ? 'selected' : '' }}>Settle from Cash Advance</option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="bi bi-arrow-repeat"></i> Correct Expense (Reverse + Repost)
                            </button>
                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-header">
                    <h6 class="mb-0">What Will Happen?</h6>
                </div>
                <div class="card-body">
                    <h6 class="text-danger">Step 1: Reversal</h6>
                    <p class="small">
                        Creates a new transaction that reverses TX#{{ $expense->transaction->id }}
                        by swapping debits and credits. This nullifies the original expense.
                    </p>

                    <h6 class="text-success">Step 2: Corrected Entry</h6>
                    <p class="small">
                        Posts your corrected values as a brand new transaction with proper
                        double-entry accounting.
                    </p>

                    <hr>

                    <h6>Why This Way?</h6>
                    <ul class="small mb-0">
                        <li>Maintains complete audit trail</li>
                        <li>Follows professional accounting standards</li>
                        <li>Both transactions visible in ledger</li>
                        <li>Net effect = your corrected expense</li>
                        <li>Original cannot be "lost" or "hidden"</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
