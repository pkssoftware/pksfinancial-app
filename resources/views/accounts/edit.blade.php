@extends('accounts.app')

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
                    Edit Account Head
                </div>
                <div class="float-end">
                    <a href="{{ route('accounts.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('accounts.update', $account->id) }}" method="post">
                    @csrf
                    @method("PUT")

                    <div class="mb-3 row">
                        <label for="parent_id" class="col-md-4 col-form-label text-md-end text-start">Parent Account</label>
                        <div class="col-md-6">
                          <select class="form-control @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id">
                                <option value="">Select Parent Account</option>
                                @foreach ($allAccounts as $acc)
                                    <option value="{{ $acc->id }}" {{ $account->parent_id == $acc->id ? 'selected' : '' }}>{{ $acc->account_name }}</option>
                                @endforeach
                            </select>
                            @error('parent_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="account_code" class="col-md-4 col-form-label text-md-end text-start">Account Code</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('account_code') is-invalid @enderror" id="account_code" name="account_code" value="{{ $account->account_code }}">
                            @error('account_code')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="account_name" class="col-md-4 col-form-label text-md-end text-start">Account Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('account_name') is-invalid @enderror" id="account_name" name="account_name" value="{{ $account->account_name }}">
                            @error('account_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="type" class="col-md-4 col-form-label text-md-end text-start">Type</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('type') is-invalid @enderror" id="type" name="type" value="{{ $account->type }}">
                            @error('type')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>




                    

                   
                    
                    

                    <div class="mb-3 row">
                        <label for="opening_balance" class="col-md-4 col-form-label text-md-end text-start">Opening Balance</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('opening_balance') is-invalid @enderror" id="opening_balance" name="opening_balance" value="{{ $account->opening_balance }}" step="0.01">
                            @error('opening_balance')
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