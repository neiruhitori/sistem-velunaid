@extends('layouts.app')

@section('title', $game->gameMaster->name . ' - Velunaid Store')

@section('content')
<div class="bg-gradient-to-b from-blue-600 to-purple-600 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="text-white hover:text-gray-200 inline-flex items-center mb-4">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left Column - Game Info -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-20">
                @if($game->image)
                    <img src="{{ $game->image }}" 
                         alt="{{ $game->gameMaster->name }}" 
                         class="w-full rounded-lg mb-4">
                @else
                    <div class="w-full h-64 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg mb-4 flex items-center justify-center">
                        <i class="fas fa-gamepad text-white text-6xl"></i>
                    </div>
                @endif
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">
                    {{ $game->gameMaster->name }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mb-4">
                    <i class="fas fa-tag mr-2"></i>{{ $game->name }}
                </p>
                <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-4">
                    <p class="text-gray-700 dark:text-gray-300 text-sm">
                        {{ $game->description ?? $game->gameMaster->description }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Column - Order Form -->
        <div class="lg:col-span-2">
            <form id="orderForm" method="POST" action="#" class="space-y-6">
                @csrf
                <input type="hidden" name="game_id" value="{{ $game->id }}">
                <input type="hidden" name="game_product_id" id="selected_product_id">

                <!-- Step 1: Pilih Nominal -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3">1</span>
                        Pilih Nominal
                    </h2>
                    
                    @if($productsByType->count() > 0)
                        @foreach($productsByType as $type => $products)
                            <div class="mb-6">
                                <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-3">
                                    <i class="fas fa-gem mr-2 text-yellow-500"></i>{{ $type }}
                                </h3>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach($products as $product)
                                        <label class="product-option cursor-pointer">
                                            <input type="radio" name="product_id" value="{{ $product->id }}" 
                                                   data-price="{{ $product->price }}" 
                                                   data-name="{{ $product->product_name }}"
                                                   class="hidden product-radio" required>
                                            <div class="border-2 border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-blue-500 transition-all duration-200 hover:shadow-md product-card">
                                                <div class="text-center">
                                                    <div class="font-bold text-gray-800 dark:text-white mb-2">
                                                        {{ $product->product_name }}
                                                    </div>
                                                    <div class="text-blue-600 dark:text-blue-400 font-bold text-lg">
                                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                                    </div>
                                                    @if($product->description)
                                                        <div class="text-xs text-gray-500 dark:text-gray-400 mt-2">
                                                            {{ Str::limit($product->description, 40) }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fas fa-box-open text-4xl mb-3"></i>
                            <p>Produk belum tersedia</p>
                        </div>
                    @endif
                </div>

                <!-- Step 2: Masukkan Data Akun -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3">2</span>
                        Masukkan Data Akun
                    </h2>
                    
                    <div class="bg-yellow-50 dark:bg-yellow-900/30 border-l-4 border-yellow-500 p-4 mb-4">
                        <p class="text-sm text-yellow-800 dark:text-yellow-200">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Pastikan data yang Anda masukkan <strong>benar</strong>. Kesalahan input dapat menyebabkan proses top up gagal.
                        </p>
                    </div>

                    {{-- Include partial form berdasarkan transaction_type --}}
                    @if(view()->exists("product.forms.{$transactionType}"))
                        @include("product.forms.{$transactionType}")
                    @else
                        @include('product.forms.default')
                    @endif
                </div>

                <!-- Step 3: Informasi Kontak -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3">3</span>
                        Informasi Kontak
                    </h2>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="form-group">
                                <label for="customer_email" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="customer_email" id="customer_email" required
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="email@example.com">
                            </div>

                            <div class="form-group">
                                <label for="customer_phone" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                                    No. WhatsApp <span class="text-red-500">*</span>
                                </label>
                                <input type="tel" name="customer_phone" id="customer_phone" required
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="bg-blue-50 dark:bg-blue-900/30 rounded-lg p-4">
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                <i class="fas fa-info-circle mr-2"></i>
                                Informasi ini akan digunakan untuk mengirimkan notifikasi status pesanan Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Step 4: Metode Pembayaran -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center">
                        <span class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center mr-3">4</span>
                        Pilih Metode Pembayaran
                    </h2>
                    
                    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg p-6 text-white">
                        <div class="flex items-center mb-3">
                            <i class="fas fa-credit-card text-3xl mr-4"></i>
                            <div>
                                <h3 class="text-xl font-bold">Midtrans Payment Gateway</h3>
                                <p class="text-sm opacity-90">Transfer Bank, E-Wallet, Kartu Kredit, dll</p>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 mt-4">
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">BCA</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">Mandiri</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">BNI</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">BRI</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">GoPay</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">OVO</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">DANA</span>
                            <span class="bg-white/20 px-3 py-1 rounded-full text-xs">ShopeePay</span>
                        </div>
                    </div>
                </div>

                <!-- Order Summary & Submit -->
                <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 text-white">
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm opacity-90">Total Pembayaran</p>
                            <p class="text-3xl font-bold" id="totalPrice">Rp 0</p>
                            <p class="text-sm opacity-75" id="selectedProductName">Pilih produk terlebih dahulu</p>
                        </div>
                        <i class="fas fa-shopping-cart text-4xl opacity-50"></i>
                    </div>
                    
                    <button type="submit" id="submitBtn" disabled
                            class="w-full bg-white text-blue-600 font-bold py-4 px-6 rounded-lg hover:bg-gray-100 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-lock mr-2"></i>Bayar Sekarang
                    </button>
                    
                    <p class="text-xs text-center mt-3 opacity-75">
                        <i class="fas fa-shield-alt mr-1"></i>
                        Transaksi aman & terpercaya
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('orderForm');
    const productRadios = document.querySelectorAll('.product-radio');
    const totalPriceEl = document.getElementById('totalPrice');
    const selectedProductNameEl = document.getElementById('selectedProductName');
    const selectedProductIdInput = document.getElementById('selected_product_id');
    const submitBtn = document.getElementById('submitBtn');
    
    let selectedPrice = 0;
    let selectedProductName = '';
    
    // Handle product selection
    productRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // Remove active class from all cards
            document.querySelectorAll('.product-card').forEach(card => {
                card.classList.remove('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/30');
            });
            
            // Add active class to selected card
            const card = this.closest('.product-option').querySelector('.product-card');
            card.classList.add('border-blue-500', 'bg-blue-50', 'dark:bg-blue-900/30');
            
            // Update price and product info
            selectedPrice = parseFloat(this.dataset.price);
            selectedProductName = this.dataset.name;
            selectedProductIdInput.value = this.value;
            
            // Update display
            totalPriceEl.textContent = 'Rp ' + selectedPrice.toLocaleString('id-ID');
            selectedProductNameEl.textContent = selectedProductName;
            
            // Enable submit button
            validateForm();
        });
    });
    
    // Validate form
    function validateForm() {
        const productSelected = document.querySelector('.product-radio:checked');
        const emailInput = document.getElementById('customer_email');
        const phoneInput = document.getElementById('customer_phone');
        
        // Check if all required fields are filled
        const isValid = productSelected && 
                       emailInput.value.trim() !== '' && 
                       phoneInput.value.trim() !== '';
        
        submitBtn.disabled = !isValid;
    }
    
    // Add event listeners to contact form fields
    ['customer_email', 'customer_phone'].forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('input', validateForm);
        }
    });
    
    // Form submission - Create order and show Midtrans Snap
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
        
        try {
            // Collect form data
            const formData = new FormData(form);
            
            // Collect account data from dynamic form fields
            const accountData = {};
            const accountFields = document.querySelectorAll('[name^="account_data"]');
            accountFields.forEach(field => {
                const fieldName = field.name.match(/\[(.*?)\]/)[1];
                accountData[fieldName] = field.value;
            });
            
            // Create order object
            const orderData = {
                game_id: formData.get('game_id'),
                game_product_id: formData.get('game_product_id'),
                customer_email: formData.get('customer_email'),
                customer_phone: formData.get('customer_phone'),
                account_data: accountData,
                _token: formData.get('_token')
            };
            
            // Send order to backend
            const response = await fetch('{{ route('order.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                body: JSON.stringify(orderData)
            });
            
            const result = await response.json();
            
            if (result.success && result.snap_token) {
                // Show Midtrans Snap popup
                window.snap.pay(result.snap_token, {
                    onSuccess: function(result) {
                        // Redirect to finish page
                        window.location.href = '/order/finish/' + result.order_id;
                    },
                    onPending: function(result) {
                        // Redirect to finish page
                        window.location.href = '/order/finish/' + result.order_id;
                    },
                    onError: function(result) {
                        alert('Pembayaran gagal! Silakan coba lagi.');
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-lock mr-2"></i>Bayar Sekarang';
                    },
                    onClose: function() {
                        // User closed the popup
                        submitBtn.disabled = false;
                        submitBtn.innerHTML = '<i class="fas fa-lock mr-2"></i>Bayar Sekarang';
                    }
                });
            } else {
                throw new Error(result.message || 'Gagal membuat pesanan');
            }
            
        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan: ' + error.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-lock mr-2"></i>Bayar Sekarang';
        }
    });
});
</script>

<!-- Midtrans Snap Script -->
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

@endsection
