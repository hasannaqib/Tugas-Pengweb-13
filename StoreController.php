<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::orderBy('created_at','desc')->get();
        return view('Stores.index', compact('stores'));
    }

    public function create()
    {
        return view('Stores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'address' => 'nullable|string',
        ]);

        Store::create($data);
        return redirect()->route('stores.index')->with('success','Toko dibuat');
    }

    public function edit(Store $store)
    {
        return view('Stores.edit', compact('store'));
    }

    public function update(Request $request, Store $store)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'address' => 'nullable|string',
        ]);

        $store->update($data);
        return redirect()->route('stores.index')->with('success','Toko diperbarui');
    }

    public function destroy(Store $store)
    {
        $store->delete();
        return redirect()->route('stores.index')->with('success','Toko dihapus');
    }
}
