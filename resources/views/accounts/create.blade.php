@extends('accounts.app')

@section('content')
<div class="container">
    <h1>Create Account</h1>
    <form action="{{ route('accounts.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="parent_id">Parent Account</label>
            <select name="parent_id" id="parent_id" class="form-control">
                <option value="">Select Parent Account</option>
                @foreach ($allAccounts as $account)
                    <option value="{{ $account->id }}">
                {{ $account->account_code }} - {{ $account->account_name }}
            </option>
           
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="account_code">Account Code</label>
            <input type="text" name="account_code" id="account_code" class="form-control" required>
        </div>
        
        <div class="form-group">
            <label for="account_name">Account Name</label>
            <input type="text" name="account_name" id="account_name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="type">Type</label>
            <input type="text" name="type" id="type" class="form-control" required>
        </div>
        
        

       

        <div class="form-group">
            <label for="opening_balance">Opening Balance</label>
            <input type="number" name="opening_balance" id="opening_balance" class="form-control" step="0.01" required>
        </div>



        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection