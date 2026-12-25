<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20);
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku', 100)->nullable()->unique();
            $table->string('category');
            $table->string('status', 20)->default('active');
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('rent_price', 12, 2)->nullable();
            $table->string('billing_period', 50)->nullable();
            $table->string('best_for')->nullable();
            $table->string('short_description');
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->json('specifications')->nullable();
            $table->string('image_path')->nullable();
            $table->string('specsheet_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['type', 'status']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
