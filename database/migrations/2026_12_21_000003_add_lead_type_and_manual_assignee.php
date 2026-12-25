<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            $table->string('lead_type', 30)->nullable()->after('platform');
            $table->string('assigned_name', 255)->nullable()->after('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            $table->dropColumn(['lead_type', 'assigned_name']);
        });
    }
};
