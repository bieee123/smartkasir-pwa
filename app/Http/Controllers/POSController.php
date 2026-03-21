<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\TransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class POSController extends Controller
{
    /**
     * Display POS page with product list.
     */
    public function index(): View
    {
        // Get products for current business (automatically scoped)
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        // Get cart from session
        $cart = session()->get('cart', []);

        return view('pos.index', compact('products', 'cart'));
    }

    /**
     * Add product to cart.
     */
    public function addToCart(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Get product
        $product = Product::findOrFail($productId);

        // Validate stock
        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => "Stok {$product->name} tidak mencukupi!",
            ], 400);
        }

        // Get current cart
        $cart = session()->get('cart', []);

        // Check if product already in cart
        if (isset($cart[$productId])) {
            // Check total quantity
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$product->name} tidak mencukupi!",
                ], 400);
            }

            $cart[$productId]['quantity'] = $newQuantity;
            $cart[$productId]['subtotal'] = $newQuantity * $product->price;
        } else {
            // Add new product to cart
            $cart[$productId] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $quantity * $product->price,
                'stock' => $product->stock,
            ];
        }

        // Save cart to session
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk ditambahkan ke keranjang!',
            'cart' => $cart,
            'total' => $this->calculateTotal($cart),
        ]);
    }

    /**
     * Update cart item quantity.
     */
    public function updateCart(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Get product
        $product = Product::findOrFail($productId);

        // Validate stock
        if ($product->stock < $quantity) {
            return response()->json([
                'success' => false,
                'message' => "Stok {$product->name} tidak mencukupi!",
            ], 400);
        }

        // Get cart
        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ada di keranjang!',
            ], 404);
        }

        // Update quantity
        $cart[$productId]['quantity'] = $quantity;
        $cart[$productId]['subtotal'] = $quantity * $product->price;

        // Save cart
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Keranjang diperbarui!',
            'cart' => $cart,
            'total' => $this->calculateTotal($cart),
        ]);
    }

    /**
     * Remove item from cart.
     */
    public function removeFromCart(Request $request): JsonResponse
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = $request->product_id;

        // Get cart
        $cart = session()->get('cart', []);

        if (!isset($cart[$productId])) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ada di keranjang!',
            ], 404);
        }

        // Remove product
        unset($cart[$productId]);

        // Save cart
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Produk dihapus dari keranjang!',
            'cart' => $cart,
            'total' => $this->calculateTotal($cart),
        ]);
    }

    /**
     * Clear entire cart.
     */
    public function clearCart(): JsonResponse
    {
        session()->forget('cart');

        return response()->json([
            'success' => true,
            'message' => 'Keranjang dikosongkan!',
            'cart' => [],
            'total' => 0,
        ]);
    }

    /**
     * Process checkout.
     */
    public function checkout(Request $request): JsonResponse
    {
        $request->validate([
            'payment_method' => 'required|in:cash,debit_card,credit_card,qris,ewallet,bank_transfer',
        ]);

        // Get cart
        $cart = session()->get('cart', []);

        // Validate cart is not empty
        if (empty($cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Keranjang belanja kosong!',
            ], 400);
        }

        // Calculate total
        $totalPrice = $this->calculateTotal($cart);

        // Prepare items for transaction service
        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ];
        }

        try {
            // Use TransactionService for atomic transaction
            $transactionService = app(TransactionService::class);

            $transaction = $transactionService->createTransaction([
                'payment_method' => $request->payment_method,
                'total_price' => $totalPrice,
            ], $items, auth()->user()->business_id);

            // Clear cart after successful transaction
            session()->forget('cart');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'transaction_id' => $transaction->id,
                'total' => $totalPrice,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate total from cart.
     */
    private function calculateTotal(array $cart): float
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}
