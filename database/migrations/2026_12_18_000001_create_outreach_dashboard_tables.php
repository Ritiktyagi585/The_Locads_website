<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('outreach_screens', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 40);
            $table->string('location');
            $table->unsignedBigInteger('price_paise');
            $table->string('status', 20);
            $table->timestamps();
        });

        Schema::create('outreach_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20);
            $table->timestamps();
        });

        Schema::create('outreach_advertisements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screen_id')->constrained('outreach_screens');
            $table->foreignId('campaign_id')->nullable()->constrained('outreach_campaigns');
            $table->string('name');
            $table->string('status', 20);
            $table->unsignedBigInteger('revenue_paise')->default(0);
            $table->date('revenue_date')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outreach_advertisements');
        Schema::dropIfExists('outreach_campaigns');
        Schema::dropIfExists('outreach_screens');
    }
};
