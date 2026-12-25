<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screen_sales', function (Blueprint $table) {
            $table->string('customer_name')->nullable();
        });
        DB::table('screen_sales')->whereNull('customer_name')->update(['customer_name' => DB::raw('customer')]);
    }

    public function down(): void
    {
        Schema::table('screen_sales', function (Blueprint $table) {
            $table->dropColumn('customer_name');
        });
    }
};
