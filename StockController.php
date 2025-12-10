<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $movements = StockMovement::with('product')->orderBy('created_at','desc')->get();
        return view('Stocks.index', compact('movements'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('Stocks.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'movement_type' => 'required|in:in,out,set',
            'quantity' => 'required|integer',
            'note' => 'nullable|string',
        ]);

        $product = Product::findOrFail($data['product_id']);

        // adjust stock
        if ($data['movement_type'] === 'in') {
            $product->stock += abs($data['quantity']);
        } elseif ($data['movement_type'] === 'out') {
            $product->stock -= abs($data['quantity']);
            if ($product->stock < 0) $product->stock = 0;
        } else { // set
            $product->stock = $data['quantity'];
        }

        $product->save();

        $movement = StockMovement::create([
            'product_id' => $product->id,
            'quantity' => $data['quantity'],
            'movement_type' => $data['movement_type'],
            'note' => $data['note'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('stocks.index')->with('success','Stok diperbarui');
    }

    public function destroy(StockMovement $movement)
    {
        // Note: not reversing stock automatically to avoid unexpected changes.
        $movement->delete();
        return redirect()->route('stocks.index')->with('success','Catatan stok dihapus');
    }
}
