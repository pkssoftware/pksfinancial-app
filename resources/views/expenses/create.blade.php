@extends('expenses.app')

@section('content')
<div class="container">
    <h1>Create Expense</h1>
    <form action="{{ route('expenses.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="account_id"> Account ID</label>
            <select name="account_id" id="account_id" class="form-control">
                <option value="">Select Account</option>
                @foreach ($allAccounts as $account)
                    <option value="{{ $account->id }}">
                {{ $account->account_code }} - {{ $account->account_name }}
            </option>
           
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" id="description" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="amount">Amount</label>
            <input type="number" name="amount" id="amount" class="form-control" step="0.01" required>
        </div>
        
        
        <div class="form-group">
            <label for="expense_date">Expense Date</label>
            <input type="date" name="expense_date" id="expense_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="reference">Reference</label>
            <input type="text" name="reference" id="reference" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection