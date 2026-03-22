<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $settings->report_title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #333; }
        .header h1 { font-size: 18px; margin-bottom: 5px; }
        .info { margin: 15px 0; padding: 10px; background-color: #f5f5f5; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #4f46e5; color: white; padding: 8px; text-align: left; }
        td { padding: 6px 8px; border-bottom: 1px solid #eee; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .summary { margin: 20px 0; }
        .summary table { background-color: #f9f9f9; }
        .summary th { text-align: center; }
        .summary td { text-align: right; }
        .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; text-align: center; font-size: 10px; color: #666; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 10px; background-color: #e0e7ff; color: #4f46e5; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $settings->report_title }}</h1>
        @if($settings->company_name)
            <div>{{ $settings->company_name }}</div>
        @endif
    </div>

    <div class="info">
        <strong>Periode:</strong> {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}<br>
        <strong>Tanggal Cetak:</strong> {{ \Carbon\Carbon::now()->format('d M Y H:i') }}
    </div>

    <div class="summary">
        <table>
            <thead>
                <tr>
                    <th>Total Transaksi</th>
                    <th>Total Omzet</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center;">{{ $totalTransactions }}</td>
                    <td style="text-align: right;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <h3>Daftar Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Metode</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr>
                    <td>#{{ $transaction->id }}</td>
                    <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                    <td><span class="badge">{{ ucfirst(str_replace('_', ' ', $transaction->payment_method)) }}</span></td>
                    <td style="text-align: right;">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">Tidak ada transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($settings->footer_note)
        <div class="footer">{{ $settings->footer_note }}</div>
    @endif
</body>
</html>
