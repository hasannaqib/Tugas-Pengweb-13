<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $stores = Store::orderBy('name')->get();
        return view('products.create', compact('stores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'store_id' => 'nullable|exists:stores,id',
        ]);

        Product::create($data);
        return redirect('/products');
    }

    public function edit(Product $product)
    {
        $stores = Store::orderBy('name')->get();
        return view('products.edit', compact('product','stores'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'store_id' => 'nullable|exists:stores,id',
        ]);

        $product->update($data);
        return redirect('/products');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect('/products');
    }
}