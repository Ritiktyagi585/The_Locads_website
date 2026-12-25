<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inventory_stock_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('stock_type', 20);
            $table->string('supplier', 160);
            $table->string('invoice_number', 100);
            $table->date('purchase_date');
            $table->date('received_date');
            $table->string('reference', 100)->nullable();
            $table->text('remarks')->nullable();
            $table->string('document_path')->nullable();
            $table->timestamp('created_at');
            $table->unique(['supplier', 'invoice_number'], 'inventory_supplier_invoice_unique');
        });

        Schema::create('inventory_stock_lines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receipt_id')->constrained('inventory_stock_receipts');
            $table->foreignId('product_id')->constrained();
            $table->string('unit', 20);
            $table->unsignedInteger('quantity');
            $table->decimal('unit_cost', 12, 2);
        });

        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->string('serial_number', 100)->nullable()->change();
            $table->foreignId('stock_line_id')->nullable()->constrained('inventory_stock_lines');
        });
    }

    public function down(): void
    {
        DB::table('inventory_screens')->whereNull('serial_number')->get(['id'])->each(function ($screen) {
            DB::table('inventory_screens')->where('id', $screen->id)->update(['serial_number' => 'rollback-'.\Illuminate\Support\Str::uuid()]);
        });
        Schema::table('inventory_screens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stock_line_id');
            $table->string('serial_number', 100)->nullable(false)->change();
        });
        Schema::dropIfExists('inventory_stock_lines');
        Schema::dropIfExists('inventory_stock_receipts');
    }
};
