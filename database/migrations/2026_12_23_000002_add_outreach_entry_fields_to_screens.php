<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('outreach_screens', function (Blueprint $table) {
            $table->string('shop_name')->nullable();
            $table->string('number', 40)->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('follow_up')->nullable();
            $table->string('follow_up_status', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('outreach_screens', function (Blueprint $table) {
            $table->dropColumn(['shop_name', 'number', 'quantity', 'follow_up', 'follow_up_status']);
        });
    }
};
