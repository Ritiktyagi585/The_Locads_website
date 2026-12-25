<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('screen_sales', function (Blueprint $table) {
            $table->date('invoice_date')->nullable();
            $table->string('contact_number', 40)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('company_name')->nullable();
            $table->string('product_description', 1000)->nullable();
            $table->string('screen_size', 100)->nullable();
            $table->string('sale_type', 100)->nullable();
            $table->text('remarks')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('screen_sales', function (Blueprint $table) {
            $table->dropColumn(['invoice_date', 'contact_number', 'address', 'company_name', 'product_description', 'screen_size', 'sale_type', 'remarks']);
        });
    }
};
