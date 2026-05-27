@extends('products.app')

@section('content')

<h2>Product Details</h2>

<div class="card">
    <div class="card-body">
        <h4>{{ $product->product_code }}</h4>
        <h4>{{ $product->product_name }}</h4>
        <p>{{ $product->product_description }}</p>
        <strong>Price:</strong> {{ $product->product_price }}
    </div>
</div>

<a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">
    Back
</a>

@endsection