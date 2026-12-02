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
        Schema::create('seller_campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('sellers')->cascadeOnDelete();
            $table->string('name');
            $table->string('bidding_type', 32)->default('auto'); // auto, cpc
            $table->decimal('cpc_bid', 8, 2)->nullable();
            $table->decimal('daily_budget', 10, 2);
            $table->decimal('total_budget', 10, 2)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('status', 32)->default('active')->index(); // active, paused, completed
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('clicks_count')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->decimal('spend', 10, 2)->default(0.00);
            $table->decimal('revenue', 10, 2)->default(0.00);
            $table->timestamps();
        });

        Schema::create('seller_campaign_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_campaign_id')->constrained('seller_campaigns')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_campaign_products');
        Schema::dropIfExists('seller_campaigns');
    }
};
