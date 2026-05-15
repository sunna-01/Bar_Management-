<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\InventoryItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('inventories.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.actual_stock' => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Créer l'inventaire
            $inventory = Inventory::create([
                'inventory_date' => date('Y-m-d H:i:s'), 
                'user_id' => auth()->id(),
                'notes' => $request->notes,
            ]);

            $hasDifferences = false;

            // Créer les lignes d'inventaire
            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                $theoreticalStock = $product->stock_quantity;
                $actualStock = $item['actual_stock'];
                $difference = $theoreticalStock - $actualStock;

                if ($difference != 0) {
                    $hasDifferences = true;
                }

                InventoryItem::create([
                    'inventory_id' => $inventory->id,
                    'product_id' => $product->id,
                    'theoretical_stock' => $theoreticalStock,
                    'actual_stock' => $actualStock,
                    'difference' => $difference,
                    'notes' => $item['notes'] ?? null,
                ]);

                // Mettre à jour le stock réel
                $product->update(['stock_quantity' => $actualStock]);
                $product->checkAlert();
            }

            DB::commit();

            $message = $hasDifferences 
                ? 'Inventaire enregistré avec succès ! Des écarts ont été détectés.' 
                : 'Inventaire enregistré avec succès ! Aucun écart détecté.';

            return redirect()->route('inventories.show', $inventory)->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Erreur : ' . $e->getMessage());
        }
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['items.product', 'user']);
        
        $totalTheoretical = $inventory->items->sum('theoretical_stock');
        $totalActual = $inventory->items->sum('actual_stock');
        $totalDifference = $inventory->items->sum('difference');
        
        return view('inventories.show', compact('inventory', 'totalTheoretical', 'totalActual', 'totalDifference'));
    }

    public function generatePDF(Inventory $inventory)
{
    $inventory->load(['items.product', 'user']);
    
    $totalTheoretical = $inventory->items->sum('theoretical_stock');
    $totalActual = $inventory->items->sum('actual_stock');
    $totalDifference = $inventory->items->sum('difference');
    
    $pdf = Pdf::loadView('inventories.pdf', compact('inventory', 'totalTheoretical', 'totalActual', 'totalDifference'));
    
    return $pdf->download('inventaire-' . $inventory->id . '.pdf');
}

public function destroy(Inventory $inventory)
{
    // Vérifier que l'utilisateur est admin
    if (!auth()->user()->hasRole('admin')) {
        abort(403, 'Seul l\'administrateur peut supprimer un inventaire.');
    }
    
    DB::beginTransaction();
    
    try {
        // Restaurer l'ancien stock ? Non, on garde le stock actuel
        // On supprime simplement l'inventaire
        $inventory->items()->delete();
        $inventory->delete();
        
        DB::commit();
        
        return redirect()->route('inventories.index')
            ->with('success', 'Inventaire supprimé avec succès !');
            
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Erreur : ' . $e->getMessage());
    }
}
}