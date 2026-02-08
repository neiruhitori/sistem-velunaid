<?php

require_once 'vendor/autoload.php';

// Load environment
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Set Midtrans config
\Midtrans\Config::$serverKey = $_ENV['MIDTRANS_SERVER_KEY'];
\Midtrans\Config::$isProduction = $_ENV['MIDTRANS_IS_PRODUCTION'] === 'true';
\Midtrans\Config::$isSanitized = $_ENV['MIDTRANS_IS_SANITIZED'] === 'true';
\Midtrans\Config::$is3ds = $_ENV['MIDTRANS_IS_3DS'] === 'true';

echo "=== Midtrans Configuration ===\n";
echo "Server Key: " . substr(\Midtrans\Config::$serverKey, 0, 20) . "...\n";
echo "Is Production: " . (\Midtrans\Config::$isProduction ? 'true' : 'false') . "\n";
echo "Is Sanitized: " . (\Midtrans\Config::$isSanitized ? 'true' : 'false') . "\n";
echo "Is 3DS: " . (\Midtrans\Config::$is3ds ? 'true' : 'false') . "\n\n";

// Test checking transaction status
$orderCode = 'ORD-6988620E1E91F';
$snapToken = '6cee9e83-f38d-4e27-8b16-67519c4291ba';

echo "=== Checking Transaction Status ===\n";
echo "Order Code: $orderCode\n";
echo "Snap Token: $snapToken\n\n";

try {
    $status = \Midtrans\Transaction::status($orderCode);
    echo "✓ Transaction found!\n";
    echo "Status: " . $status->transaction_status . "\n";
    echo "Payment Type: " . ($status->payment_type ?? 'N/A') . "\n";
    echo "Fraud Status: " . ($status->fraud_status ?? 'N/A') . "\n";
    echo "\nFull Response:\n";
    print_r($status);
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
}
