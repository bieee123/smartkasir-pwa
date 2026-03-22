<?php

namespace App\Http\Controllers;

use App\Models\ReportSetting;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ReportExportController extends Controller
{
    /**
     * Show report settings page.
     */
    public function settings(): View
    {
        $businessId = auth()->user()->business_id;
        
        // Use getForBusiness to auto-create if doesn't exist
        $settings = ReportSetting::getForBusiness($businessId);

        return view('reports.settings', compact('settings'));
    }

    /**
     * Save report settings.
     */
    public function saveSettings(Request $request): RedirectResponse
    {
        $businessId = auth()->user()->business_id;

        // Validate input
        $validated = $request->validate([
            'report_title' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'footer_note' => ['nullable', 'string', 'max:500'],
        ]);

        // Update or create settings
        ReportSetting::updateOrCreate(
            ['business_id' => $businessId],
            $validated
        );

        return redirect()
            ->route('reports.settings')
            ->with('success', 'Pengaturan laporan berhasil disimpan!');
    }

    /**
     * Export transactions to PDF.
     * 
     * Note: This is a placeholder. Full PDF export requires dompdf package.
     * Install with: composer require barryvdh/laravel-dompdf
     */
    public function exportPdf(Request $request)
    {
        $businessId = auth()->user()->business_id;
        
        // Get settings (auto-create if doesn't exist)
        $settings = ReportSetting::getForBusiness($businessId);

        // Get date range from request
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Get transactions scoped to business
        $transactions = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items.product')
            ->latest()
            ->get();

        // Calculate summary
        $totalRevenue = $transactions->sum('total_price');
        $totalTransactions = $transactions->count();

        // For now, return a simple view (PDF generation requires dompdf)
        return view('reports.pdf-preview', compact(
            'transactions',
            'settings',
            'startDate',
            'endDate',
            'totalRevenue',
            'totalTransactions'
        ));
    }

    /**
     * Export transactions to Excel.
     * 
     * Note: This is a placeholder. Full Excel export requires maatwebsite/excel package.
     * Install with: composer require maatwebsite/excel
     */
    public function exportExcel(Request $request)
    {
        $businessId = auth()->user()->business_id;
        
        // Get date range from request
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::today()->format('Y-m-d'));

        // Get transactions scoped to business
        $transactions = Transaction::where('business_id', $businessId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('items.product')
            ->latest()
            ->get();

        // For now, return CSV as fallback
        $filename = sprintf(
            'Laporan_Penjualan_%s_%s.csv',
            $startDate,
            $endDate
        );

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['No', 'ID Transaksi', 'Tanggal', 'Total Harga', 'Metode Pembayaran', 'Jumlah Items']);
            
            // Data
            $no = 1;
            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $no++,
                    '#' . $transaction->id,
                    $transaction->created_at->format('d M Y H:i'),
                    $transaction->total_price,
                    ucfirst(str_replace('_', ' ', $transaction->payment_method)),
                    $transaction->items->sum('quantity'),
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
