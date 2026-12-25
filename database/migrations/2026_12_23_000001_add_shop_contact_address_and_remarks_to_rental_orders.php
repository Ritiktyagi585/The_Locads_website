<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->string('shop_name')->nullable();
            $table->string('phone_number', 40)->nullable();
            $table->text('address')->nullable();
            $table->text('remarks')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->dropColumn(['shop_name', 'phone_number', 'address', 'remarks']);
        });
    }
};
