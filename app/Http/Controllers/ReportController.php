<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $sales = Sale::with(['customer', 'saleDetails.product'])
            ->whereDate('sale_date', '>=', $startDate)
            ->whereDate('sale_date', '<=', $endDate)
            ->orderByDesc('sale_date')
            ->orderByDesc('id')
            ->get();

        $totalRevenue = (float) $sales->sum('total_price');
        $totalTransactions = $sales->count();
        $totalItemsSold = $sales->sum(fn (Sale $sale) => $sale->saleDetails->sum('quantity'));

        return view('reports.sales', compact(
            'sales',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'totalItemsSold'
        ));
    }
}
