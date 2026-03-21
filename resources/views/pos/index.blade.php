<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kasir / POS') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex gap-6 h-[calc(100vh-180px)]">
                
                <!-- Product List (Left Side - 70%) -->
                <div class="flex-1 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 h-full overflow-y-auto">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Produk</h3>
                        
                        @if($products->count() > 0)
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach($products as $product)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-lg transition duration-200 cursor-pointer bg-white"
                                         onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})">
                                        
                                        <!-- Product Info -->
                                        <div class="text-sm font-medium text-gray-900 mb-2 truncate">
                                            {{ $product->name }}
                                        </div>
                                        
                                        <!-- Category Badge -->
                                        @if($product->category)
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 mb-2 block">
                                                {{ $product->category->name }}
                                            </span>
                                        @endif
                                        
                                        <!-- Price -->
                                        <div class="text-indigo-600 font-bold mb-2">
                                            Rp {{ number_format($product->price, 0, ',', '.') }}
                                        </div>
                                        
                                        <!-- Stock -->
                                        <div class="text-xs {{ $product->stock > 10 ? 'text-green-600' : ($product->stock > 0 ? 'text-yellow-600' : 'text-red-600') }}">
                                            Stok: {{ $product->stock }}
                                        </div>
                                        
                                        <!-- Add Button -->
                                        <button class="mt-3 w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2 px-3 rounded transition duration-200">
                                            + Tambah
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-12">
                                <p class="text-gray-500">Belum ada produk tersedia.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Cart Sidebar (Right Side - 30%) -->
                <div class="w-1/3 bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">
                            🛒 Keranjang Belanja
                        </h3>
                    </div>

                    <!-- Cart Items -->
                    <div class="flex-1 overflow-y-auto p-4" id="cart-items">
                        @if(count($cart) > 0)
                            @foreach($cart as $item)
                                <div class="cart-item border-b border-gray-200 py-3" data-product-id="{{ $item['product_id'] }}">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-gray-900">{{ $item['name'] }}</div>
                                            <div class="text-xs text-gray-500">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                                        </div>
                                        <button onclick="removeFromCart({{ $item['product_id'] }})" 
                                                class="text-red-600 hover:text-red-800 text-xs ml-2">
                                            ✕
                                        </button>
                                    </div>
                                    
                                    <!-- Quantity Controls -->
                                    <div class="flex items-center gap-2">
                                        <button onclick="updateQuantity({{ $item['product_id'] }}, {{ $item['quantity'] - 1 }})" 
                                                class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center text-gray-700 font-bold">
                                            -
                                        </button>
                                        <input type="number" 
                                               value="{{ $item['quantity'] }}" 
                                               min="1"
                                               onchange="updateQuantity({{ $item['product_id'] }}, this.value)"
                                               class="w-16 text-center border border-gray-300 rounded py-1 text-sm">
                                        <button onclick="updateQuantity({{ $item['product_id'] }}, {{ $item['quantity'] + 1 }})" 
                                                class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center text-gray-700 font-bold">
                                            +
                                        </button>
                                        <span class="text-xs text-gray-500 ml-auto">
                                            Stok: {{ $item['stock'] }}
                                        </span>
                                    </div>
                                    
                                    <!-- Subtotal -->
                                    <div class="text-right text-sm font-medium text-indigo-600 mt-2">
                                        Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-8 text-gray-500">
                                Keranjang masih kosong
                            </div>
                        @endif
                    </div>

                    <!-- Cart Summary -->
                    <div class="border-t border-gray-200 p-4 bg-gray-50">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-gray-600">Total</span>
                            <span class="text-2xl font-bold text-indigo-600" id="cart-total">
                                Rp {{ number_format(array_sum(array_column($cart, 'subtotal')), 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Metode Pembayaran
                            </label>
                            <select id="payment-method" class="w-full border border-gray-300 rounded-md py-2 px-3 text-sm">
                                <option value="cash">Tunai</option>
                                <option value="debit_card">Kartu Debit</option>
                                <option value="credit_card">Kartu Kredit</option>
                                <option value="qris">QRIS</option>
                                <option value="ewallet">E-Wallet</option>
                                <option value="bank_transfer">Transfer Bank</option>
                            </select>
                        </div>

                        <!-- Checkout Button -->
                        <button onclick="checkout()" 
                                id="checkout-btn"
                                class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 disabled:bg-gray-400 disabled:cursor-not-allowed">
                            💳 Bayar Sekarang
                        </button>

                        <!-- Clear Cart -->
                        <button onclick="clearCart()" 
                                class="w-full mt-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg transition duration-200">
                            🗑️ Kosongkan Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-4 right-4 hidden">
        <div class="bg-gray-800 text-white px-6 py-3 rounded-lg shadow-lg">
            <span id="toast-message"></span>
        </div>
    </div>

    <!-- JavaScript for Cart -->
    <script>
        // Cart data
        let cart = @json($cart);
        let total = {{ array_sum(array_column($cart, 'subtotal')) }};

        // Add to cart
        function addToCart(productId, productName, price, stock) {
            fetch('{{ route("pos.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: 1
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cart = data.cart;
                    total = data.total;
                    updateCartUI();
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan!', 'error');
            });
        }

        // Update quantity
        function updateQuantity(productId, quantity) {
            if (quantity < 1) {
                removeFromCart(productId);
                return;
            }

            fetch('{{ route("pos.update") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cart = data.cart;
                    total = data.total;
                    updateCartUI();
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan!', 'error');
            });
        }

        // Remove from cart
        function removeFromCart(productId) {
            if (!confirm('Hapus produk dari keranjang?')) {
                return;
            }

            fetch('{{ route("pos.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    product_id: productId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cart = data.cart;
                    total = data.total;
                    updateCartUI();
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan!', 'error');
            });
        }

        // Clear cart
        function clearCart() {
            if (!confirm('Kosongkan seluruh keranjang?')) {
                return;
            }

            fetch('{{ route("pos.clear") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    cart = {};
                    total = 0;
                    updateCartUI();
                    showToast(data.message, 'success');
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        // Checkout
        function checkout() {
            if (Object.keys(cart).length === 0) {
                showToast('Keranjang masih kosong!', 'error');
                return;
            }

            const paymentMethod = document.getElementById('payment-method').value;
            const checkoutBtn = document.getElementById('checkout-btn');
            
            // Disable button during checkout
            checkoutBtn.disabled = true;
            checkoutBtn.innerHTML = '⏳ Memproses...';

            fetch('{{ route("pos.checkout") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    payment_method: paymentMethod
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('✅ Transaksi berhasil! Total: Rp ' + data.total.toLocaleString('id-ID'), 'success');
                    cart = {};
                    total = 0;
                    updateCartUI();
                    
                    // Reload page after 2 seconds
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    showToast(data.message, 'error');
                    checkoutBtn.disabled = false;
                    checkoutBtn.innerHTML = '💳 Bayar Sekarang';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Terjadi kesalahan!', 'error');
                checkoutBtn.disabled = false;
                checkoutBtn.innerHTML = '💳 Bayar Sekarang';
            });
        }

        // Update cart UI
        function updateCartUI() {
            const cartItemsContainer = document.getElementById('cart-items');
            const cartTotalElement = document.getElementById('cart-total');
            
            if (Object.keys(cart).length === 0) {
                cartItemsContainer.innerHTML = '<div class="text-center py-8 text-gray-500">Keranjang masih kosong</div>';
            } else {
                let html = '';
                for (let productId in cart) {
                    const item = cart[productId];
                    html += `
                        <div class="cart-item border-b border-gray-200 py-3" data-product-id="${productId}">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900">${item.name}</div>
                                    <div class="text-xs text-gray-500">Rp ${item.price.toLocaleString('id-ID')}</div>
                                </div>
                                <button onclick="removeFromCart(${productId})" 
                                        class="text-red-600 hover:text-red-800 text-xs ml-2">
                                            ✕
                                </button>
                            </div>
                            
                            <div class="flex items-center gap-2">
                                <button onclick="updateQuantity(${productId}, ${item.quantity - 1})" 
                                        class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center text-gray-700 font-bold">
                                    -
                                </button>
                                <input type="number" 
                                       value="${item.quantity}" 
                                       min="1"
                                       onchange="updateQuantity(${productId}, this.value)"
                                       class="w-16 text-center border border-gray-300 rounded py-1 text-sm">
                                <button onclick="updateQuantity(${productId}, ${item.quantity + 1})" 
                                        class="w-8 h-8 bg-gray-200 hover:bg-gray-300 rounded flex items-center justify-center text-gray-700 font-bold">
                                    +
                                </button>
                                <span class="text-xs text-gray-500 ml-auto">
                                    Stok: ${item.stock}
                                </span>
                            </div>
                            
                            <div class="text-right text-sm font-medium text-indigo-600 mt-2">
                                Subtotal: Rp ${item.subtotal.toLocaleString('id-ID')}
                            </div>
                        </div>
                    `;
                }
                cartItemsContainer.innerHTML = html;
            }
            
            cartTotalElement.textContent = 'Rp ' + total.toLocaleString('id-ID');
            
            // Update checkout button state
            const checkoutBtn = document.getElementById('checkout-btn');
            checkoutBtn.disabled = Object.keys(cart).length === 0;
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toast-message');
            
            toastMessage.textContent = message;
            toast.className = `fixed bottom-4 right-4 ${type === 'success' ? 'bg-green-600' : 'bg-red-600'} text-white px-6 py-3 rounded-lg shadow-lg transition-opacity duration-300`;
            toast.classList.remove('hidden');
            
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }
    </script>
</x-app-layout>
