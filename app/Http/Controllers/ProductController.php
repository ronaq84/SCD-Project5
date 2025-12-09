<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // FRONTEND DISPLAY
    public function frontendProducts()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }

    // ADMIN LIST
    public function index()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    // CREATE FORM
    public function create()
    {
        return view('admin.products.create');
    }

    // STORE PRODUCT
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'required'
        ]);

        Product::create($request->all());

        return redirect('/admin/products')->with('success', 'Product Added!');
    }

    // EDIT FORM
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    // UPDATE PRODUCT
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric',
            'image' => 'required'
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());

        return redirect('/admin/products')->with('success', 'Product Updated!');
    }

    // DELETE
    public function destroy(string $id)
    {
        Product::findOrFail($id)->delete();
        return redirect('/admin/products')->with('success', 'Product Deleted!');
    }
}
