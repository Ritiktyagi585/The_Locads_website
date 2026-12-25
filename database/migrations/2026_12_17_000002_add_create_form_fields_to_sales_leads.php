<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            $table->string('email', 255)->nullable();
            $table->string('phone_country_code', 5)->nullable();
            $table->string('product_interest', 255)->nullable();
            $table->string('origin', 100)->nullable();
            $table->string('referrer', 500)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->string('address', 500)->nullable();
            $table->text('requirement_details')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->time('follow_up_time')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sales_leads', function (Blueprint $table) {
            $table->dropColumn([
                'email', 'phone_country_code', 'product_interest', 'origin', 'referrer',
                'pincode', 'address', 'requirement_details', 'follow_up_date', 'follow_up_time',
            ]);
        });
    }
};
