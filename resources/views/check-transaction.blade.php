@extends('layouts.app')

@section('title', 'Cek Transaksi - Velunaid Store')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Cek Status Transaksi</h1>
        <p class="text-xl">Lacak pesanan Anda dengan memasukkan nomor invoice atau WhatsApp</p>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <form id="check-transaction-form">
            <div class="mb-6">
                <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                    Nomor Invoice atau WhatsApp
                </label>
                <input type="text" 
                       name="search" 
                       placeholder="Contoh: INV-20260208-0001 atau 081234567890"
                       class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white text-lg"
                       required>
            </div>

            <button type="submit" 
                    class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 rounded-lg transition-all duration-200">
                <i class="fas fa-search mr-2"></i>
                Cek Transaksi
            </button>
        </form>

        <!-- Transaction Result (Hidden by default) -->
        <div id="transaction-result" class="mt-8 hidden">
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Detail Transaksi</h3>
                
                <div class="space-y-3">
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Nomor Invoice:</span>
                        <span class="font-semibold text-gray-800 dark:text-white" id="result-invoice">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Produk:</span>
                        <span class="font-semibold text-gray-800 dark:text-white" id="result-product">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Nominal:</span>
                        <span class="font-semibold text-gray-800 dark:text-white" id="result-nominal">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Total:</span>
                        <span class="font-semibold text-gray-800 dark:text-white" id="result-total">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Status:</span>
                        <span class="font-semibold" id="result-status">-</span>
                    </div>
                    <div class="flex justify-between py-2">
                        <span class="text-gray-600 dark:text-gray-400">Tanggal:</span>
                        <span class="font-semibold text-gray-800 dark:text-white" id="result-date">-</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="mt-8 bg-blue-50 dark:bg-blue-900/30 rounded-lg p-6">
        <h3 class="font-bold text-gray-800 dark:text-white mb-3 flex items-center">
            <i class="fas fa-info-circle text-blue-600 dark:text-blue-400 mr-2"></i>
            Informasi
        </h3>
        <ul class="space-y-2 text-gray-700 dark:text-gray-300 text-sm">
            <li><i class="fas fa-check text-green-500 mr-2"></i>Transaksi biasanya diproses dalam 1-5 menit</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i>Simpan nomor invoice untuk referensi</li>
            <li><i class="fas fa-check text-green-500 mr-2"></i>Hubungi CS jika ada kendala</li>
        </ul>
    </div>
</div>

<script>
    document.getElementById('check-transaction-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const searchValue = this.search.value;
        
        // Simulate API call - Replace with actual API
        setTimeout(() => {
            const resultDiv = document.getElementById('transaction-result');
            resultDiv.classList.remove('hidden');
            
            // Dummy data
            document.getElementById('result-invoice').textContent = 'INV-20260208-0001';
            document.getElementById('result-product').textContent = 'Mobile Legends';
            document.getElementById('result-nominal').textContent = '100 Diamonds';
            document.getElementById('result-total').textContent = 'Rp 25.000';
            
            const statusSpan = document.getElementById('result-status');
            statusSpan.textContent = 'Berhasil';
            statusSpan.className = 'font-semibold text-green-600';
            
            document.getElementById('result-date').textContent = '8 Februari 2026, 14:30';
            
            // Scroll to result
            resultDiv.scrollIntoView({ behavior: 'smooth' });
        }, 500);
    });
</script>
@endsection
