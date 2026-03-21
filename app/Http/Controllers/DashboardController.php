<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with analytics.
     */
    public function index(): View
    {
        $businessId = auth()->user()->business_id;
        $today = Carbon::today();

        // Summary metrics for today
        $todayRevenue = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $today)
            ->sum('total_price');

        $todayTransactions = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $today)
            ->count();

        $todayProductsSold = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.business_id', $businessId)
            ->whereDate('transactions.created_at', $today)
            ->sum('transaction_items.quantity');

        // Get recent transactions
        $recentTransactions = Transaction::where('business_id', $businessId)
            ->with('items.product')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'todayRevenue',
            'todayTransactions',
            'todayProductsSold',
            'recentTransactions'
        ));
    }

    /**
     * Get sales data for the last 7 days (API for Chart.js).
     */
    public function salesData(): JsonResponse
    {
        $businessId = auth()->user()->business_id;
        $startDate = Carbon::today()->subDays(6); // Last 7 days including today
        $endDate = Carbon::today();

        // Get sales data grouped by date
        $salesData = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Format data for Chart.js
        $formattedData = [];
        $currentDate = Carbon::parse($startDate);

        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            $label = $currentDate->format('d M');

            // Find matching data or use 0
            $matchingData = $salesData->firstWhere('date', $dateStr);
            $total = $matchingData ? (float) $matchingData->total : 0;

            $formattedData[] = [
                'date' => $dateStr,
                'label' => $label,
                'total' => $total,
            ];

            $currentDate->addDay();
        }

        return response()->json($formattedData);
    }

    /**
     * Get top selling products (API).
     */
    public function topProducts(): JsonResponse
    {
        $businessId = auth()->user()->business_id;

        // Get top 5 products by quantity sold
        $topProducts = TransactionItem::join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.business_id', $businessId)
            ->selectRaw('products.id, products.name, SUM(transaction_items.quantity) as total_sold, SUM(transaction_items.price * transaction_items.quantity) as total_revenue')
            ->groupBy('products.id', 'products.name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return response()->json($topProducts);
    }
}
