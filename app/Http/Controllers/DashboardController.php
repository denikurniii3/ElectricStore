<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCategories = Category::count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSalesCount = Sale::count();
        $totalRevenue = (float) Sale::sum('total_price');
        $todayRevenue = (float) Sale::whereDate('sale_date', now()->toDateString())->sum('total_price');
        $todaySalesCount = Sale::whereDate('sale_date', now()->toDateString())->count();

        $lowStockProducts = Product::with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentSales = Sale::with('customer')
            ->withCount('saleDetails')
            ->latest('sale_date')
            ->latest('id')
            ->limit(5)
            ->get();

        $topProducts = SaleDetail::select(
            'product_id',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_amount')
        )
            ->with('product.category')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'totalCustomers',
            'totalSalesCount',
            'totalRevenue',
            'todayRevenue',
            'todaySalesCount',
            'lowStockProducts',
            'recentSales',
            'topProducts'
        ));
    }
}
