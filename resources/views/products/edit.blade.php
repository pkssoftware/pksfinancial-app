@extends('products.app')

@section('content')

<h2>Edit Product</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Product Code</label>
        <input type="text" name="product_code" value="{{ $product->product_code }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="product_name" value="{{ $product->product_name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Description</label>
        <input type="text" name="product_description" value="{{ $product->product_description }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Price</label>
        <input type="text" name="product_price" value="{{ $product->product_price }}" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">
        Update Product
    </button>
</form>

@endsection