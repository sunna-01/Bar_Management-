<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistiques
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock_quantity');
        $totalStockValue = Product::sum(DB::raw('stock_quantity * selling_price'));
        
        // Ventes du jour
        $todaySales = Sale::whereDate('sale_date', today())->sum('final_amount');
        $todaySalesCount = Sale::whereDate('sale_date', today())->count();
        
        // Produits les plus vendus (dernier mois)
        $topProducts = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->where('sale_items.created_at', '>=', now()->subDays(30))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        // Alertes de stock (stock bas mais > 0)
        $stockAlerts = Product::whereRaw('stock_quantity <= alert_threshold')
            ->where('stock_quantity', '>', 0)
            ->get();
        
        // Produits en rupture (stock = 0)
        $outOfStock = Product::where('stock_quantity', 0)->count();
        
        // Total des alertes (stock bas + rupture)
        $lowStockCount = $stockAlerts->count() + $outOfStock;
        
        // Chiffre d'affaires du mois
        $monthlyRevenue = Sale::whereMonth('sale_date', now()->month)
            ->whereYear('sale_date', now()->year)
            ->sum('final_amount');
        
        // ========== DONNÉES POUR LES GRAPHIQUES ==========
        
        // Données pour le graphique des ventes (7 derniers jours)
        $salesLast7Days = Sale::select(
                DB::raw('DATE(sale_date) as date'),
                DB::raw('SUM(final_amount) as total')
            )
            ->where('sale_date', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        $chartLabels = $salesLast7Days->pluck('date')->map(function($date) {
            return date('d/m', strtotime($date));
        });
        $chartData = $salesLast7Days->pluck('total');
        
        // Top 5 produits pour le graphique
        $topProductsData = DB::table('sale_items')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as total_sold'))
            ->where('sale_items.created_at', '>=', now()->subDays(30))
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
        
        $topProductsLabels = $topProductsData->pluck('name');
        $topProductsValues = $topProductsData->pluck('total_sold');
        
        return view('dashboard', compact(
            'totalProducts',
            'totalStock',
            'totalStockValue',
            'todaySales',
            'todaySalesCount',
            'topProducts',
            'stockAlerts',
            'lowStockCount',
            'outOfStock',
            'monthlyRevenue',
            'chartLabels',
            'chartData',
            'topProductsLabels',
            'topProductsValues'
        ));
    }
}