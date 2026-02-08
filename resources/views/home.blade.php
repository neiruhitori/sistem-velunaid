@extends('layouts.app')

@section('title', 'Velunaid Store - Top Up Game Murah & Terpercaya')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Velunaid Store
            </h1>
            <p class="text-xl md:text-2xl mb-8">
                Top up game & voucher terlaris, murah, aman legal 100%
            </p>
            <div class="max-w-2xl mx-auto">
                <div class="relative">
                    <input type="text" 
                           id="search-game" 
                           placeholder="Cari game favoritmu..." 
                           class="w-full px-6 py-4 rounded-full text-gray-800 text-lg focus:outline-none focus:ring-4 focus:ring-blue-300">
                    <button class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-full transition">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div class="bg-white dark:bg-gray-800 py-12 border-b border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
                <div class="bg-blue-100 dark:bg-blue-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bolt text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Proses Cepat</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Otomatis dalam hitungan detik</p>
            </div>
            <div class="text-center">
                <div class="bg-green-100 dark:bg-green-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shield-alt text-green-600 dark:text-green-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">100% Aman</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Transaksi terjamin keamanannya</p>
            </div>
            <div class="text-center">
                <div class="bg-purple-100 dark:bg-purple-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tag text-purple-600 dark:text-purple-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Harga Terjangkau</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Harga terbaik dan kompetitif</p>
            </div>
            <div class="text-center">
                <div class="bg-yellow-100 dark:bg-yellow-900 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-clock text-yellow-600 dark:text-yellow-400 text-2xl"></i>
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Buka 24/7</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Layanan non-stop setiap hari</p>
            </div>
        </div>
    </div>
</div>

<!-- Popular Games Section -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">
            🔥 POPULER SEKARANG!
        </h2>
        <p class="text-gray-600 dark:text-gray-400">
            Berikut adalah beberapa produk yang paling populer saat ini.
        </p>
    </div>

    <!-- Games Grid -->
    <div id="games-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($popularGames as $game)
        <a href="{{ route('product.detail', $game->slug) }}" class="game-card group bg-white dark:bg-gray-800 rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden transform hover:-translate-y-2">
            <div class="relative overflow-hidden">
                <img src="{{ $game->image }}" 
                     alt="{{ $game->gameMaster->name }}" 
                     class="w-full h-64 object-cover group-hover:scale-110 transition-transform duration-300">
                <div class="absolute top-0 left-0 right-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            </div>
            <div class="p-4">
                <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-1 truncate">
                    {{ $game->gameMaster->name }}
                </h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm truncate">
                    {{ $game->name }}
                </p>
                <div class="mt-3 flex items-center justify-between">
                    <span class="text-blue-600 dark:text-blue-400 font-semibold text-sm">
                        Top Up Sekarang
                    </span>
                    <i class="fas fa-arrow-right text-blue-600 dark:text-blue-400"></i>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <!-- Load More Button -->
    <div class="text-center mt-12">
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-full font-semibold transition-colors">
            Lihat Semua Game <i class="fas fa-arrow-down ml-2"></i>
        </button>
    </div>
</div>

<!-- How to Order Section -->
<div class="bg-gray-100 dark:bg-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-12">
            Cara Order Top Up
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    1
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Pilih Game</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Pilih game yang ingin kamu top up</p>
            </div>
            <div class="text-center">
                <div class="bg-purple-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    2
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Pilih Nominal</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Pilih nominal diamond atau item yang diinginkan</p>
            </div>
            <div class="text-center">
                <div class="bg-green-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    3
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Input Data</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Masukkan User ID dan pilih metode pembayaran</p>
            </div>
            <div class="text-center">
                <div class="bg-yellow-600 text-white w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl font-bold">
                    4
                </div>
                <h3 class="font-bold text-gray-800 dark:text-white mb-2">Selesai</h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">Item akan masuk otomatis ke akun game kamu</p>
            </div>
        </div>
    </div>
</div>

<script>
    // Simple search functionality
    document.getElementById('search-game').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const gameCards = document.querySelectorAll('.game-card');
        
        gameCards.forEach(card => {
            const gameName = card.querySelector('h3').textContent.toLowerCase();
            if (gameName.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
</script>
@endsection
