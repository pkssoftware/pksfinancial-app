@extends('app')

@section('title', 'Dashboard')

@section('content')
<h2>Hello, {{ Auth::user()->name }}</h2>
<p class="text-center text-muted">Welcome to your dashboard!</p>

<form method="POST" action="{{ route('logout') }}" class="text-center">
    @csrf
    <button class="btn btn-danger mt-3">Logout</button>
</form>
@endsection
