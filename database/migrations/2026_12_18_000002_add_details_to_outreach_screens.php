<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('outreach_screens', function (Blueprint $table) {
            $table->string('screen_code', 80)->nullable()->unique();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('screen_size', 40)->nullable();
            $table->string('resolution', 40)->nullable();
            $table->string('city', 120)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->decimal('latitude', 9, 6)->nullable();
            $table->decimal('longitude', 9, 6)->nullable();
            $table->unsignedSmallInteger('ads_per_loop')->nullable();
            $table->unsignedSmallInteger('ad_duration')->nullable();
            $table->string('campaign_cycle', 30)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('salesman', 160)->nullable();
            $table->text('remarks')->nullable();
            $table->string('photo_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('outreach_screens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_id');
            $table->dropUnique(['screen_code']);
            $table->dropColumn([
                'screen_code', 'screen_size', 'resolution', 'city', 'address', 'pincode', 'latitude', 'longitude',
                'ads_per_loop', 'ad_duration', 'campaign_cycle', 'start_date', 'end_date', 'salesman', 'remarks', 'photo_path',
            ]);
        });
    }
};
