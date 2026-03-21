<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $settings->report_title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #333;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
            color: #1a1a1a;
        }
        
        .business-info {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        
        .report-info {
            margin: 15px 0;
            padding: 10px;
            background-color: #f5f5f5;
            border-radius: 4px;
        }
        
        .report-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .report-info td {
            padding: 3px 0;
        }
        
        .report-info strong {
            width: 120px;
            display: inline-block;
        }
        
        .summary {
            margin: 20px 0;
        }
        
        .summary table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f9f9f9;
        }
        
        .summary th, .summary td {
            padding: 8px 12px;
            text-align: left;
            border: 1px solid #ddd;
        }
        
        .summary th {
            background-color: #4f46e5;
            color: white;
            font-weight: bold;
        }
        
        .summary td {
            text-align: right;
        }
        
        .transactions {
            margin-top: 20px;
        }
        
        .transactions table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }
        
        .transactions th {
            background-color: #4f46e5;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        
        .transactions td {
            padding: 6px 8px;
            border-bottom: 1px solid #eee;
        }
        
        .transactions tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .transactions tr:hover {
            background-color: #f0f0f0;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .payment-breakdown {
            margin-top: 20px;
        }
        
        .payment-breakdown table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .payment-breakdown th, .payment-breakdown td {
            padding: 6px 8px;
            border: 1px solid #ddd;
            text-align: left;
        }
        
        .payment-breakdown th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 10px;
            background-color: #e0e7ff;
            color: #4f46e5;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>{{ $settings->report_title }}</h1>
        <div class="business-info">
            <strong>{{ $businessName }}</strong>
            @if($settings->show_address && $settings->business_address)
                <br>{{ $settings->business_address }}
            @endif
            @if($settings->business_phone)
                <br>Telp: {{ $settings->business_phone }}
            @endif
        </div>
    </div>

    <!-- Report Info -->
    <div class="report-info">
        <table>
            <tr>
                <td><strong>Periode:</strong></td>
                <td>{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Cetak:</strong></td>
                <td>{{ \Carbon\Carbon::now()->format('d M Y H:i') }}</td>
            </tr>
        </table>
    </div>

    <!-- Summary -->
    <div class="summary">
        <table>
            <thead>
                <tr>
                    <th>Total Transaksi</th>
                    <th>Total Items Terjual</th>
                    <th>Total Omzet</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center">{{ $totalTransactions }}</td>
                    <td class="text-center">{{ $totalItems }}</td>
                    <td class="text-right">{{ $settings->currency_format }} {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Payment Breakdown -->
    @if($settings->show_payment_breakdown && $paymentBreakdown->count() > 0)
        <div class="payment-breakdown">
            <h3 style="margin-bottom: 10px; font-size: 13px;">Metode Pembayaran</h3>
            <table>
                <thead>
                    <tr>
                        <th>Metode</th>
                        <th class="text-center">Jumlah</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paymentBreakdown as $method)
                        <tr>
                            <td>
                                <span class="badge">{{ ucfirst(str_replace('_', ' ', $method->payment_method)) }}</span>
                            </td>
                            <td class="text-center">{{ $method->count }}</td>
                            <td class="text-right">{{ $settings->currency_format }} {{ number_format($method->total, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Transactions Table -->
    <div class="transactions">
        <h3 style="margin-bottom: 10px; font-size: 13px;">Daftar Transaksi</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">ID</th>
                    <th>Tanggal</th>
                    <th>Metode</th>
                    <th class="text-center">Items</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>#{{ $transaction->id }}</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <span class="badge">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</span>
                        </td>
                        <td class="text-center">{{ $transaction->items->sum('quantity') }}</td>
                        <td class="text-right">{{ $settings->currency_format }} {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 20px;">Tidak ada transaksi pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer -->
    @if($settings->footer_note)
        <div class="footer">
            {{ $settings->footer_note }}
        </div>
    @endif
</body>
</html>
