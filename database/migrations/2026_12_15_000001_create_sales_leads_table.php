<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sales_leads', function (Blueprint $table) {
            $table->id();
            $table->date('lead_date')->nullable()->index();
            $table->string('name');
            $table->string('phone', 40)->nullable();
            $table->string('city')->nullable();
            $table->string('first_call')->nullable();
            $table->date('first_call_date')->nullable();
            $table->string('priority', 20)->nullable();
            $table->string('stage', 30)->default('New');
            $table->text('remarks')->nullable();
            $table->string('import_key', 64)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_leads');
    }
};
