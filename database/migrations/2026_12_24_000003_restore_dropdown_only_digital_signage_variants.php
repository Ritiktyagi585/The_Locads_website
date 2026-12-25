<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')->whereIn('slug', [
            'a-type-digital-signage-full-hd-4gb-32gb-speakers',
            'a-type-digital-signage-full-hd-1gb-8gb-speakers',
            'i-type-digital-signage-full-hd-1gb-8gb-speakers',
            'i-type-digital-signage-full-hd-4gb-32gb-speakers',
        ])->update(['deleted_at' => null, 'updated_at' => now()]);
    }

    public function down(): void
    {
        // Keep product records available so existing inventory and orders remain valid.
    }
};
