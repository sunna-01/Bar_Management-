<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $products = Product::with('packaging')->where('is_active', true)->get();
        return view('sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,card,transfer',
            'discount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $totalAmount = 0;
            $items = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                
                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Stock insuffisant pour {$product->name}");
                }

                $subtotal = $product->selling_price * $item['quantity'];
                $totalAmount += $subtotal;

                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->selling_price,
                    'subtotal' => $subtotal,
                ];
            }

            $finalAmount = $totalAmount - ($request->discount ?? 0);

            // Créer la vente
            $sale = Sale::create([
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                'total_amount' => $totalAmount,
                'discount' => $request->discount ?? 0,
                'final_amount' => $finalAmount,
                'payment_method' => $request->payment_method,
                'sale_date' => now(),
                'user_id' => auth()->id(),
                'notes' => $request->notes,
            ]);

            // Créer les lignes de vente et diminuer le stock
            foreach ($items as $item) {
                $sale->items()->create($item);
                
                $product = Product::find($item['product_id']);
                $product->decrement('stock_quantity', $item['quantity']);
            }

            DB::commit();

            // Synchroniser les notifications après la vente
            \Artisan::call('notifications:sync-stock');

            return redirect()->route('sales.show', $sale)->with('success', 'Vente enregistrée avec succès !');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['items.product', 'user']);
        return view('sales.show', compact('sale'));
    }

    public function generatePDF(Sale $sale)
    {
        $sale->load(['items.product', 'user']);
        
        $pdf = Pdf::loadView('sales.pdf', compact('sale'));
        
        return $pdf->download('facture-' . $sale->invoice_number . '.pdf');
    }

    public function generateReceipt(Sale $sale)
    {
        $sale->load(['items.product', 'user']);
        
        $pdf = Pdf::loadView('sales.receipt', compact('sale'));
        
        return $pdf->download('ticket-' . $sale->invoice_number . '.pdf');
    }
}