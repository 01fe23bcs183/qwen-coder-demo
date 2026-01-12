<?php

namespace App\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController
{
    public function index()
    {
        $products = Product::with(['images', 'category'])
                          ->where('status', 'active')
                          ->paginate(12);

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::with(['images', 'category', 'reviews.user'])->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = \App\Models\Brand::all();

        return view('products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'sku' => 'required|unique:products,sku',
            'quantity' => 'required|integer|min:0',
            'weight' => 'nullable|numeric',
            'status' => 'required|in:active,inactive,draft',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'featured' => 'boolean'
        ]);

        $validated['featured'] = $request->has('featured') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('products.index')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $brands = \App\Models\Brand::all();

        return view('products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'compare_price' => 'nullable|numeric|min:0',
            'sku' => 'required|unique:products,sku,'.$id,
            'quantity' => 'required|integer|min:0',
            'weight' => 'nullable|numeric',
            'status' => 'required|in:active,inactive,draft',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'required|exists:brands,id',
            'featured' => 'boolean'
        ]);

        $validated['featured'] = $request->has('featured') ? 1 : 0;

        $product->update($validated);

        return redirect()->route('products.show', $product->id)->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}