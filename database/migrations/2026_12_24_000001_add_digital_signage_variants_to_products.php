<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $products = [
        ['name' => 'A-Type Digital Signage ; Full HD, 4GB/32GB, speakers', 'slug' => 'a-type-digital-signage-full-hd-4gb-32gb-speakers'],
        ['name' => 'A-Type Digital Signage ; Full HD, 1GB/8GB, speakers', 'slug' => 'a-type-digital-signage-full-hd-1gb-8gb-speakers'],
        ['name' => 'I-Type Digital Signage ; Full HD, 1GB/8GB, speakers', 'slug' => 'i-type-digital-signage-full-hd-1gb-8gb-speakers'],
        ['name' => 'I-Type Digital Signage ; Full HD, 4GB/32GB, speakers', 'slug' => 'i-type-digital-signage-full-hd-4gb-32gb-speakers'],
    ];

    public function up(): void
    {
        $now = now();
        foreach ($this->products as $product) {
            DB::table('products')->insertOrIgnore([
                'type' => 'dropdown_only',
                'name' => $product['name'],
                'slug' => $product['slug'],
                'category' => 'Digital Signage',
                'status' => 'active',
                'short_description' => 'Full HD digital signage with speakers.',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        // Keep product records if they have been used in sales or inventory.
    }
};
