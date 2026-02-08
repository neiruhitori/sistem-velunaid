<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Selesai - VelunAid</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">VelunAid</a>
                <div class="flex gap-4">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-blue-600">Beranda</a>
                    <a href="{{ route('check.transaction') }}" class="text-gray-700 hover:text-blue-600">Cek Transaksi</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-blue-600">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-12">
        <div class="max-w-2xl mx-auto">
            @if($order->status == 'completed' || $order->status == 'processing')
            <!-- Success State -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <div class="mb-6">
                    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-check text-4xl text-green-500"></i>
                    </div>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Pembayaran Berhasil!</h1>
                <p class="text-gray-600 mb-6">Terima kasih atas pembelian Anda</p>

                <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left">
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-600">Kode Pesanan:</span>
                        <span class="font-semibold">{{ $order->order_code }}</span>
                    </div>
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-600">Game:</span>
                        <span class="font-semibold">{{ $order->game->gameMaster->name }}</span>
                    </div>
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-600">Produk:</span>
                        <span class="font-semibold">{{ $order->product->product_name }}</span>
                    </div>
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-600">Total:</span>
                        <span class="font-bold text-blue-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Status:</span>
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                            {{ $order->status == 'completed' ? 'Selesai' : 'Diproses' }}
                        </span>
                    </div>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <p class="text-sm text-blue-800 mb-3">
                        <i class="fas fa-info-circle mr-2"></i>
                        Untuk proses selanjutnya, silakan hubungi admin kami melalui WhatsApp
                    </p>
                </div>

                <a href="{{ $whatsappUrl }}" target="_blank" 
                   class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold px-8 py-4 rounded-lg transition duration-200 text-lg">
                    <i class="fab fa-whatsapp text-2xl"></i>
                    Lanjut ke WhatsApp
                </a>

                <div class="mt-6">
                    <a href="{{ route('home') }}" class="text-blue-600 hover:text-blue-700">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Beranda
                    </a>
                </div>
            </div>
            @else
            <!-- Pending/Failed State -->
            <div class="bg-white rounded-lg shadow-lg p-8 text-center">
                <div class="mb-6">
                    <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-clock text-4xl text-yellow-500"></i>
                    </div>
                </div>
                
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    @if($order->status == 'pending')
                        Menunggu Pembayaran
                    @else
                        Pembayaran {{ ucfirst($order->status) }}
                    @endif
                </h1>
                <p class="text-gray-600 mb-6">Kode Pesanan: <strong>{{ $order->order_code }}</strong></p>

                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    @if($order->status == 'pending')
                        <div class="text-left space-y-3">
                            <p class="text-gray-700 font-medium">
                                <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                                Status pembayaran Anda masih pending.
                            </p>
                            <p class="text-gray-600 text-sm">
                                Kemungkinan penyebab:
                            </p>
                            <ul class="text-sm text-gray-600 space-y-2 ml-6 list-disc">
                                <li>Anda menutup popup pembayaran sebelum menyelesaikan transaksi</li>
                                <li>Pembayaran masih diproses oleh penyedia layanan</li>
                                <li>Transaksi dibatalkan atau timeout</li>
                            </ul>
                            <div class="bg-blue-50 border-l-4 border-blue-500 p-3 mt-4">
                                <p class="text-sm text-blue-800">
                                    <strong>Solusi:</strong> Silakan selesaikan pembayaran di popup Midtrans, atau klik "Coba Lagi" untuk membuat pesanan baru.
                                </p>
                            </div>
                        </div>
                    @else
                        <p class="text-gray-700 mb-4">
                            Pesanan Anda gagal diproses. Silakan hubungi admin jika ada pertanyaan.
                        </p>
                    @endif
                </div>

                <div class="flex gap-4 justify-center flex-wrap">
                    <a href="{{ route('home') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                    </a>
                    @if($order->status == 'pending')
                    <button onclick="checkOrderStatus()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-sync-alt mr-2"></i>Cek Status
                    </button>
                    <a href="{{ route('product.detail', $order->game->slug) }}" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg">
                        <i class="fas fa-redo mr-2"></i>Coba Lagi
                    </a>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($order->status == 'pending')
    <script>
        function checkOrderStatus() {
            const btn = event.target;
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengecek...';
            
            fetch('/order/status/{{ $order->order_code }}')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed' || data.status === 'processing') {
                        alert('✓ Pembayaran berhasil dikonfirmasi! Halaman akan dimuat ulang.');
                        location.reload();
                    } else {
                        alert(data.message || 'Status: ' + data.status.toUpperCase());
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Gagal mengecek status. Silakan coba lagi.');
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                });
        }

        // Auto-refresh every 10 seconds
        setInterval(function() {
            fetch('/order/status/{{ $order->order_code }}')
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'completed' || data.status === 'processing') {
                        location.reload();
                    }
                })
                .catch(error => console.error('Auto-check error:', error));
        }, 10000);
    </script>
    @endif
</body>
</html>
