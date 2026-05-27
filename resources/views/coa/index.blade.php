@extends('coa.app')

@section('content')
<div class="container">
    
    <a href="{{ route('coa.create') }}" class="btn btn-primary mb-3">Create Account</a>

    @if ($accounts->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                   
                    <th>Code</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Parent ID</th>
               
                 
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($accounts as $account)
                <tr>
                    
                    <td>{{ $account->code }}</td>
                    <td>{{ $account->name }}</td>
                    <td>{{ $account->type }}</td>
                    <td>{{ $account->parent_id }}</td>
                  
                    
                    <td>
                        <a href="{{ route('coa.edit', $account->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('coa.destroy', $account->id) }}" method="POST" style="display:inline;">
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