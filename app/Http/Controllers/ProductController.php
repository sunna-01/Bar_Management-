<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Packaging;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['supplier', 'packaging'])->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $packagings = Packaging::all();
        return view('products.create', compact('suppliers', 'packagings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'packaging_id' => 'required|exists:packagings,id',
            'volume' => 'nullable|numeric',
            'volume_unit' => 'nullable|string|max:10',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'alert_threshold' => 'required|integer|min:0',
        ]);

        Product::create([
            'name' => $request->name,
            'category' => $request->category,
            'packaging_id' => $request->packaging_id,
            'volume' => $request->volume,
            'volume_unit' => $request->volume_unit ?? 'cl',
            'purchase_price' => $request->purchase_price,
            'selling_price' => $request->selling_price,
            'supplier_id' => $request->supplier_id,
            'stock_quantity' => 0,
            'alert_threshold' => $request->alert_threshold,
        ]);

        return redirect()->route('products.index')->with('success', 'Produit ajouté avec succès !');
    }

    public function edit(Product $product)
    {
        $suppliers = Supplier::all();
        $packagings = Packaging::all();
        return view('products.edit', compact('product', 'suppliers', 'packagings'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'packaging_id' => 'required|exists:packagings,id',
            'volume' => 'nullable|numeric',
            'volume_unit' => 'nullable|string|max:10',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
            'alert_threshold' => 'required|integer|min:0',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Produit modifié avec succès !');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produit supprimé avec succès !');
    }
}