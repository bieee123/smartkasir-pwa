<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display reporting dashboard with summary.
     */
    public function index()
    {
        $businessId = auth()->user()->business_id;
        $today = Carbon::today();

        // Summary metrics for today
        $totalRevenue = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $today)
            ->sum('total_price');

        $totalTransactions = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $today)
            ->count();

        $totalProductsSold = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.business_id', $businessId)
            ->whereDate('transactions.created_at', $today)
            ->sum('transaction_items.quantity');

        // Recent transactions (last 10)
        $recentTransactions = Transaction::where('business_id', $businessId)
            ->with('items.product')
            ->latest()
            ->take(10)
            ->get();

        return view('reports.index', compact(
            'totalRevenue',
            'totalTransactions',
            'totalProductsSold',
            'recentTransactions'
        ));
    }

    /**
     * Display daily sales report.
     */
    public function daily(Request $request)
    {
        $businessId = auth()->user()->business_id;

        // Get date filter (default = today)
        $selectedDate = $request->input('date', Carbon::today()->format('Y-m-d'));
        $selectedDateCarbon = Carbon::parse($selectedDate);

        // Get transactions for selected date
        $transactions = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $selectedDateCarbon)
            ->with('items.product')
            ->latest()
            ->paginate(20);

        // Calculate totals for selected date
        $totalRevenue = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $selectedDateCarbon)
            ->sum('total_price');

        $totalTransactions = $transactions->total();

        $totalProductsSold = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.business_id', $businessId)
            ->whereDate('transactions.created_at', $selectedDateCarbon)
            ->sum('transaction_items.quantity');

        // Payment method breakdown
        $paymentMethods = Transaction::where('business_id', $businessId)
            ->whereDate('created_at', $selectedDateCarbon)
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('payment_method')
            ->get();

        return view('reports.daily', compact(
            'transactions',
            'totalRevenue',
            'totalTransactions',
            'totalProductsSold',
            'paymentMethods',
            'selectedDate'
        ));
    }

    /**
     * Display sales report with date range filter.
     */
    public function range(Request $request)
    {
        $businessId = auth()->user()->business_id;

        // Get date range filter
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        $startCarbon = Carbon::parse($startDate);
        $endCarbon = Carbon::parse($endDate);

        // Get transactions for date range
        $transactions = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startCarbon, $endCarbon])
            ->with('items.product')
            ->latest()
            ->paginate(20);

        // Calculate totals for date range
        $totalRevenue = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startCarbon, $endCarbon])
            ->sum('total_price');

        $totalTransactions = $transactions->total();

        $totalProductsSold = TransactionItem::join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.business_id', $businessId)
            ->whereBetween('transactions.created_at', [$startCarbon, $endCarbon])
            ->sum('transaction_items.quantity');

        // Payment method breakdown
        $paymentMethods = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startCarbon, $endCarbon])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('payment_method')
            ->get();

        return view('reports.range', compact(
            'transactions',
            'totalRevenue',
            'totalTransactions',
            'totalProductsSold',
            'paymentMethods',
            'startDate',
            'endDate'
        ));
    }
}
