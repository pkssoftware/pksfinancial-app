@extends('accounts.app')

@section('content')
<div class="container">
    
    <a href="{{ route('accounts.create') }}" class="btn btn-primary mb-3">Create Account</a>

    @if ($accounts->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                   
                    <th>Account Code</th>
                    <th>Account Name</th>
                    <th>Parent ID</th>
                    <th>Type</th>
                    <th>Opening Balance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($accounts as $account)
                <tr>
                    
                    <td>{{ $account->account_code }}</td>
                    <td>{{ $account->account_name }}</td>
                    <td>{{ $account->parent_id }}</td>
                    <td>{{ $account->type }}</td>
                    <td>{{ number_format($account->opening_balance, 2) }}</td>
                    <td>
                        <a href="{{ route('accounts.edit', $account->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No accounts available.</p>
    @endif
</div>
@endsection