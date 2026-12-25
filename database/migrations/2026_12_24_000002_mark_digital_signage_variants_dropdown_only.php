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
        ])->update(['type' => 'dropdown_only', 'updated_at' => now()]);
    }

    public function down(): void
    {
        DB::table('products')->whereIn('slug', [
            'a-type-digital-signage-full-hd-4gb-32gb-speakers',
            'a-type-digital-signage-full-hd-1gb-8gb-speakers',
            'i-type-digital-signage-full-hd-1gb-8gb-speakers',
            'i-type-digital-signage-full-hd-4gb-32gb-speakers',
        ])->update(['type' => 'product', 'updated_at' => now()]);
    }
};
