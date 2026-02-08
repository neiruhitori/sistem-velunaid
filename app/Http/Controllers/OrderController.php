<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Game;
use App\Models\GameProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class OrderController extends Controller
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

    /**
     * Create order and get Midtrans Snap token
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'game_product_id' => 'required|exists:game_products,id',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string',
            'account_data' => 'required|array',
        ]);

        try {
            // Get game and product details
            $game = Game::with('gameMaster')->findOrFail($validated['game_id']);
            $product = GameProduct::findOrFail($validated['game_product_id']);

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'game_id' => $validated['game_id'],
                'game_product_id' => $validated['game_product_id'],
                'customer_name' => $validated['customer_email'], // Use email as name
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'account_data' => $validated['account_data'],
                'total_price' => $product->price,
                'status' => 'pending',
            ]);

            // Prepare transaction details for Midtrans
            $transactionDetails = [
                'order_id' => $order->order_code,
                'gross_amount' => (int) $product->price,
            ];

            $itemDetails = [
                [
                    'id' => $product->id,
                    'price' => (int) $product->price,
                    'quantity' => 1,
                    'name' => $product->product_name . ' - ' . $game->gameMaster->name,
                ]
            ];

            $customerDetails = [
                'first_name' => $validated['customer_email'],
                'email' => $validated['customer_email'],
                'phone' => $validated['customer_phone'],
            ];

            $transactionData = [
                'transaction_details' => $transactionDetails,
                'item_details' => $itemDetails,
                'customer_details' => $customerDetails,
                'callbacks' => [
                    'finish' => route('order.finish', $order->order_code),
                ]
            ];

            // Get Snap token from Midtrans
            $snapToken = Snap::getSnapToken($transactionData);
            
            Log::info('Midtrans Snap token created', [
                'order_code' => $order->order_code,
                'snap_token' => $snapToken,
                'amount' => $product->price
            ]);

            // Update order with snap token
            $order->update([
                'payment_method' => 'midtrans_snap',
                'snap_token' => $snapToken
            ]);

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'order_code' => $order->order_code,
            ]);

        } catch (\Exception $e) {
            Log::error('Order creation error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'order_id' => $order->id ?? null,
                'order_code' => $order->order_code ?? null
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat pesanan. Silakan coba lagi.'
            ], 500);
        }
    }

    /**
     * Handle Midtrans notification callback
     */
    public function notification(Request $request)
    {
        try {
            $notification = new Notification();

            $orderCode = $notification->order_id;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;

            $order = Order::where('order_code', $orderCode)->firstOrFail();

            // Handle transaction status
            if ($transactionStatus == 'capture') {
                if ($fraudStatus == 'accept') {
                    $order->update([
                        'status' => 'processing',
                        'paid_at' => now(),
                    ]);
                }
            } else if ($transactionStatus == 'settlement') {
                $order->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);
            } else if ($transactionStatus == 'pending') {
                $order->update(['status' => 'pending']);
            } else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
                $order->update(['status' => 'failed']);
            }

            Log::info('Midtrans notification processed', [
                'order_code' => $orderCode,
                'status' => $transactionStatus
            ]);

            return response()->json(['status' => 'success']);

        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return response()->json(['status' => 'error'], 500);
        }
    }

    /**
     * Payment finish page (redirect after payment)
     */
    public function finish($orderCode)
    {
        $order = Order::with(['game.gameMaster', 'product'])
            ->where('order_code', $orderCode)
            ->firstOrFail();

        // Check payment status from Midtrans API
        $transactionFound = false;
        try {
            $status = \Midtrans\Transaction::status($orderCode);
            $transactionFound = true;
            
            Log::info('Midtrans status check', [
                'order_code' => $orderCode,
                'transaction_status' => $status->transaction_status,
                'fraud_status' => $status->fraud_status ?? null,
            ]);
            
            // Update order based on Midtrans status
            if ($status->transaction_status == 'settlement') {
                $order->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);
            } else if ($status->transaction_status == 'capture') {
                if (isset($status->fraud_status) && $status->fraud_status == 'accept') {
                    $order->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                }
            } else if ($status->transaction_status == 'pending') {
                $order->update(['status' => 'pending']);
            } else if (in_array($status->transaction_status, ['deny', 'expire', 'cancel'])) {
                $order->update(['status' => 'failed']);
            }
            
            // Refresh order to get updated status
            $order->refresh();
            
        } catch (\Exception $e) {
            // Transaction not found in Midtrans - might be just created or cancelled before payment
            Log::warning('Transaction not found in Midtrans', [
                'order_code' => $orderCode,
                'message' => $e->getMessage()
            ]);
        }

        // Generate WhatsApp message
        $whatsappNumber = config('services.whatsapp.admin_number', '085236496518');
        
        // Convert to international format (remove leading 0, add 62)
        if (substr($whatsappNumber, 0, 1) === '0') {
            $whatsappNumber = '62' . substr($whatsappNumber, 1);
        }
        
        $message = "*PESANAN BARU - VELUNAID*\n";
        $message .= "================================\n\n";
        $message .= "*Detail Pesanan:*\n";
        $message .= "- Game: " . $order->game->gameMaster->name . "\n";
        $message .= "- Produk: " . $order->product->product_name . "\n";
        $message .= "- Harga: Rp " . number_format($order->total_price, 0, ',', '.') . "\n";
        $message .= "- Kode Pesanan: *" . $order->order_code . "*\n";
        $message .= "- Waktu: " . $order->created_at->format('d/m/Y H:i') . "\n\n";
        
        $message .= "*Data Akun Pelanggan:*\n";
        foreach ($order->account_data as $key => $value) {
            $label = ucwords(str_replace('_', ' ', $key));
            $message .= "- {$label}: {$value}\n";
        }
        
        $message .= "\n*Informasi Kontak:*\n";
        $message .= "- Email: " . $order->customer_email . "\n";
        $message .= "- WhatsApp: " . $order->customer_phone . "\n\n";
        
        $message .= "================================\n";
        $message .= "Mohon segera diproses.\n";
        $message .= "Terima kasih!";
        
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

        return view('order.finish', compact('order', 'whatsappUrl'));
    }

    /**
     * Check order status
     */
    public function checkStatus($orderCode)
    {
        $order = Order::where('order_code', $orderCode)->firstOrFail();
        
        // Try to get latest status from Midtrans
        try {
            $status = \Midtrans\Transaction::status($orderCode);
            
            // Update order based on Midtrans status
            if ($status->transaction_status == 'settlement') {
                $order->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);
            } else if ($status->transaction_status == 'capture') {
                if (isset($status->fraud_status) && $status->fraud_status == 'accept') {
                    $order->update([
                        'status' => 'completed',
                        'paid_at' => now(),
                    ]);
                }
            } else if ($status->transaction_status == 'pending') {
                $order->update(['status' => 'pending']);
            } else if (in_array($status->transaction_status, ['deny', 'expire', 'cancel'])) {
                $order->update(['status' => 'failed']);
            }
            
            $order->refresh();
            
        } catch (\Exception $e) {
            // Transaction might not exist in Midtrans yet
            Log::warning('Status check - transaction not found in Midtrans', [
                'order_code' => $orderCode
            ]);
        }

        return response()->json([
            'status' => $order->status,
            'paid_at' => $order->paid_at,
            'message' => $order->status === 'pending' 
                ? 'Pembayaran belum ditemukan. Pastikan Anda telah menyelesaikan pembayaran di popup Midtrans.' 
                : 'Status berhasil diperbarui.'
        ]);
    }
}
