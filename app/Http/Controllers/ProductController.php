<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        //
         $products = Product::latest()->paginate(5);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        //
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) : RedirectResponse
    {
        //
        $request->validate([
        'product_code'        => 'required|unique:products',
        'product_name'        => 'required',
        'product_description' => 'required',
        'product_price'       => 'required|numeric',
    ]);
    Product::create($request->all());
    return redirect()->route('products.index')
                     ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product) : View
    {
        //
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product) : View
    {
        //
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product) : RedirectResponse
    {
        //
        $request->validate([
        'product_code'        => 'required|unique:products,product_code,' . $product->id,
        'product_name'        => 'required',
        'product_description' => 'required',
        'product_price'       => 'required|numeric',
    ]);
    $product->update($request->all());
    return redirect()->route('products.index')
                     ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product) : RedirectResponse
    {
        //
        $product->delete();
    return redirect()->route('products.index')
                     ->with('success', 'Product deleted successfully.');
    }
}
