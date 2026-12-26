<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->boolean('date_source_blank')->nullable();
            $table->text('quantity_source')->nullable();
            $table->text('rent_source')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->dropColumn(['date_source_blank', 'quantity_source', 'rent_source']);
        });
    }
};
