<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\DB;

/**
 * Transaction Service
 * 
 * Handles all transaction-related operations with database transaction safety.
 * Ensures atomic operations for POS transactions - either all operations succeed
 * or all are rolled back.
 * 
 * Key Features:
 * - Atomic transaction creation with items
 * - Automatic stock deduction
 * - Business ID enforcement
 * - Rollback on any failure
 */
class TransactionService
{
    /**
     * Create a new transaction with items.
     * 
     * This method wraps the entire transaction creation process in a database
     * transaction to ensure data integrity. If any step fails, all changes
     * are rolled back.
     * 
     * @param array $data Transaction data
     * @param array $items Array of transaction items
     * @param int $businessId Business ID for scoping
     * @return Transaction The created transaction
     * @throws Exception If transaction fails
     * 
     * @example
     * $transaction = $transactionService->createTransaction(
     *     [
     *         'payment_method' => 'cash',
     *         'total_price' => 50000,
     *     ],
     *     [
     *         ['product_id' => 1, 'quantity' => 2, 'price' => 25000],
     *     ],
     *     1 // business_id
     * );
     */
    public function createTransaction(array $data, array $items, int $businessId): Transaction
    {
        return DB::transaction(function () use ($data, $items, $businessId) {
            // Create transaction record
            $transaction = Transaction::create([
                'total_price' => $data['total_price'],
                'payment_method' => $data['payment_method'],
                'business_id' => $businessId,
            ]);

            // Process each transaction item
            foreach ($items as $item) {
                // Create transaction item
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'business_id' => $businessId,
                ]);

                // Deduct product stock
                $product = Product::findOrFail($item['product_id']);
                
                // Validate stock availability
                if ($product->stock < $item['quantity']) {
                    throw new Exception(
                        "Insufficient stock for product: {$product->name}. " .
                        "Available: {$product->stock}, Requested: {$item['quantity']}"
                    );
                }

                // Update stock
                $product->decrement('stock', $item['quantity']);
            }

            return $transaction;
        });
    }

    /**
     * Create multiple transactions in a batch.
     * 
     * All transactions are created within a single database transaction.
     * If any transaction fails, all are rolled back.
     * 
     * @param array $transactions Array of transaction data
     * @param int $businessId Business ID for scoping
     * @return array Array of created transactions
     * @throws Exception If any transaction fails
     */
    public function createBatchTransactions(array $transactions, int $businessId): array
    {
        return DB::transaction(function () use ($transactions, $businessId) {
            $createdTransactions = [];

            foreach ($transactions as $transactionData) {
                $createdTransactions[] = $this->createTransaction(
                    $transactionData['data'],
                    $transactionData['items'],
                    $businessId
                );
            }

            return $createdTransactions;
        });
    }

    /**
     * Void a transaction and restore product stock.
     * 
     * This method reverses a transaction by:
     * 1. Restoring stock for all items
     * 2. Deleting transaction items
     * 3. Deleting the transaction
     * 
     * All operations are wrapped in a database transaction.
     * 
     * @param Transaction $transaction The transaction to void
     * @return bool True on success
     * @throws Exception If void fails
     */
    public function voidTransaction(Transaction $transaction): bool
    {
        return DB::transaction(function () use ($transaction) {
            // Restore stock for each item
            foreach ($transaction->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increment('stock', $item->quantity);
                }
            }

            // Delete transaction items
            $transaction->items()->delete();

            // Delete transaction
            $transaction->delete();

            return true;
        });
    }

    /**
     * Get transaction statistics for a business.
     * 
     * @param int $businessId Business ID
     * @param string|null $startDate Start date (Y-m-d)
     * @param string|null $endDate End date (Y-m-d)
     * @return array Statistics
     */
    public function getStatistics(int $businessId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Transaction::where('business_id', $businessId);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $totalTransactions = $query->count();
        $totalRevenue = $query->sum('total_price');
        $averageTransaction = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

        // Get payment method breakdown
        $paymentMethods = $query->selectRaw('payment_method, COUNT(*) as count, SUM(total_price) as total')
            ->groupBy('payment_method')
            ->get()
            ->map(function ($item) {
                return [
                    'method' => $item->payment_method,
                    'count' => $item->count,
                    'total' => $item->total,
                ];
            });

        return [
            'total_transactions' => $totalTransactions,
            'total_revenue' => $totalRevenue,
            'average_transaction' => round($averageTransaction, 2),
            'payment_methods' => $paymentMethods,
            'period' => [
                'start' => $startDate,
                'end' => $endDate,
            ],
        ];
    }
}
