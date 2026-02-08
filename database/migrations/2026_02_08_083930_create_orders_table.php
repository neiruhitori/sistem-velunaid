<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('game_id')->constrained('games')->onDelete('cascade');
            $table->foreignId('game_product_id')->constrained('game_products')->onDelete('cascade');
            
            // Customer contact info
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            
            // Account data (JSON) - user_id, username, server, dll
            $table->json('account_data');
            
            // Payment
            $table->string('payment_method')->nullable();
            $table->decimal('total_price', 15, 2);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'refunded'])->default('pending');
            
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
