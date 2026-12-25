<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->string('allocated_to', 255)->nullable();
            $table->date('allocation_date')->nullable()->index();
            $table->date('release_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->dropIndex(['allocation_date']);
            $table->dropColumn(['allocated_to', 'allocation_date', 'release_date']);
        });
    }
};
