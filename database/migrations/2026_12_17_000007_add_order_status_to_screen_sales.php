<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('screen_sales', fn (Blueprint $table) => $table->string('order_status', 20)->nullable());
    }

    public function down(): void
    {
        Schema::table('screen_sales', fn (Blueprint $table) => $table->dropColumn('order_status'));
    }
};
