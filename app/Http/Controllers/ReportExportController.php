<?php

namespace App\Http\Controllers;

use App\Models\ReportSetting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransactionsExport;

class ReportExportController extends Controller
{
    /**
     * Show export settings page.
     */
    public function settings(): View
    {
        $businessId = auth()->user()->business_id;
        $settings = ReportSetting::getForBusiness($businessId);

        return view('reports.settings', compact('settings'));
    }

    /**
     * Save report settings.
     */
    public function saveSettings(Request $request)
    {
        $businessId = auth()->user()->business_id;

        $request->validate([
            'report_title' => ['required', 'string', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'business_address' => ['nullable', 'string'],
            'business_phone' => ['nullable', 'string', 'max:50'],
            'show_logo' => ['boolean'],
            'show_address' => ['boolean'],
            'show_payment_breakdown' => ['boolean'],
            'currency_format' => ['required', 'string', 'max:10'],
            'footer_note' => ['nullable', 'string'],
        ]);

        ReportSetting::updateOrCreate(
            ['business_id' => $businessId],
            $request->only([
                'report_title',
                'business_name',
                'business_address',
                'business_phone',
                'show_logo',
                'show_address',
                'show_payment_breakdown',
                'currency_format',
                'footer_note',
            ])
        );

        return redirect()
            ->route('reports.settings')
            ->with('success', 'Pengaturan laporan berhasil disimpan!');
    }

    /**
     * Export transactions to PDF.
     */
    public function exportPdf(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $settings = ReportSetting::getForBusiness($businessId);

        // Get date range
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Get transactions
        $transactions = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items.product')
            ->latest()
            ->get();

        // Calculate summary
        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();
        $totalItems = $transactions->sum(function ($t) {
            return $t->items->sum('quantity');
        });

        // Payment breakdown
        $paymentBreakdown = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('payment_method')
            ->get();

        // Generate business name from settings or use default
        $businessName = $settings->business_name ?? auth()->user()->business->name;

        $pdf = Pdf::loadView('reports.pdf', compact(
            'transactions',
            'settings',
            'businessName',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions',
            'totalItems',
            'paymentBreakdown'
        ));

        $filename = sprintf(
            '%s_%s_%s.pdf',
            str_replace(' ', '_', $settings->report_title),
            $startDate,
            $endDate
        );

        return $pdf->download($filename);
    }

    /**
     * Export transactions to Excel.
     */
    public function exportExcel(Request $request)
    {
        $businessId = auth()->user()->business_id;
        $settings = ReportSetting::getForBusiness($businessId);

        // Get date range
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Get transactions
        $transactions = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items.product')
            ->latest()
            ->get();

        $filename = sprintf(
            '%s_%s_%s.xlsx',
            str_replace(' ', '_', $settings->report_title),
            $startDate,
            $endDate
        );

        return Excel::download(
            new TransactionsExport($transactions, $settings),
            $filename
        );
    }
}
