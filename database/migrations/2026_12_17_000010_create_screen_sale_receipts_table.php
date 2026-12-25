<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('screen_sale_receipts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screen_sale_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('amount_paise');
            $table->string('kind', 20);
            $table->string('method', 40)->nullable();
            $table->date('payment_date')->nullable()->index();
        });
        DB::table('screen_sales')->where('paid_paise', '>', 0)->chunkById(500, function ($orders) {
            DB::table('screen_sale_receipts')->insert($orders->map(fn ($order) => [
                'screen_sale_id' => $order->id, 'amount_paise' => $order->paid_paise, 'kind' => 'opening',
            ])->all());
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screen_sale_receipts');
    }
};
