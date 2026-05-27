@extends('products.app')

@section('content')

<h2>Add New Product</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Product Code</label>
        <input type="text" name="product_code" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="product_name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Description</label>
         <input type="text" name="product_description" class="form-control">
    </div>

    <div class="mb-3">
        <label>Product Price</label>
        <input type="text" name="product_price" class="form-control">
    </div>

    <button type="submit" class="btn btn-success">
        Save Product
    </button>
</form>

@endsection