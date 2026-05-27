@extends('expenses.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Edit Expense
                </div>
                <div class="float-end">
                    <a href="{{ route('expenses.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('expenses.update', $expense->id) }}" method="post">
                    @csrf
                    @method("PUT")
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


                    <div class="mb-3 row">
                        <label for="description" class="col-md-4 col-form-label text-md-end text-start">Description</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('description') is-invalid @enderror" id="description" name="description" value="{{ $expense->description }}">
                            @error('description')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="amount" class="col-md-4 col-form-label text-md-end text-start">Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ $expense->amount }}">
                            @error('amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    

                    <div class="mb-3 row">
                        <label for="expense_date" class="col-md-4 col-form-label text-md-end text-start">Expense Date</label>
                        <div class="col-md-6">
                          <input type="date" class="form-control @error('expense_date') is-invalid @enderror" id="expense_date" name="expense_date" value="{{ $expense->expense_date }}">
                            @error('expense_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="reference" class="col-md-4 col-form-label text-md-end text-start">Reference</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('reference') is-invalid @enderror" id="reference" name="reference" value="{{ $expense->reference }}">
                            @error('reference')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Update">
                    </div>
                    
                </form>
            </div>
        </div>
    </div>    
</div>
    
@endsection