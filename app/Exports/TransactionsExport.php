<?php

namespace App\Exports;

use App\Models\ReportSetting;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping, WithTitle
{
    protected $transactions;
    protected $settings;

    public function __construct($transactions, $settings)
    {
        $this->transactions = $transactions;
        $this->settings = $settings;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return $this->transactions;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'ID Transaksi',
            'Tanggal',
            'Total Harga',
            'Metode Pembayaran',
            'Jumlah Items',
        ];
    }

    /**
     * @param mixed $transaction
     * @return array
     */
    public function map($transaction): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            '#' . $transaction->id,
            $transaction->created_at->format('d M Y H:i'),
            $transaction->total_price,
            ucfirst(str_replace('_', ' ', $transaction->payment_method)),
            $transaction->items->sum('quantity'),
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Transaksi';
    }
}
