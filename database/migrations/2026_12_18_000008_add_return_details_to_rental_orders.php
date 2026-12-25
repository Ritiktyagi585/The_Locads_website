<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->string('return_condition', 30)->nullable();
            $table->string('return_status', 30)->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('rental_orders', function (Blueprint $table) {
            $table->dropColumn(['return_condition', 'return_status']);
        });
    }
};
