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
        Schema::table('game_masters', function (Blueprint $table) {
            $table->string('api_check_url')->nullable()->after('transaction_type');
            $table->text('api_config')->nullable()->after('api_check_url'); // JSON config for API params
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_masters', function (Blueprint $table) {
            $table->dropColumn(['api_check_url', 'api_config']);
        });
    }
};
