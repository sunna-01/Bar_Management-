<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesExport;
use App\Exports\StockExport;

class ReportController extends Controller
{
    public function index()
    {
        // Statistiques globales
        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('final_amount');
        $totalProducts = Product::count();
        $totalStockValue = Product::sum(DB::raw('stock_quantity * selling_price'));
        
        // Ventes par mois (12 derniers mois)
        $monthlySales = Sale::select(
                DB::raw('DATE_FORMAT(sale_date, "%Y-%m") as month'),
                DB::raw('SUM(final_amount) as total')
            )
            ->where('sale_date', '>=', now()->subMonths(12))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        // Top 10 produits les plus vendus
        $topProducts = SaleItem::select(
                'products.name',
                DB::raw('SUM(sale_items.quantity) as total_quantity'),
                DB::raw('SUM(sale_items.subtotal) as total_revenue')
            )
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();
        
        // Ventes par jour (30 derniers jours)
        $dailySales = Sale::select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('SUM(final_amount) as total')
            )
            ->where('sale_date', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('reports.index', compact(
            'totalSales', 'totalRevenue', 'totalProducts', 'totalStockValue',
            'monthlySales', 'topProducts', 'dailySales'
        ));
    }
    
    public function sales()
    {
        $sales = Sale::with('user')->orderBy('sale_date', 'desc')->paginate(20);
        return view('reports.sales', compact('sales'));
    }
    
    public function stock()
    {
        $products = Product::with(['supplier', 'packaging'])
            ->orderBy('name')
            ->get();
        
        $totalStock = $products->sum('stock_quantity');
        $totalValue = $products->sum(function($p) {
            return $p->stock_quantity * $p->selling_price;
        });
        
        $lowStockProducts = $products->filter(function($p) {
            return $p->stock_quantity <= $p->alert_threshold;
        });
        
        return view('reports.stock', compact('products', 'totalStock', 'totalValue', 'lowStockProducts'));
    }
    
    public function profit()
    {
        // Calcul de la marge bénéficiaire par produit
        $products = Product::with(['stockIns'])
            ->where('is_active', true)
            ->get();
        
        $profitData = [];
        $totalProfit = 0;
        
        foreach ($products as $product) {
            $totalSold = $product->saleItems()->sum('quantity');
            $totalRevenue = $product->saleItems()->sum('subtotal');
            $averagePurchasePrice = $product->average_purchase_price;
            $totalCost = $totalSold * $averagePurchasePrice;
            $profit = $totalRevenue - $totalCost;
            $totalProfit += $profit;
            
            if ($totalSold > 0) {
                $profitData[] = (object)[
                    'name' => $product->name,
                    'total_sold' => $totalSold,
                    'total_revenue' => $totalRevenue,
                    'total_cost' => $totalCost,
                    'profit' => $profit,
                    'margin_percent' => $totalRevenue > 0 ? ($profit / $totalRevenue) * 100 : 0
                ];
            }
        }
        
        usort($profitData, function($a, $b) {
            return $b->profit <=> $a->profit;
        });
        
        return view('reports.profit', compact('profitData', 'totalProfit'));
    }
    
    public function exportSales()
    {
        return Excel::download(new SalesExport, 'ventes-' . date('Y-m-d') . '.xlsx');
    }
    
    public function exportStock()
    {
        return Excel::download(new StockExport, 'stock-' . date('Y-m-d') . '.xlsx');
    }
}