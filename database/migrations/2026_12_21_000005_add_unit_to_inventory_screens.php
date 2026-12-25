<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->string('unit', 30)->default('Nos');
        });
    }

    public function down(): void
    {
        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->dropColumn('unit');
        });
    }
};
