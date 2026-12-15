<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('predicted_daily_demand', 8, 2);
            $table->decimal('predicted_7day_demand', 8, 2);
            $table->decimal('predicted_30day_demand', 8, 2);
            $table->integer('recommended_restock_qty')->default(0);
            $table->integer('safety_stock')->default(0);
            $table->integer('reorder_point')->default(0);
            $table->decimal('days_until_stockout', 6, 1)->default(0);
            $table->decimal('confidence_score', 5, 2)->default(85.0);
            $table->string('trend_direction', 30)->default('Stabil');
            $table->decimal('trend_slope', 8, 4)->default(0);
            $table->string('model_name', 80)->default('Hybrid OLS Regression + WMA');
            $table->text('insight_summary')->nullable();
            $table->timestamp('generated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_predictions');
    }
};
