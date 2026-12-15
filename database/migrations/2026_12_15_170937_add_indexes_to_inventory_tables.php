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
    Schema::table('products', fn ($t) => $t->index('user_id'));
    Schema::table('categories', fn ($t) => $t->index('user_id'));
    Schema::table('suppliers', fn ($t) => $t->index('user_id'));
    Schema::table('ai_predictions', fn ($t) => $t->index('user_id'));
    Schema::table('stock_transactions', fn ($t) => $t->index(['user_id', 'transaction_date']));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_tables', function (Blueprint $table) {
            //
        });
    }
};
