<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with(['product', 'supplier', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('stock-ins.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::with('packaging')->get();
        $suppliers = Supplier::all();
        return view('stock-ins.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:0',
            'pack_quantity' => 'nullable|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'entry_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::with('packaging')->find($request->product_id);
            
            // Calculer le nombre total de bouteilles
            $totalBottles = $request->quantity;
            
            if ($request->pack_quantity > 0 && $product->packaging) {
                $totalBottles += $request->pack_quantity * $product->packaging->unit_per_pack;
            }
            
            $totalPrice = $totalBottles * $request->unit_price;

            $stockIn = StockIn::create([
                'product_id' => $request->product_id,
                'supplier_id' => $request->supplier_id,
                'quantity' => $totalBottles,
                'pack_quantity' => $request->pack_quantity,
                'unit_price' => $request->unit_price,
                'total_price' => $totalPrice,
                'entry_date' => $request->entry_date,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
            ]);

            // Augmenter le stock du produit
            $product->increment('stock_quantity', $totalBottles);

            DB::commit();

            $message = "Entrée de stock enregistrée avec succès ! ";
            $message .= "Total: {$totalBottles} bouteilles";

            return redirect()->route('stock-ins.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(StockIn $stockIn)
    {
        $stockIn->load(['product', 'supplier', 'user']);
        return view('stock-ins.show', compact('stockIn'));
    }

    public function destroy(StockIn $stockIn)
    {
        DB::beginTransaction();

        try {
            // Diminuer le stock du produit
            $product = Product::find($stockIn->product_id);
            $product->decrement('stock_quantity', $stockIn->quantity);

            $stockIn->delete();

            DB::commit();

            return redirect()->route('stock-ins.index')
                ->with('success', 'Entrée de stock supprimée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }
}