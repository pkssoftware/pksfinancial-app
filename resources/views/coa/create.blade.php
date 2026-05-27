@extends('coa.app')

@section('content')
<div class="container">
    <h1>Create Account</h1>
    <form action="{{ route('coa.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="name">Account Name</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="code">Account Code</label>
            <input type="text" name="code" id="code" class="form-control" required>
        </div>
        
        
        <div class="form-group">
            <label for="type">Type</label>
            <input type="text" name="type" id="type" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="parent_id">Parent Account</label>
            <select name="parent_id" id="parent_id" class="form-control">
                <option value="">Select Parent Account</option>
                @foreach ($allAccounts as $account)
                    <option value="{{ $account->id }}">
                        {{ $account->code }} - {{ $account->name }}
                    </option>
                @endforeach
            </select>
        </div>
        

        <button type="submit" class="btn btn-success">Save</button>
    </form>
</div>
@endsection