<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outreach_entries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('shop_name')->nullable();
            $table->string('number', 40)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('product')->nullable();
            $table->unsignedInteger('quantity')->nullable();
            $table->string('status', 100)->nullable();
            $table->string('follow_up', 255)->nullable();
            $table->string('follow_up_status', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outreach_entries');
    }
};
